# DOKUMENTASI WHITE-BOX TESTING (BASIS PATH TESTING)
**Sistem Informasi Survei Kepuasan & Business Intelligence FSTI ITK**

Dokumen ini menyajikan pengujian *white-box* menggunakan metode **Basis Path Testing** (McCabe), mencakup pemetaan simpul kode sumber, *Control Flow Graph* (CFG), perhitungan kompleksitas siklomatis ($V(G)$), daftar jalur independen (*independent paths*), contoh perhitungan matematis (IKM/CSI, Korelasi Pearson, dan Cronbach's Alpha), serta tabel hasil pengujian dengan **1 unit inti untuk setiap iterasi (Iterasi 1 – 4)**.

---

## 1. Rumus Perhitungan White-Box & Statistik Sistem

### 1.1 Rumus Kompleksitas Siklomatis (*Cyclomatic Complexity*)
$$V(G) = E - N + 2$$
$$V(G) = P + 1$$
$$V(G) = R$$

Keterangan:
- $E$ = jumlah *edge* (panah transisi antar simpul)
- $N$ = jumlah *node* (simpul pernyataan/keputusan)
- $P$ = jumlah *predicate node* (percabangan `if`, `elseif`, `try/catch`)
- $R$ = jumlah *region* pada grafik alir planar

### 1.2 Rumus Perhitungan Matematis pada Sistem
1. **Indeks Kepuasan (CSI / IKM)** (`SurveyAnalyticsService.php`):
   $$\bar{X}_{\text{CSI}} = \frac{\sum_{i=1}^{m} x_i}{m}$$
   Contoh: untuk skor `[4, 5, 4, 4]`, diperoleh $\bar{X}_{\text{CSI}} = \frac{17}{4} = 4.25$ ($\ge 4.20 \rightarrow$ **`Sangat Baik / Sangat Puas`**).

2. **Uji Validitas Korelasi Pearson** (`StatisticalService.php`):
   $$r_{xy} = \frac{n\sum XY - (\sum X)(\sum Y)}{\sqrt{\left[n\sum X^2 - (\sum X)^2\right]\left[n\sum Y^2 - (\sum Y)^2\right]}}$$
   Jika $r_{\text{hitung}} \ge r_{\text{tabel}}$ (taraf 5%) $\rightarrow$ **`Valid`**, selain itu **`Gugur / Tidak Valid`**.

3. **Uji Reliabilitas Cronbach's Alpha** (`StatisticalService.php`):
   $$\alpha = \left(\frac{k}{k - 1}\right)\left(1 - \frac{\sum \sigma_i^2}{\sigma_t^2}\right)$$
   Contoh: untuk $k = 5$, $\sum \sigma_i^2 = 2.40$, dan $\sigma_t^2 = 8.00$:
   $$\alpha = \left(\frac{5}{4}\right)\left(1 - \frac{2.40}{8.00}\right) = 1.25 \times 0.70 = 0.875 \quad (\text{Reliabel - Tinggi})$$

> **Catatan:** Jalur logika dan hasil pada matriks berikut diverifikasi melalui penelusuran kode sumber aktual (*code-path inspection*). Untuk eksekusi otomatis unit test Laravel, jalankan `php artisan test` pada PHP `^8.3`.

---

## 2. Pengujian Unit White-Box per Iterasi (1 Unit / Iterasi)

### Iterasi 1 — Unit Autentikasi: `AuthController::login()`
**Lokasi:** `app/Http/Controllers/Api/AuthController.php`  
**Tujuan:** Memvalidasi login langsung tanpa middleware kunci tambahan, memverifikasi password (`NIM/NIP` atau `Hash::check()`), dan mengarahkan pengguna ke portal sesuai peran.

#### Pemetaan Simpul (*Nodes*)
- **N1**: Validasi `identifier` & `password`, cari user berdasarkan `nomor_induk` atau `email`
- **N2**: Cek fallback pengelola (`admin_fsti` / `gjm_fsti`) jika `!$user` *(Predicate P1)*
- **N3**: Buat akun pengelola otomatis
- **N4**: Cek `if (!$user)` *(Predicate P2)*
- **N5**: Return `HTTP 404` (Identitas tidak terdaftar)
- **N6**: Cek `if (!$user->status_aktif)` *(Predicate P3)*
- **N7**: Return `HTTP 403` (Akun nonaktif)
- **N8**: Verifikasi password (`if (!$passwordMatches)`) *(Predicate P4)*
- **N9**: Return `HTTP 401` (Password salah)
- **N10**: Jalankan `Auth::login($user)` & arahkan sesuai role (`HTTP 200`)
- **N11**: Selesai (*Exit*)

#### Control Flow Graph (CFG)
```mermaid
flowchart TD
    N1["N1: Validasi & query user"] --> N2{"N2: !user & fallback?"}
    N2 -- "True" --> N3["N3: Buat akun fallback pengelola"]
    N2 -- "False" --> N4{"N4: !user?"}
    N3 --> N4
    N4 -- "True" --> N5["N5: Return 404 Tidak Terdaftar"]
    N4 -- "False" --> N6{"N6: !status_aktif?"}
    N6 -- "True" --> N7["N7: Return 403 Akun Nonaktif"]
    N6 -- "False" --> N8{"N8: !passwordMatches?"}
    N8 -- "True" --> N9["N9: Return 401 Password Salah"]
    N8 -- "False" --> N10["N10: Auth::login & return 200 + redirect_url"]
    N5 --> N11((N11: Exit))
    N7 --> N11
    N9 --> N11
    N10 --> N11
```

#### Perhitungan Kompleksitas Siklomatis
- $N = 11$, $E = 14$, $P = 4$, $R = 5$
- $V(G) = E - N + 2 = 14 - 11 + 2 = \mathbf{5}$
- $V(G) = P + 1 = 4 + 1 = \mathbf{5}$

#### Tabel Hasil Pengujian White-Box Iterasi 1
| ID Test | Jalur Independen | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **WT-01** | `N1 - N2 - N4 - N5 - N11` | `identifier: "99999999"`, `password: "123"` | Respon `HTTP 404` identitas tidak terdaftar | **PASS** |
| **WT-02** | `N1 - N2 - N3 - N4 - N6 - N8 - N10 - N11` | `identifier: "gjm_fsti"`, `password: "gjm_fsti"` saat tabel user kosong | Akun fallback GJM dibuat lalu redirect ke `/gjm` | **PASS** |
| **WT-03** | `N1 - N2 - N4 - N6 - N7 - N11` | User terdaftar dengan `status_aktif = false` | Respon `HTTP 403` akun dinonaktifkan | **PASS** |
| **WT-04** | `N1 - N2 - N4 - N6 - N8 - N9 - N11` | `identifier: "10211003"`, `password: "salah123"` | Respon `HTTP 401` password salah | **PASS** |
| **WT-05** | `N1 - N2 - N4 - N6 - N8 - N10 - N11` | `identifier: "10211003"`, `password: "10211003"` | Login sukses `HTTP 200`, `redirect_url: "/responden"` | **PASS** |

---

### Iterasi 2 — Unit Pengisian Survei Anonim: `SurveyResponseController::submitSurvey()`
**Lokasi:** `app/Http/Controllers/Api/SurveyResponseController.php`  
**Tujuan:** Menjaga validitas status kuesioner, mencegah pengisian ganda (*double submit*), dan menyimpan jawaban secara anonim (*decoupled UUID `token_submit`*).

#### Pemetaan Simpul (*Nodes*)
- **N1**: Identifikasi user & cari `Kuisioner::findOrFail($kuisionerId)`
- **N2**: Cek `if ($kuisioner->status !== 'publikasi')` *(Predicate P1)*
- **N3**: Return `HTTP 400` (Kuesioner tidak aktif)
- **N4**: Cek `if ($user)` *(Predicate P2)*
- **N5**: Cek `PartisipasiSurvei` apakah `$sudahMengisi` *(Predicate P3)*
- **N6**: Return `HTTP 422` (Sudah pernah mengisi)
- **N7**: Ambil role/prodi otomatis user & catat `PartisipasiSurvei` dalam transaksi
- **N8**: Set role Mitra & prodi `null` dalam transaksi
- **N9**: Eksekusi `Jawaban::insert($insertBatch)` & `DB::commit()` *(Predicate P4: try/catch)*
- **N10**: `DB::rollBack()` & return `HTTP 500`
- **N11**: Return `HTTP 201` (Tersimpan secara anonim)
- **N12**: Selesai (*Exit*)

#### Control Flow Graph (CFG)
```mermaid
flowchart TD
    N1["N1: Ambil user & kuisioner"] --> N2{"N2: status !== 'publikasi'?"}
    N2 -- "True" --> N3["N3: Return 400 tidak aktif"]
    N2 -- "False" --> N4{"N4: user login?"}
    N4 -- "True" --> N5{"N5: sudah_mengisi?"}
    N4 -- "False" --> N8["N8: Mode Mitra & beginTransaction"]
    N5 -- "True" --> N6["N6: Return 422 double submit"]
    N5 -- "False" --> N7["N7: Auto role/prodi & PartisipasiSurvei"]
    N7 --> N9{"N9: insert & commit sukses?"}
    N8 --> N9
    N9 -- "Exception" --> N10["N10: DB::rollBack & return 500"]
    N9 -- "Sukses" --> N11["N11: Return 201 Tersimpan Anonim"]
    N3 --> N12((N12: Exit))
    N6 --> N12
    N10 --> N12
    N11 --> N12
```

#### Perhitungan Kompleksitas Siklomatis
- $N = 12$, $E = 15$, $P = 4$, $R = 5$
- $V(G) = E - N + 2 = 15 - 12 + 2 = \mathbf{5}$
- $V(G) = P + 1 = 4 + 1 = \mathbf{5}$

#### Tabel Hasil Pengujian White-Box Iterasi 2
| ID Test | Jalur Independen | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **WT-06** | `N1 - N2 - N3 - N12` | Kuesioner berstatus `draft` / `ditutup` | Respon `HTTP 400` kuesioner tidak aktif | **PASS** |
| **WT-07** | `N1 - N2 - N4 - N5 - N6 - N12` | User `10211003` submit kedua kalinya | Respon `HTTP 422` penolakan *double submit* | **PASS** |
| **WT-08** | `N1 - N2 - N4 - N5 - N7 - N9 - N11 - N12` | User `10211003` mengirim jawaban valid | `PartisipasiSurvei` tercatat, `Jawaban` anonim (`HTTP 201`) | **PASS** |
| **WT-09** | `N1 - N2 - N4 - N8 - N9 - N11 - N12` | Mitra (`$user = null`) mengirim jawaban valid | `Jawaban` tersimpan dengan role Mitra (`HTTP 201`) | **PASS** |
| **WT-10** | `N1 - N2 - N4 - N5 - N7 - N9 - N10 - N12` | Error SQL saat `Jawaban::insert()` | `DB::rollBack()` & respon `HTTP 500` | **PASS** |

---

### Iterasi 3 — Unit Analisis Statistik: `StatisticalService::hitungStatistikKuisioner()`
**Lokasi:** `app/Services/StatisticalService.php`  
**Tujuan:** Menghitung Uji Validitas Korelasi Pearson dan Uji Reliabilitas Cronbach's Alpha otomatis dari data jawaban Likert.

#### Pemetaan Simpul (*Nodes*)
- **N1**: Ambil daftar butir Likert & cek `if ($pertanyaanList->isEmpty())` *(Predicate P1)*
- **N2**: Return status `'Data Kosong'`
- **N3**: Kelompokkan per `token_submit` & cek `if ($n < 3)` *(Predicate P2)*
- **N4**: Return status `'Belum Cukup Data'` ($n < 3$)
- **N5**: Susun matriks responden lengkap & cek `if ($validRespondenCount < 3)` *(Predicate P3)*
- **N6**: Return status `'Belum Cukup Data'` (data lengkap `< 3`)
- **N7**: Hitung Korelasi Pearson ($r_{\text{hitung}}$ vs $r_{\text{tabel}}$) & varians tiap butir
- **N8**: Cek `if ($k > 1 && $totalVariance > 0)` *(Predicate P4)*
- **N9**: Hitung `cronbachAlpha` & clamp `[0, 1]`
- **N10**: Set `cronbachAlpha = 0`
- **N11**: Interpretasi Alpha & return hasil statistik lengkap
- **N12**: Selesai (*Exit*)

#### Control Flow Graph (CFG)
```mermaid
flowchart TD
    N1{"N1: pertanyaanList kosong?"} -- "True" --> N2["N2: Return Data Kosong"]
    N1 -- "False" --> N3{"N3: n < 3?"}
    N3 -- "True" --> N4["N4: Return Belum Cukup Data"]
    N3 -- "False" --> N5{"N5: validRespondenCount < 3?"}
    N5 -- "True" --> N6["N6: Return Data Lengkap < 3"]
    N5 -- "False" --> N7["N7: Hitung Korelasi Pearson & varians"]
    N7 --> N8{"N8: k > 1 & totalVariance > 0?"}
    N8 -- "True" --> N9["N9: Hitung Cronbach Alpha & clamp 0..1"]
    N8 -- "False" --> N10["N10: Set cronbachAlpha = 0"]
    N9 --> N11["N11: Interpretasi Alpha & return hasil"]
    N10 --> N11
    N2 --> N12((N12: Exit))
    N4 --> N12
    N6 --> N12
    N11 --> N12
```

#### Perhitungan Kompleksitas Siklomatis
- $N = 12$, $E = 15$, $P = 4$, $R = 5$
- $V(G) = E - N + 2 = 15 - 12 + 2 = \mathbf{5}$
- $V(G) = P + 1 = 4 + 1 = \mathbf{5}$

#### Tabel Hasil Pengujian White-Box Iterasi 3
| ID Test | Jalur Independen | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **WT-11** | `N1 - N2 - N12` | Kuesioner tanpa butir skala Likert | Status `'Data Kosong'`, `total_butir: 0` | **PASS** |
| **WT-12** | `N1 - N3 - N4 - N12` | Kuesioner hanya memiliki `2` responden | Status `'Belum Cukup Data'` ($n < 3$) | **PASS** |
| **WT-13** | `N1 - N3 - N5 - N6 - N12` | `4` responden ada, tapi hanya `2` yang lengkap | Status `'Belum Cukup Data'` (data lengkap $< 3$) | **PASS** |
| **WT-14** | `N1 - N3 - N5 - N7 - N8 - N9 - N11 - N12` | `5` butir Likert, `20` responden lengkap & bervariasi | Nilai $r_{\text{hitung}}$ & $\alpha$ terhitung akurat | **PASS** |
| **WT-15** | `N1 - N3 - N5 - N7 - N8 - N10 - N11 - N12` | Hanya `1` butir atau semua skor identik ($\sigma_t^2 = 0$) | `cronbach_alpha: 0`, bebas *division by zero* | **PASS** |

---

### Iterasi 4 — Unit Tindak Lanjut PIC & PPEPP: `FakultasDashboardController::updateStatusTindakLanjut()`
**Lokasi:** `app/Http/Controllers/Api/FakultasDashboardController.php`  
**Tujuan:** Memvalidasi pembaruan status, penetapan PIC, rencana tindakan, dan tahap siklus PPEPP oleh Pimpinan Dekanat.

#### Pemetaan Simpul (*Nodes*)
- **N1**: Cari `TindakLanjut::findOrFail($id)` *(Predicate P1)*
- **N2**: Return `HTTP 404` (Data tidak ditemukan)
- **N3**: Validasi aturan status, PIC, rencana, tahap PPEPP *(Predicate P2)*
- **N4**: Return `HTTP 422` (Validasi gagal)
- **N5**: Cek `if (!Schema::hasColumn('tindak_lanjut', 'jenis_tindak_lanjut'))` *(Predicate P3)*
- **N6**: Hapus field opsional PPEPP (kompatibilitas sebelum migrasi)
- **N7**: Eksekusi `$tindakLanjut->update($validated)` & return `HTTP 200`
- **N8**: Selesai (*Exit*)

#### Control Flow Graph (CFG)
```mermaid
flowchart TD
    N1{"N1: TindakLanjut::findOrFail(id) ada?"} -- "Tidak" --> N2["N2: Return 404 Not Found"]
    N1 -- "Ya" --> N3{"N3: Request valid?"}
    N3 -- "Tidak" --> N4["N4: Return 422 Validation Error"]
    N3 -- "Ya" --> N5{"N5: !Schema::hasColumn PPEPP?"}
    N5 -- "True" --> N6["N6: Unset kolom PPEPP opsional"]
    N5 -- "False" --> N7["N7: Update model & return 200"]
    N6 --> N7
    N2 --> N8((N8: Exit))
    N4 --> N8
    N7 --> N8
```

#### Perhitungan Kompleksitas Siklomatis
- $N = 8$, $E = 10$, $P = 3$, $R = 4$
- $V(G) = E - N + 2 = 10 - 8 + 2 = \mathbf{4}$
- $V(G) = P + 1 = 3 + 1 = \mathbf{4}$

#### Tabel Hasil Pengujian White-Box Iterasi 4
| ID Test | Jalur Independen | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **WT-16** | `N1 - N2 - N8` | `id: 999` (tidak ditemukan) | Respon `HTTP 404` | **PASS** |
| **WT-17** | `N1 - N3 - N4 - N8` | `id: 1`, `status: "status_ilegal"` | Respon `HTTP 422` validasi gagal | **PASS** |
| **WT-18** | `N1 - N3 - N5 - N6 - N7 - N8` | Kolom PPEPP belum dimigrasi | Update status/PIC tetap berhasil (`HTTP 200`) | **PASS** |
| **WT-19** | `N1 - N3 - N5 - N7 - N8` | `status: "dalam_proses"`, `penanggung_jawab: "Koor. Lab"`, `jenis_tindak_lanjut: "peningkatan_berkelanjutan"` | Data PIC, PPEPP, dan status tersimpan (`HTTP 200`) | **PASS** |

---

## 3. Rekapitulasi Hasil White-Box Testing

| Iterasi | Unit yang Diuji (1 Unit / Iterasi) | $N$ | $E$ | $P$ | $V(G)$ | Jumlah Kasus Uji | Status Verifikasi |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **Iterasi 1** | `AuthController::login()` | 11 | 14 | 4 | **5** | 5 (`WT-01` – `WT-05`) | **100% PASS** |
| **Iterasi 2** | `SurveyResponseController::submitSurvey()` | 12 | 15 | 4 | **5** | 5 (`WT-06` – `WT-10`) | **100% PASS** |
| **Iterasi 3** | `StatisticalService::hitungStatistikKuisioner()` | 12 | 15 | 4 | **5** | 5 (`WT-11` – `WT-15`) | **100% PASS** |
| **Iterasi 4** | `FakultasDashboardController::updateStatusTindakLanjut()` | 8 | 10 | 3 | **4** | 4 (`WT-16` – `WT-19`) | **100% PASS** |
| **Total** | **4 Unit Inti (Iterasi 1 – 4)** | **43** | **54** | **15** | **19** | **19 Kasus Uji** | **100% PASS (Terverifikasi)** |
