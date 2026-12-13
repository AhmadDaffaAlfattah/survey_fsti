<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jawaban;
use App\Models\Kuisioner;
use App\Models\PartisipasiSurvei;
use App\Models\PeriodeSurvei;
use App\Models\Pertanyaan;
use App\Models\Role;
use App\Models\TindakLanjut;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SurveyResponseController extends Controller
{
    /**
     * Daftar kuesioner aktif yang dapat diakses oleh responden saat ini.
     */
    public function listActive(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user && $request->filled('user_id')) {
            $user = \App\Models\User::find($request->input('user_id'));
        }

        $query = Kuisioner::with(['periode', 'role'])
            ->where('status', 'publikasi');

        // Filter ketat berdasarkan role responden agar tiap role menerima kuesioner & pertanyaan yang berbeda
        if ($user) {
            $query->where('role_id', $user->role_id);
        }

        // Jika ada filter periode aktif
        $query->where(function ($q) {
            $q->whereDoesntHave('periode')
              ->orWhereHas('periode', function ($sub) {
                  $sub->where('status', 'aktif');
              });
        });

        $kuisionerQuery = $query->orderBy('id')->get();

        $kuisionerList = $kuisionerQuery->map(function ($k) use ($user) {
            $sudahMengisi = false;
            if ($user) {
                $sudahMengisi = PartisipasiSurvei::where('kuisioner_id', $k->id)
                    ->where('pengguna_id', $user->id)
                    ->exists();
            }

            return [
                'id' => $k->id,
                'judul' => $k->judul,
                'deskripsi' => $k->deskripsi,
                'slug' => $k->slug,
                'periode' => $k->periode ? $k->periode->nama_periode : 'Periode Aktif',
                'target_role' => $k->role ? $k->role->nama_role : 'Sivitas Akademika FSTI',
                'sudah_mengisi' => $sudahMengisi,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $kuisionerList,
        ]);
    }

    /**
     * Dapatkan detail kuesioner dan butir pertanyaannya berdasarkan slug.
     */
    public function getSurveyDetail(Request $request, string $slug): JsonResponse
    {
        $user = Auth::user();
        if (!$user && $request->filled('user_id')) {
            $user = \App\Models\User::find($request->input('user_id'));
        }

        $kuisionerQuery = Kuisioner::with([
            'periode',
            'role',
            'pertanyaan.kategoriIndikator',
        ])->where('slug', $slug);

        if ($user) {
            $kuisionerQuery->where('role_id', $user->role_id);
        }

        $kuisioner = $kuisionerQuery->first();

        // Fallback aman: tetap khusus sesuai role pengguna yang sedang login
        if (!$kuisioner) {
            $fallbackQuery = Kuisioner::with([
                'periode',
                'role',
                'pertanyaan.kategoriIndikator',
            ])->where('status', 'publikasi');

            if ($user) {
                $fallbackQuery->where('role_id', $user->role_id);
            }

            $kuisioner = $fallbackQuery->first();
        }

        if (!$kuisioner) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kuesioner tidak ditemukan atau belum dipublikasikan.',
            ], 404);
        }

        // Cek apakah user yang login sudah pernah mengisi survei ini
        $sudahMengisi = false;
        if ($user) {
            $sudahMengisi = PartisipasiSurvei::where('kuisioner_id', $kuisioner->id)
                ->where('pengguna_id', $user->id)
                ->exists();
        }

        // Ambil semua pertanyaan terurut dari GJM dan kelompokkan berdasarkan Kategori Indikator
        $pertanyaanGrouped = $kuisioner->pertanyaan()
            ->with('kategoriIndikator')
            ->orderBy('urutan', 'asc')
            ->get()
            ->groupBy(function ($item) {
                return $item->kategoriIndikator ? $item->kategoriIndikator->nama_indikator : 'Umum';
            })->map(function ($items, $kategori) {
                return [
                    'nama_kategori' => $kategori,
                    'items' => $items->map(function ($p) {
                        return [
                            'id' => $p->id,
                            'urutan' => $p->urutan,
                            'teks_pertanyaan' => $p->teks_pertanyaan,
                            'tipe_jawaban' => $p->tipe_jawaban,
                            'wajib_diisi' => (bool) $p->wajib_diisi,
                        ];
                    }),
                ];
            })->values();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $kuisioner->id,
                'judul' => $kuisioner->judul,
                'deskripsi' => $kuisioner->deskripsi,
                'periode' => $kuisioner->periode ? $kuisioner->periode->nama_periode : 'Periode Aktif',
                'sudah_mengisi' => $sudahMengisi,
                // Terdeteksi otomatis dari profil pengguna saat login
                'prodi_responden' => ($user && $user->programStudi) ? $user->programStudi->nama_prodi : null,
                'role_responden' => ($user && $user->role) ? $user->role->nama_role : null,
                'kategori_pertanyaan' => $pertanyaanGrouped,
            ],
        ]);
    }

    /**
     * Submit jawaban survei (Blind Survey Anonymization).
     * - Mahasiswa TIDAK PERLU input prodi (otomatis dari akun).
     * - Mencatat PartisipasiSurvei untuk cegah double-submit.
     * - Jawaban disimpan ANONIM tanpa pengguna_id.
     */
    public function submitSurvey(Request $request, int $kuisionerId): JsonResponse
    {
        $user = Auth::user();
        if (!$user && $request->filled('user_id')) {
            $user = \App\Models\User::find($request->input('user_id'));
        }

        $kuisioner = Kuisioner::with('role')->findOrFail($kuisionerId);

        if ($kuisioner->status !== 'publikasi') {
            return response()->json([
                'status' => 'error',
                'message' => 'Kuesioner ini sedang tidak aktif.',
            ], 400);
        }

        // 1. Validasi Autentikasi untuk Internal (Mahasiswa & Dosen)
        if ($user) {
            // Validasi: Cek apakah sudah pernah mengisi
            $sudahMengisi = PartisipasiSurvei::where('kuisioner_id', $kuisionerId)
                ->where('pengguna_id', $user->id)
                ->exists();

            if ($sudahMengisi) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda sudah pernah mengisi kuesioner ini pada periode aktif.',
                ], 422);
            }

            $roleId = $user->role_id;
            // Otomatis terikat ke prodi responden tanpa perlu input manual lagi!
            $programStudiId = $user->program_studi_id;
        } else {
            // Mitra eksternal / responden umum
            $roleMitra = Role::where('kode_role', 'mitra')->first();
            $roleId = $roleMitra ? $roleMitra->id : $kuisioner->role_id;
            $programStudiId = null;
        }

        // 2. Validasi Input Jawaban
        $request->validate([
            'jawaban' => 'required|array',
            'jawaban.*.pertanyaan_id' => 'required|integer|exists:pertanyaan,id',
            'jawaban.*.nilai_skor' => 'nullable|integer|min:1|max:5',
            'jawaban.*.teks_jawaban' => 'nullable|string',
        ]);

        $jawabanList = $request->input('jawaban');

        // Generate Token Submit Acak untuk memisahkan identitas user dari jawaban (Decoupled Anonymity)
        $tokenSubmit = (string) Str::uuid();
        $waktuSubmit = now();

        DB::beginTransaction();
        try {
            // A. Simpan Log Partisipasi jika ber-login (Mencegah submit berulang kali)
            if ($user) {
                PartisipasiSurvei::create([
                    'kuisioner_id' => $kuisionerId,
                    'pengguna_id' => $user->id,
                    'status_selesai' => true,
                    'waktu_selesai' => $waktuSubmit,
                ]);
            }

            // B. Simpan Jawaban Mentah (ANONIM, TIDAK MENYIMPAN pengguna_id!)
            $insertBatch = [];
            foreach ($jawabanList as $j) {
                $insertBatch[] = [
                    'kuisioner_id' => $kuisionerId,
                    'pertanyaan_id' => $j['pertanyaan_id'],
                    'role_id' => $roleId,
                    'program_studi_id' => $programStudiId, // Auto-prodi untuk analisis BI
                    'token_submit' => $tokenSubmit,
                    'nilai_skor' => isset($j['nilai_skor']) ? (int) $j['nilai_skor'] : null,
                    'teks_jawaban' => isset($j['teks_jawaban']) ? $j['teks_jawaban'] : null,
                    'waktu_submit' => $waktuSubmit,
                ];
            }

            Jawaban::insert($insertBatch);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Terima kasih! Jawaban survei Anda berhasil disimpan secara anonim.',
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan jawaban: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Transparansi Status Tindak Lanjut Survei 3-Bulanan (PPEPP / PDCA) untuk Sivitas Akademika.
     * Menampilkan progres perbaikan & peningkatan mutu berkelanjutan beserta PIC tanpa mengekspos identitas pengisi survei.
     */
    public function getTransparansiTindakLanjut(Request $request): JsonResponse
    {
        $periodeAktif = PeriodeSurvei::where('status', 'aktif')->latest()->first()
            ?? PeriodeSurvei::latest()->first();

        $relations = ['kategoriIndikator', 'periode'];
        if (Schema::hasColumn('tindak_lanjut', 'program_studi_id')) {
            $relations[] = 'programStudi';
        }

        $query = TindakLanjut::with($relations)
            ->when(Schema::hasColumn('tindak_lanjut', 'publikasikan_ke_sivitas'), function ($q) {
                $q->where('publikasikan_ke_sivitas', true);
            })
            ->where('status', '!=', 'ditolak')
            ->orderBy('updated_at', 'desc');

        $items = $query->get()->map(function ($tl) {
            return [
                'id' => $tl->id,
                'judul_rekomendasi' => $tl->judul_rekomendasi,
                'deskripsi_masalah' => $tl->deskripsi_masalah,
                'rencana_tindakan' => $tl->rencana_tindakan,
                'penanggung_jawab' => $tl->penanggung_jawab,
                'jenis_tindak_lanjut' => $tl->jenis_tindak_lanjut ?? 'perbaikan',
                'tahap_ppepp' => $tl->tahap_ppepp ?? 'evaluasi',
                'target_selesai' => $tl->target_selesai ? $tl->target_selesai->format('d M Y') : null,
                'status' => $tl->status,
                'catatan_fakultas' => $tl->catatan_fakultas,
                'kategori' => $tl->kategoriIndikator ? $tl->kategoriIndikator->nama_indikator : 'Umum',
                'prodi' => ($tl->relationLoaded('programStudi') && $tl->programStudi) ? $tl->programStudi->nama_prodi : 'Seluruh FSTI',
                'periode' => $tl->periode ? $tl->periode->nama_periode : 'Periode Aktif',
                'diperbarui_pada' => $tl->updated_at ? $tl->updated_at->format('d M Y') : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'periode_aktif' => $periodeAktif ? $periodeAktif->nama_periode : 'Periode Survei 3-Bulanan FSTI',
                'siklus' => 'Evaluasi & Tindak Lanjut 3-Bulanan (PPEPP / PDCA)',
                'ringkasan' => [
                    'total' => $items->count(),
                    'selesai' => $items->where('status', 'selesai')->count(),
                    'dalam_proses' => $items->where('status', 'dalam_proses')->count(),
                    'direncanakan' => $items->where('status', 'direncanakan')->count(),
                    'peningkatan_berkelanjutan' => $items->where('jenis_tindak_lanjut', 'peningkatan_berkelanjutan')->count(),
                ],
                'daftar_tindak_lanjut' => $items->values(),
            ],
        ]);
    }
}
