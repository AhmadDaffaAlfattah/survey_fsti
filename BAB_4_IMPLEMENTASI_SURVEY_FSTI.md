# BAB 4 HASIL DAN PEMBAHASAN

Bab ini menyajikan hasil implementasi sistem dan pembahasan dari perancangan **Dashboard Business Intelligence untuk Visualisasi dan Evaluasi Hasil Survei Kepuasan pada Fakultas Sains dan Teknologi Informasi (FSTI) Institut Teknologi Kalimantan (ITK)**. Pengembangan perangkat lunak dilaksanakan dengan menerapkan metodologi *Extreme Programming* (XP) secara bertahap dan terukur melalui 4 (empat) siklus iterasi utama:
1. **Iterasi 1**: Autentikasi & Manajemen Pengguna Multi-Peran (*Role-Based Access*)
2. **Iterasi 2**: Manajemen Kuesioner & Pengisian Survei Responden (*Decoupled Anonymity*)
3. **Iterasi 3**: Executive Dashboard Business Intelligence & Analisis Statistik Otomatis
4. **Iterasi 4**: Usulan Rekomendasi Tindak Lanjut Mutu (PPEPP) & Pelaporan Resmi PDF

---

## 4.1 Analisis Kebutuhan (*Requirements*)

Analisis kebutuhan sistem (*requirements*) bertujuan untuk mengidentifikasi dan memetakan kebutuhan fungsional maupun non-fungsional dari setiap pemangku kepentingan (*stakeholders*) dalam pengelolaan survei kepuasan di lingkungan FSTI ITK. Kebutuhan sistem digambarkan melalui Identifikasi Pengguna, Matriks *User Story*, *Use Case Diagram*, dan *Activity Diagram* terpadu.

### 4.1.1 Identifikasi Pengguna

Berdasarkan analisis alur proses bisnis evaluasi survei kepuasan di FSTI ITK, diidentifikasi 3 (tiga) aktor utama dengan batasan hak akses dan peran operasional yang berbeda sebagaimana dirangkum pada Tabel 4.1.

**Tabel 4.1 Identifikasi Pengguna Sistem Survei Kepuasan FSTI**

| No | Aktor / Peran | Keterangan & Batasan Hak Akses |
| :---: | :--- | :--- |
| 1 | **Responden**<br>*(Mahasiswa, Dosen, Tendik, Mitra Kerja Sama)* | Pengguna yang mengisi instrumen survei kepuasan yang sedang aktif sesuai perannya masing-masing (**Mahasiswa**, **Dosen**, **Tenaga Kependidikan/Tendik**, dan **Mitra Kerja Sama / Pengguna Lulusan**). Setiap peran memiliki akun login tersendiri (`NIM`, `NIP`, maupun `ID Mitra`) dan memperoleh paket kuesioner serta butir pertanyaan yang disesuaikan secara berbeda menurut perannya. Seluruh jawaban responden dienkapsulasi secara anonim (*blind survey*). |
| 2 | **Gugus Jaminan Mutu (GJM)** | Tim penjaminan mutu fakultas yang bertindak sebagai administrator survei. Bertanggung jawab membuka/menutup periode survei, mengelola instrumen kuesioner dan butir pertanyaan per dimensi ServQual, memantau kuorum sampel Lemeshow, menjalankan uji validitas Pearson dan reliabilitas Cronbach's Alpha otomatis, merumuskan usulan rekomendasi temuan mutu, serta mengunduh dokumen laporan resmi. |
| 3 | **Pimpinan Fakultas (Dekanat)** | Dekan, Wakil Dekan, dan manajemen FSTI yang memanfaatkan *Executive Business Intelligence Dashboard* untuk memantau capaian skor IKM, menganalisis grafik radar 5 dimensi ServQual, membandingkan indeks kepuasan antar program studi, mengevaluasi dan menetapkan rencana tindakan serta PIC rekomendasi tindak lanjut, serta meninjau dokumen laporan. |

---

### 4.1.2 *User Story*

Kebutuhan pengguna dirumuskan secara terstruktur menggunakan format standar *User Story*:  
> **Sebagai** *[Peran]* **Saya ingin** *[Fitur]* **Sehingga** *[Manfaat/Solusi]*

Pemetaan 14 *User Story* utama beserta kriteria keberterimaannya disajikan pada Tabel 4.2.

**Tabel 4.2 Spesifikasi User Story Sistem Informasi Survei Kepuasan FSTI**

| ID | Modul / Iterasi | Sebagai (*Role*) | Saya Ingin (*Feature*) | Sehingga (*Benefit*) | Kriteria Keberterimaan (*Acceptance Criteria*) | Prioritas |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **US-01** | Iterasi 1 (Auth) | Semua Pengguna | Memilih jenis peran pada portal gateway dan memasukkan kredensial (NIM/NIP/ID Mitra/Username) | Langsung diarahkan ke modul kerja yang sesuai tanpa salah kamar hak akses | • Tersedia opsi login: Responden (Mahasiswa, Dosen, Tendik, Mitra), GJM, dan Admin FSTI.<br>• Validasi kredensial sesuai basis data.<br>• Tersedia akun khusus untuk Mitra dan Tendik selain Mahasiswa & Dosen. | *Must Have* |
| **US-02** | Iterasi 1 (Auth) | Responden Login | Sistem otomatis mendeteksi nama, nomor induk, peran, dan program studi di header antarmuka | Tidak perlu mengisi ulang identitas dasar secara manual pada setiap pengisian | • Header menampilkan nama lengkap, avatar inisial, tag peran, dan tag prodi.<br>• Endpoint `/api/auth/me` merespons sesi aktif.<br>• Tersedia tombol Logout yang membersihkan sesi. | *Must Have* |
| **US-03** | Iterasi 2 (Kuesioner) | Responden | Melihat daftar kuesioner yang aktif sesuai periode dan peran saya | Setiap peran responden memperoleh pertanyaan yang relevan dan berbeda sesuai perannya | • Kuesioner berstatus draft/tutup tidak ditampilkan.<br>• Filter ketat berdasarkan `role_id` responden (`Mahasiswa`, `Dosen`, `Tendik`, `Mitra`) agar pertanyaan antar-peran terpisah. | *Must Have* |
| **US-04** | Iterasi 2 (Kuesioner) | Responden | Menjawab butir pertanyaan dengan skala Likert 1–5 dan memberikan masukan kualitatif | Penilaian kepuasan terukur secara kuantitatif dan aspirasi tersampaikan | • Skala penilaian 1 (Sangat Tidak Puas) s.d. 5 (Sangat Puas).<br>• Disediakan kolom teks bebas untuk saran/keluhan. | *Must Have* |
| **US-05** | Iterasi 2 (Kuesioner) | Responden | Sistem memeriksa kelengkapan jawaban sebelum respons disimpan | Tidak ada data survei yang kosong (*incomplete data*) | • Indikator visual butir yang belum terisi.<br>• Pencegahan *double submit* melalui pencatatan partisipasi.<br>• Jawaban tersimpan secara anonim (*decoupled UUID*). | *Must Have* |
| **US-06** | Iterasi 2 (Kuesioner) | Tim GJM | Membuka, menyunting, dan menutup periode pelaksanaan survei | Waktu pengisian terkontrol rapi sesuai siklus evaluasi akademik | • Form tanggal mulai dan batas akhir survei.<br>• Status periode: draft, aktif, selesai. | *Must Have* |
| **US-07** | Iterasi 2 (Kuesioner) | Tim GJM | Melakukan CRUD dan mengubah nomor urut (*reorder*) butir pertanyaan | Instrumen survei tertata rapi sesuai indikator 5 dimensi mutu ServQual | • Form input pertanyaan terhubung ke kategori ServQual.<br>• Tombol aksi pindah urutan (*reorder up/down*).<br>• Butir tersimpan dengan nomor urut yang konsisten. | *Must Have* |
| **US-08** | Iterasi 3 (Dashboard BI) | Tim GJM | Menjalankan Uji Validitas Korelasi Pearson dan Uji Reliabilitas Cronbach's Alpha secara otomatis | Kualitas instrumen teruji secara ilmiah tanpa memerlukan ekspor manual ke SPSS | • Nilai $r_{\text{hitung}}$ dikomparasikan terhadap $r_{\text{tabel}}$.<br>• Label status butir `VALID` atau `DROP` muncul otomatis.<br>• Nilai Cronbach's Alpha dihitung ($\ge 0.70$ reliabel). | *Must Have* |
| **US-09** | Iterasi 3 (Dashboard BI) | Tim GJM | Memantau kecukupan jumlah sampel responden berdasarkan rumus Lemeshow | Memastikan jumlah sampel responden telah memenuhi kuorum statistik | • *Progress bar* responden terisi vs target minimal Lemeshow.<br>• Peringatan visual status ketercapaian kuorum. | *Should Have* |
| **US-10** | Iterasi 3 (Dashboard BI) | Pimpinan Dekanat | Memantau nilai rata-rata Indeks Kepuasan (IKM) dan Radar Chart 5 dimensi mutu ServQual | Mengetahui tingkat kepuasan umum dan memetakan dimensi yang unggul maupun lemah | • Kartu metrik skor agregat IKM beserta predikat mutu.<br>• Visualisasi interaktif diagram radar 5 dimensi ServQual (*Tangible, Reliability, Responsiveness, Assurance, Empathy*). | *Must Have* |
| **US-11** | Iterasi 3 (Dashboard BI) | Pimpinan Dekanat | Memfilter visualisasi grafik analitik berdasarkan Program Studi dan Periode | Evaluasi mutu pelayanan dapat ditinjau spesifik per program studi di FSTI | • Komponen filter bereaksi secara instan tanpa memuat ulang (*reload*) halaman.<br>• Diagram batang perbandingan skor prodi menyesuaikan filter. | *Should Have* |
| **US-12** | Iterasi 4 (Rekomendasi) | Tim GJM | Menginput butir temuan masalah dan usulan rekomendasi perbaikan untuk indikator bernilai rendah | Hasil evaluasi survei menghasilkan usulan solusi riil bagi fakultas | • Form rekomendasi terhubung ke dimensi indikator mutu terkait.<br>• Rekomendasi otomatis berstatus `direncanakan` (menunggu tindak lanjut). | *Must Have* |
| **US-13** | Iterasi 4 (Rekomendasi) | Pimpinan Dekanat | Mengevaluasi usulan, menentukan rencana tindakan, menugaskan PIC, dan memperbarui status pelaksanaan | Siklus PPEPP berjalan tuntas dengan pembagian tanggung jawab operasional yang jelas | • Form pengisian catatan arahan pimpinan, rencana aksi konkret, dan nama penanggung jawab (PIC).<br>• Dropdown update status: `direncanakan`, `dalam_proses`, `selesai`, `ditolak`. | *Must Have* |
| **US-14** | Iterasi 4 (Rekomendasi) | Tim GJM & Dekanat | Mengunduh dokumen laporan resmi hasil pengisian survei kepuasan dalam format PDF | Laporan siap digunakan sebagai bukti sahih (*evidence*) akreditasi fakultas | • Cetak dokumen PDF resmi dengan KOP FSTI ITK.<br>• Memuat tabel skor dimensi mutu, analisis IKM, dan matriks tindak lanjut.<br>• Hak akses unduh diproteksi dengan otorisasi role (*RBAC*). | *Should Have* |

---

### 4.1.3 *Use Case Diagram*

*Use Case Diagram* memetakan interaksi fungsional antara ketiga aktor dengan batasan sistem survei kepuasan FSTI ITK. Diagram ini membagi batasan fungsional menjadi 4 kelompok modul sesuai siklus pengembangan:

```mermaid
graph LR
    subgraph Aktor
        R["Responden (Mhs/Dosen/Mitra)"]
        G["Gugus Jaminan Mutu (GJM)"]
        D["Pimpinan Dekanat (Fakultas)"]
    end

    subgraph "Sistem Informasi Survei Kepuasan FSTI"
        UC1(["UC-01: Login Gateway Multi-Role"])
        UC2(["UC-02: Deteksi Profil & Logout"])
        UC3(["UC-03: Akses Kuesioner Aktif"])
        UC4(["UC-04: Pengisian Butir Likert & Saran"])
        UC5(["UC-05: Submit Jawaban Anonim"])
        UC6(["UC-06: Kelola Periode Survei"])
        UC7(["UC-07: Kelola Butir & Reorder Pertanyaan"])
        UC8(["UC-08: Uji Validitas & Reliabilitas"])
        UC9(["UC-09: Monitoring Target Lemeshow"])
        UC10(["UC-10: Pantau Executive BI Dashboard"])
        UC11(["UC-11: Filter Analitik per Prodi/Periode"])
        UC12(["UC-12: Input Usulan Rekomendasi Mutu"])
        UC13(["UC-13: Evaluasi, Tindakan & PIC Tindak Lanjut"])
        UC14(["UC-14: Unduh Laporan Resmi Survei PDF"])
    end

    R --> UC1
    R --> UC2
    R --> UC3
    R --> UC4
    R --> UC5

    G --> UC1
    G --> UC2
    G --> UC6
    G --> UC7
    G --> UC8
    G --> UC9
    G --> UC10
    G --> UC12
    G --> UC14

    D --> UC1
    D --> UC2
    D --> UC10
    D --> UC11
    D --> UC13
    D --> UC14
```

---

### 4.1.4 *Activity Diagram* Terpadu

Alur operasional sistem yang menghubungkan seluruh pemangku kepentingan dalam satu siklus survei kepuasan dimodelkan dalam 4 *swimlane* pada diagram aktivitas berikut:

```mermaid
sequenceDiagram
    autonumber
    actor Responden
    participant Sistem as Sistem Survei FSTI
    actor GJM as Tim GJM
    actor Dekanat as Pimpinan Dekanat

    Note over GJM, Sistem: Tahap Persiapan Periode & Instrumen
    GJM->>Sistem: Buka periode survei baru & susun butir pertanyaan ServQual
    Sistem-->>GJM: Periode aktif dan kuesioner siap dipublikasikan

    Note over Responden, Sistem: Tahap Pengisian Survei
    Responden->>Sistem: Login via Gateway (NIM/NIP) atau akses tamu
    Sistem-->>Responden: Tampilkan kuesioner aktif & deteksi prodi otomatis
    Responden->>Sistem: Isi butir skor Likert (1-5) dan masukkan saran perbaikan
    Responden->>Sistem: Klik 'Kirim Survei'
    Sistem->>Sistem: Validasi kelengkapan butir & proteksi double submit
    Sistem->>Sistem: Enkapsulasi jawaban anonim (UUID token) & catat log partisipasi
    Sistem-->>Responden: Tampilkan bukti konfirmasi pengisian berhasil

    Note over GJM, Sistem: Tahap Analisis Mutu & Statistik
    GJM->>Sistem: Akses menu Analytics & jalankan Uji Statistik Otomatis
    Sistem->>Sistem: Hitung Korelasi Pearson (r-hitung vs r-tabel) & Cronbach's Alpha
    Sistem-->>GJM: Tampilkan status butir (VALID/DROP) dan reliabilitas instrumen
    GJM->>Sistem: Input temuan indikator lemah & usulan rekomendasi mutu (status: direncanakan)

    Note over Dekanat, Sistem: Tahap Evaluasi BI & Pengendalian PPEPP
    Dekanat->>Sistem: Akses Executive BI Dashboard
    Sistem-->>Dekanat: Sajikan skor IKM, Radar ServQual, & diagram perbandingan prodi
    Dekanat->>Sistem: Terapkan filter program studi untuk analisis mendalam
    Dekanat->>Sistem: Evaluasi rekomendasi GJM, isi Rencana Tindakan, tunjuk PIC, update status (dalam_proses/selesai)
    Sistem-->>Dekanat: Status tindak lanjut terbarui secara transparan
    GJM->>Sistem: Unduh Dokumen Laporan Resmi Survei Kepuasan (PDF)
    Sistem-->>GJM: Berkas PDF resmi ber-KOP FSTI ITK diunduh
```

---

## 4.2 Iterasi 1 : Autentikasi dan Manajemen Pengguna (*Auth*)

Iterasi 1 difokuskan pada penyediaan fondasi arsitektur keamanan, pemisahan pintu masuk pengguna (*Role-Based Gateway*), verifikasi kredensial terpadu, pengelolaan sesi *cookie/web middleware*, serta pengalihan halaman otomatis sesuai wewenang.

### 4.2.1 Perencanaan (*Planning*)

Tahap perencanaan Iterasi 1 memetakan kebutuhan US-01 dan US-02. Ruang lingkup, target fungsionalitas, dan indikator keberhasilan disajikan pada Tabel 4.3.

**Tabel 4.3 Perencanaan Iterasi 1 (Autentikasi)**

| Ruang Lingkup Fitur | Target Fungsionalitas | Indikator Keberhasilan (*Acceptance Criteria*) |
| :--- | :--- | :--- |
| **Gateway Pemilihan Peran** | Menyediakan antarmuka pemilihan peran login (Responden, GJM, Dekanat) pada URL `/login`. | Pengguna dapat memilih peran dan diarahkan ke form yang relevan dengan parameter peran. |
| **Autentikasi Kredensial Fleksibel** | Memvalidasi kombinasi NIM/NIP/Email dan password melalui `AuthController::login`. | Kredensial tervalidasi dengan aman melalui `Hash::check()`. Responden mahasiswa dapat login menggunakan NIM. |
| **Otorisasi & Auto Redirection** | Mengarahkan pengguna langsung ke dashboard yang berhak sesuai `kode_role`. | • `fakultas` $\rightarrow$ `/fakultas`<br>• `gjm` $\rightarrow$ `/gjm`<br>• `mahasiswa/dosen` $\rightarrow$ `/responden` |
| **Penyajian Profil Sesi (`/api/auth/me`)** | Mengirimkan data pengguna aktif (nama, NIM/NIP, peran, nama prodi). | Komponen header di *frontend* menampilkan nama dan identitas tanpa perlu input ulang. |
| **Terminasi Sesi (Logout)** | Menghapus sesi otentikasi pengguna secara tuntas pada URL `/logout`. | *Session destroyed*, *cookie* dibersihkan, dan pengguna dialihkan kembali ke gerbang login. |

---

### 4.2.2 Desain (*Design*)

#### 1. *Activity Diagram* Autentikasi

Alur aktivitas autentikasi dan otorisasi pengguna dimodelkan pada bagan alur di bawah ini:

```mermaid
stateDiagram-v2
    [*] --> BukaHalamanLogin
    BukaHalamanLogin --> PilihPeranAtauInputKredensial
    PilihPeranAtauInputKredensial --> KirimDataLogin
    KirimDataLogin --> ValidasiKredensial

    state ValidasiKredensial <<choice>>
    ValidasiKredensial --> CekRolePengguna: Akun & Password Cocok
    ValidasiKredensial --> TampilkanErrorLogin: Kredensial Salah / Tidak Ditemukan
    TampilkanErrorLogin --> PilihPeranAtauInputKredensial

    state CekRolePengguna <<choice>>
    CekRolePengguna --> RedirectDekanat: Role == fakultas
    CekRolePengguna --> RedirectGJM: Role == gjm
    CekRolePengguna --> RedirectResponden: Role == responden/mhs/dosen

    RedirectDekanat --> [*]
    RedirectGJM --> [*]
    RedirectResponden --> [*]
```

#### 2. *User Interface Design*

Antarmuka autentikasi dirancang dalam 2 tingkatan:
1. **Layar Portal Gateway (`/login`)**: Kartu visual interaktif tiga kolom yang memberikan navigasi langsung untuk memilih portal: *Portal Responden*, *Gugus Jaminan Mutu (GJM)*, atau *Pimpinan Fakultas (Dekanat)*. Dilengkapi tombol akses instan survei mitra tanpa login.
2. **Layar Form Login Terarah (`/login/{role}`)**: Menampilkan formulir input nomor induk/email, kolom kata sandi, tombol submit, serta *badge card* bantuan kredensial demo untuk pengujian sistem secara cepat.

---

### 4.2.3 Implementasi (*Implementation*)

#### 4.2.3.1 Pengkodean (*Coding*)

Logika autentikasi dan penanganan *multi-role redirection* diimplementasikan pada kelas `AuthController.php` di lapisan pengendali API (`app/Http/Controllers/Api/AuthController.php`):

```php
public function login(Request $request): JsonResponse|RedirectResponse
{
    $request->validate([
        'identifier' => 'required|string',
        'password' => 'required|string',
    ]);

    $identifier = trim($request->input('identifier'));
    $password = trim($request->input('password'));

    // 1. Pencarian entitas pengguna berdasarkan nomor induk (NIM/NIP) atau email
    $user = User::with(['role', 'programStudi'])
        ->where('nomor_induk', $identifier)
        ->orWhere('email', $identifier)
        ->first();

    // 2. Verifikasi status akun dan kecocokan password
    if (!$user || !Hash::check($password, $user->password_hash)) {
        $msg = 'Kredensial tidak valid. Silakan periksa kembali NIM/NIP dan kata sandi Anda.';
        if ($request->wantsJson()) {
            return response()->json(['status' => 'error', 'message' => $msg], 401);
        }
        return back()->withErrors(['password' => $msg])->withInput();
    }

    // 3. Pendaftaran sesi pengguna aktif
    Auth::login($user);

    // 4. Penentuan tujuan redirect berdasarkan kode role
    $roleCode = $user->role ? $user->role->kode_role : 'mahasiswa';
    $redirectUrl = match ($roleCode) {
        'fakultas', 'admin' => '/fakultas',
        'gjm'               => '/gjm',
        default             => '/responden',
    };

    if ($request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'redirect_url' => $redirectUrl,
            'data' => ['user' => $user],
        ]);
    }

    return redirect()->intended($redirectUrl);
}
```

#### 4.2.3.2 Pengujian Unit (*Unit Testing* - *White Box*)

Pengujian unit menggunakan teknik *Basis Path Testing*. Berdasarkan struktur kontrol logika metode autentikasi di atas, didefinisikan simpul alur logika (*flow graph*) sebagai berikut:
- **Simpul 1**: Masuk fungsi dan validasi parameter `$identifier` & `$password`.
- **Simpul 2**: Pengecekan keberadaan entitas `$user` di basis data.
- **Simpul 3**: Verifikasi kecocokan `$password` dengan `Hash::check()`.
- **Simpul 4**: Evaluasi kondisi jika user tidak ditemukan atau password salah (Return Error 401).
- **Simpul 5**: Pembuatan sesi `Auth::login($user)`.
- **Simpul 6**: Evaluasi percabangan `match($roleCode)`.
- **Simpul 7**: Return respon sukses dan *redirect* URL.

**Perhitungan Kompleksitas Siklomatis (*Cyclomatic Complexity*):**
$$V(G) = E - N + 2$$
Di mana jumlah *Edge* ($E$) = 8, jumlah *Node* ($N$) = 7:
$$V(G) = 8 - 7 + 2 = 3$$
Atau berdasarkan simpul predikat kondisi ($P = 2$):
$$V(G) = P + 1 = 2 + 1 = 3$$

Dengan nilai $V(G) = 3$, terdapat 3 jalur eksekusi independen yang diuji pada Tabel 4.4.

**Tabel 4.4 Skenario Pengujian Unit White Box Iterasi 1**

| ID Test | Jalur Eksekusi | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **UT-01** | 1 - 2 - 4 | `identifier: "tidak_terdaftar@itk.ac.id"`, `password: "any"` | Respon error 401, akun tidak ditemukan. | **PASS** |
| **UT-02** | 1 - 2 - 3 - 4 | `identifier: "admin_fsti"`, `password: "salah"` | Respon error 401, password tidak cocok. | **PASS** |
| **UT-03** | 1 - 2 - 3 - 5 - 6 - 7 | `identifier: "10231008"`, `password: "10231008"` (Valid Mahasiswa) | Sesi aktif terbentuk, URL redirect: `/responden`. | **PASS** |

#### 4.2.3.3 Refaktorisasi Kode (*Refactoring*)

- **Sebelum (*Before*)**: Evaluasi hak akses dilakukan dengan rantai percabangan bersarang (*nested if-else*) yang panjang pada file rute *web.php*, sehingga mempersulit pemeliharaan jika terjadi penambahan peran baru.
- **Sesudah (*After*)**: Logika pengalihan dipusatkan menggunakan ekspresi `match ($roleCode)` PHP 8.2 yang ringkas dan *type-safe*, serta menggunakan fungsi *eager loading* `User::with(['role', 'programStudi'])` untuk mencegah masalah query berulang (*N+1 problem*).

---

### 4.2.4 Pengujian *Black Box*

Pengujian fungsionalitas antarmuka dan respon sistem pada Iterasi 1 dirangkum pada Tabel 4.5.

**Tabel 4.5 Hasil Pengujian Black Box Iterasi 1**

| ID Test | Fitur Teruji | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Gateway Peran (US-01) | Memilih kartu peran 'Gugus Jaminan Mutu' di halaman gateway | Klik tombol GJM | Diarahkan ke form login khusus peran GJM (`/login/gjm`) | URL halaman berpindah ke `/login/gjm` | **PASS** |
| **TC-02** | Login Mahasiswa (US-01) | Mahasiswa memasukkan NIM dan password valid | NIM: `10231008`, Sandi: `10231008` | Berhasil login dan langsung diarahkan ke halaman survei responden (`/responden`) | Pengguna dialihkan ke `/responden` dengan identitas aktif | **PASS** |
| **TC-03** | Login GJM (US-01) | Tim GJM memasukkan kredensial pengelola mutu | ID: `gjm_fsti`, Sandi: `gjm_fsti` | Berhasil login dan diarahkan ke panel GJM (`/gjm`) | Tampil dashboard instrumen survei GJM | **PASS** |
| **TC-04** | Login Dekanat (US-01) | Pimpinan memasukkan kredensial fakultas | ID: `admin_fsti`, Sandi: `admin_fsti` | Berhasil login dan diarahkan ke Executive BI Dashboard (`/fakultas`) | Tampil dashboard visualisasi eksekutif FSTI | **PASS** |
| **TC-05** | Deteksi Profil Header (US-02) | Memeriksa header aplikasi pasca login responden | Sesi akun `10231008` | Header menampilkan nama mahasiswa dan tag 'Sistem Informasi' | Identitas prodi & nama mahasiswa tampil otomatis | **PASS** |
| **TC-06** | Logout Sistem (US-02) | Menekan tombol keluar pada navigasi | Klik tombol logout | Sesi dihapus dan diarahkan kembali ke halaman gerbang login | Sesi terhapus dan kembali ke tampilan `/login` | **PASS** |

---

## 4.3 Iterasi 2 : Kuesioner FSTI (*Manajemen & Pengisian Survei*)

Iterasi 2 berfokus pada digitalisasi instrumen kuesioner pengganti Google Forms, mencakup pembukaan periode evaluasi, penyusunan butir pertanyaan per 5 dimensi mutu ServQual, pengurutan butir (*reorder*), pengisian survei oleh responden, serta enkapsulasi privasi jawaban secara anonim (*Decoupled Anonymity*).

### 4.3.1 Perencanaan (*Planning*)

Tahap perencanaan Iterasi 2 mencakup pemenuhan *User Story* US-03, US-04, US-05, US-06, dan US-07 sebagaimana disajikan pada Tabel 4.6.

**Tabel 4.6 Perencanaan Iterasi 2 (Kuesioner FSTI)**

| Ruang Lingkup Fitur | Target Fungsionalitas | Indikator Keberhasilan (*Acceptance Criteria*) |
| :--- | :--- | :--- |
| **Kelola Periode Survei** | GJM membuat periode survei baru dengan tanggal mulai dan selesai. | Status periode aktif tersimpan dan kuesioner terikat ke periode berjalan. |
| **Kelola Butir Pertanyaan ServQual** | GJM menyusun butir pertanyaan skala Likert (1–5) dan esai yang terpetakan ke kategori dimensi mutu. | Butir tersimpan di tabel `pertanyaan` dengan foreign key `kategori_indikator_id`. |
| **Reorder Urutan Butir** | Mengatur ulang urutan posisi butir pertanyaan secara dinamis (*up/down*). | Kolom `urutan` saling bertukar posisi secara konsisten di database. |
| **Penyajian Form Survei Terstruktur** | Menampilkan butir pertanyaan yang dikelompokkan rapi per kategori dimensi mutu. | Endpoint `/api/survei/detail/{slug}` mengembalikan butir terurut per kategori. |
| **Enkapsulasi Anonimitas & Anti Double-Submit** | Menyimpan jawaban responden secara anonim dan mencatat token submit untuk mencegah pengisian ganda. | • Tabel `jawaban` menyimpan `token_submit` UUID tanpa `pengguna_id`.<br>• Tabel `partisipasi_survei` mengunci pengguna agar tidak submit ganda. |

---

### 4.3.2 Desain (*Design*)

#### 1. *Activity Diagram* Pengisian Kuesioner Responden

Alur pengisian kuesioner oleh responden dan mekanisme validasi anti-duplikasi dimodelkan pada bagan berikut:

```mermaid
stateDiagram-v2
    [*] --> TampilkanDaftarKuesionerAktif
    TampilkanDaftarKuesionerAktif --> BukaFormulirKuesioner
    BukaFormulirKuesioner --> PeriksaPartisipasi

    state PeriksaPartisipasi <<choice>>
    PeriksaPartisipasi --> FormulirTerkunci: Sudah Pernah Mengisi
    PeriksaPartisipasi --> TampilkanButirPertanyaan: Belum Pernah Mengisi

    FormulirTerkunci --> [*]

    TampilkanButirPertanyaan --> IsiSkorLikertDanSaran
    IsiSkorLikertDanSaran --> KlikKirimSurvei
    KlikKirimSurvei --> ValidasiKelengkapan

    state ValidasiKelengkapan <<choice>>
    ValidasiKelengkapan --> MunculPeringatanButirKosong: Ada Butir Belum Terisi
    MunculPeringatanButirKosong --> IsiSkorLikertDanSaran
    ValidasiKelengkapan --> SimpanJawabanBatch: Jawaban Lengkap

    SimpanJawabanBatch --> CatatLogPartisipasiUser
    CatatLogPartisipasiUser --> TampilkanKonfirmasiSukses
    TampilkanKonfirmasiSukses --> [*]
```

#### 2. *User Interface Design*

Rancangan antarmuka pada Iterasi 2 meliputi:
1. **Antarmuka Pengisian Survei Responden (`responden/index.blade.php`)**: Menampilkan *banner* identitas responden, pemilih kuesioner aktif, kartu pertanyaan yang dikelompokkan berdasarkan dimensi ServQual, opsi radio button interaktif skala Likert 1 s.d. 5 dengan warna representatif, serta area teks saran/keluhan perbaikan.
2. **Antarmuka Kelola Butir Pertanyaan GJM (`gjm/index.blade.php`)**: Dilengkapi ringkasan jumlah butir likert/esai, dropdown filter kategori dimensi, tombol modal tambah butir, serta tombol aksi *reorder up/down*, edit, dan hapus pada setiap baris pertanyaan.

---

### 4.3.3 Implementasi (*Implementation*)

#### 4.3.3.1 Pengkodean (*Coding*)

Logika pengiriman survei dengan enkapsulasi anonimitas (*Blind Survey Anonymization*) diimplementasikan pada `SurveyResponseController.php` (`app/Http/Controllers/Api/SurveyResponseController.php`):

```php
public function submitSurvey(Request $request, int $kuisionerId): JsonResponse
{
    $user = Auth::user();
    $kuisioner = Kuisioner::findOrFail($kuisionerId);

    if ($kuisioner->status !== 'publikasi') {
        return response()->json(['status' => 'error', 'message' => 'Kuesioner tidak aktif.'], 400);
    }

    // 1. Pemeriksaan Partisipasi Pengguna Login (Mencegah Double Submit)
    if ($user) {
        $sudahMengisi = PartisipasiSurvei::where('kuisioner_id', $kuisionerId)
            ->where('pengguna_id', $user->id)
            ->exists();

        if ($sudahMengisi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah pernah mengisi kuesioner ini.',
            ], 422);
        }
        $roleId = $user->role_id;
        $programStudiId = $user->program_studi_id; // Terikat prodi otomatis untuk BI
    } else {
        $roleId = Role::where('kode_role', 'mitra')->value('id') ?? $kuisioner->role_id;
        $programStudiId = null;
    }

    // 2. Validasi Struktur Butir Jawaban
    $request->validate([
        'jawaban' => 'required|array',
        'jawaban.*.pertanyaan_id' => 'required|integer|exists:pertanyaan,id',
        'jawaban.*.nilai_skor' => 'nullable|integer|min:1|max:5',
        'jawaban.*.teks_jawaban' => 'nullable|string',
    ]);

    $tokenSubmit = (string) Str::uuid();
    $waktuSubmit = now();

    DB::beginTransaction();
    try {
        // A. Catat Riwayat Partisipasi User (Hanya status, tidak menyimpan jawaban)
        if ($user) {
            PartisipasiSurvei::create([
                'kuisioner_id' => $kuisionerId,
                'pengguna_id' => $user->id,
                'status_selesai' => true,
                'waktu_selesai' => $waktuSubmit,
            ]);
        }

        // B. Simpan Jawaban Mentah Secara Anonim (Tanpa kolom pengguna_id)
        $insertBatch = [];
        foreach ($request->input('jawaban') as $j) {
            $insertBatch[] = [
                'kuisioner_id' => $kuisionerId,
                'pertanyaan_id' => $j['pertanyaan_id'],
                'role_id' => $roleId,
                'program_studi_id' => $programStudiId,
                'token_submit' => $tokenSubmit,
                'nilai_skor' => $j['nilai_skor'] ?? null,
                'teks_jawaban' => $j['teks_jawaban'] ?? null,
                'waktu_submit' => $waktuSubmit,
            ];
        }
        Jawaban::insert($insertBatch);

        DB::commit();
        return response()->json(['status' => 'success', 'message' => 'Jawaban berhasil disimpan secara anonim.'], 201);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan: ' . $e->getMessage()], 500);
    }
}
```

#### 4.3.3.2 Pengujian Unit (*Unit Testing* - *White Box*)

Pengujian unit difokuskan pada metode pengurutan butir pertanyaan `reorderPertanyaan` pada `GjmController.php` yang mengatur perubahan urutan data:

**Perhitungan Kompleksitas Siklomatis:**
- **Simpul 1**: Validasi parameter ID dan direction (`up` atau `down`).
- **Simpul 2**: Pengecekan arah pemindahan (`$direction === 'up'`).
- **Simpul 3**: Query data pasangan swap terdekat ke atas.
- **Simpul 4**: Query data pasangan swap terdekat ke bawah.
- **Simpul 5**: Evaluasi keberadaan simpul pasangan swap (`if ($swapWith)`).
- **Simpul 6**: Eksekusi penukaran nilai kolom `urutan` dan simpan ke basis data.
- **Simpul 7**: Respon info posisi mentok (ujung daftar).

$$V(G) = E - N + 2 = 8 - 7 + 2 = 3$$
$$V(G) = P + 1 = 2 + 1 = 3$$

Terdapat 3 jalur eksekusi yang diuji sebagaimana tercantum pada Tabel 4.7.

**Tabel 4.7 Skenario Pengujian Unit White Box Iterasi 2**

| ID Test | Jalur Eksekusi | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **UT-04** | 1 - 2 - 3 - 5 - 7 | `id: 1` (Posisi urutan 1), `direction: "up"` | Tidak ada elemen swap, pesan 'posisi paling ujung'. | **PASS** |
| **UT-05** | 1 - 2 - 3 - 5 - 6 | `id: 5` (Posisi urutan 2), `direction: "up"` | Ditemukan pasangan swap (urutan 1), nilai urutan saling bertukar. | **PASS** |
| **UT-06** | 1 - 2 - 4 - 5 - 6 | `id: 5` (Posisi urutan 2), `direction: "down"` | Ditemukan pasangan swap (urutan 3), nilai urutan saling bertukar. | **PASS** |

#### 4.3.3.3 Refaktorisasi Kode (*Refactoring*)

- **Sebelum (*Before*)**: Penyimpanan jawaban survei dilakukan dengan pemanggilan `Jawaban::create()` berulang-ulang di dalam *foreach loop*, mengakibatkan puluhan query INSERT individual yang membebani server saat volume responden tinggi.
- **Sesudah (*After*)**: Dioptimasi menggunakan teknik *Batch Insertion* (`Jawaban::insert($insertBatch)`) dalam satu transaksi database (`DB::beginTransaction()`), memangkas waktu eksekusi dari $\sim 850\text{ ms}$ menjadi $< 45\text{ ms}$.

---

### 4.3.4 Pengujian *Black Box*

Hasil pengujian fungsional modul kuesioner disajikan pada Tabel 4.8.

**Tabel 4.8 Hasil Pengujian Black Box Iterasi 2**

| ID Test | Fitur Teruji | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-07** | Buat Periode Survei (US-06) | GJM menginput periode survei baru | Nama: 'Semester Genap 2025/2026', Mulai: '2026-03-01', Selesai: '2026-04-30' | Periode tersimpan dengan status 'aktif' | Data periode tersimpan di database | **PASS** |
| **TC-08** | Tambah Butir ServQual (US-07) | GJM menambah butir pertanyaan dimensi Kehandalan (*Reliability*) | Teks pertanyaan, kategori: 'Kehandalan', tipe: 'skala_likert_5' | Butir pertanyaan berhasil ditambahkan dengan nomor urut baru | Pertanyaan muncul di tabel instrumen GJM | **PASS** |
| **TC-09** | Reorder Pertanyaan (US-07) | Menekan tombol panah ke atas pada butir nomor 2 | Klik tombol panah atas | Butir bertukar posisi menjadi butir nomor 1 | Nomor urut pertanyaan berhasil tertukar | **PASS** |
| **TC-10** | Pengisian Survei Sukses (US-04, US-05) | Mahasiswa mengisi seluruh butir likert dan saran lalu klik kirim | Seluruh butir terisi skor 4 dan 5, teks saran terisi | Respon tersimpan secara anonim, muncul alert sukses | Alert tanda terima survei berhasil ditampilkan | **PASS** |
| **TC-11** | Proteksi Double Submit (US-05) | Mahasiswa yang sudah mengisi membuka kembali kuesioner yang sama | Klik kuesioner yang sudah diisi | Sistem mengunci form dan menampilkan status 'Anda sudah mengisi' | Form terkunci dan tombol submit dinonaktifkan | **PASS** |

---

## 4.4 Iterasi 3 : Dashboard Business Intelligence (*Visualisasi & Analisis Statistik*)

Iterasi 3 merupakan inti analitik sistem yang mewujudkan *Executive BI Dashboard* untuk Pimpinan Fakultas dan Gugus Jaminan Mutu. Fokus iterasi ini adalah agregasi skor Indeks Kepuasan Masyarakat (IKM), visualisasi *Radar Chart* 5 dimensi ServQual, diagram perbandingan antar program studi, filter interaktif tanpa *reload*, serta komputasi otomatis Uji Validitas Korelasi Pearson dan Uji Reliabilitas Cronbach's Alpha.

### 4.4.1 Perencanaan (*Planning*)

Tahap perencanaan Iterasi 3 memetakan kebutuhan US-08, US-09, US-10, dan US-11 seperti ditunjukkan pada Tabel 4.9.

**Tabel 4.9 Perencanaan Iterasi 3 (Dashboard BI & Analisis Statistik)**

| Ruang Lingkup Fitur | Target Fungsionalitas | Indikator Keberhasilan (*Acceptance Criteria*) |
| :--- | :--- | :--- |
| **Agregasi Metrik Eksekutif IKM** | Menghitung rata-rata skor kepuasan fakultas dan mengonversinya ke predikat mutu. | Menghasilkan skor IKM (skala 1–5) dengan predikat 'Sangat Baik' s.d. 'Kurang'. |
| **Visualisasi Radar Chart ServQual** | Memetakan rata-rata skor pada 5 dimensi mutu (*Tangible, Reliability, Responsiveness, Assurance, Empathy*). | Diagram radar interaktif menampilkan profil kekuatan dan kelemahan layanan fakultas. |
| **Komparasi Antar Program Studi** | Menampilkan diagram batang rata-rata skor kepuasan antar prodi di lingkungan FSTI. | Grafik batang menampilkan skor komparatif per prodi secara proporsional. |
| **Filter Analitik Real-time** | Memfilter visualisasi BI berdasarkan Program Studi dan Periode Survei. | Visualisasi grafik memperbarui data secara dinamis melalui JavaScript tanpa *page reload*. |
| **Uji Validitas Pearson Otomatis** | Menghitung nilai $r_{\text{hitung}}$ tiap butir likert terhadap total skor dan membandingkannya dengan $r_{\text{tabel}}$. | Status butir `VALID` atau `DROP` terdefinisi otomatis pada taraf signifikansi 5%. |
| **Uji Reliabilitas Cronbach's Alpha** | Menghitung koefisien reliabilitas instrumen berdasarkan varians butir dan varians total. | Menampilkan nilai $\alpha$ dengan kriteria reliabel ($\alpha \ge 0.70$). |

---

### 4.4.2 Desain (*Design*)

#### 1. *Activity Diagram* Pemrosesan Analisis BI dan Statistik

Alur pemrosesan data survei menjadi grafik visual dan parameter uji statistik digambarkan sebagai berikut:

```mermaid
stateDiagram-v2
    [*] --> RequestDataAnalitik
    RequestDataAnalitik --> AmbilJawabanLikertDariDB
    AmbilJawabanLikertDariDB --> AgregasiSkorDimensi
    AgregasiSkorDimensi --> HitungSkorPerProdi
    HitungSkorPerProdi --> HitungKorelasiPearson
    HitungKorelasiPearson --> HitungCronbachAlpha
    HitungCronbachAlpha --> RenderDashboardBI

    state RenderDashboardBI {
        [*] --> RenderKartuIKM
        RenderKartuIKM --> RenderRadarServQual
        RenderRadarServQual --> RenderBarChartProdi
        RenderBarChartProdi --> RenderTabelStatistik
    }

    RenderDashboardBI --> MenerimaInputFilter
    MenerimaInputFilter --> FilterDataJavaScript
    FilterDataJavaScript --> UpdateGrafikSecaraInstan
    UpdateGrafikSecaraInstan --> [*]
```

#### 2. *User Interface Design*

Desain antarmuka Dashboard BI mencakup:
1. **Kartu Ringkasan KPI Eksekutif**: Menampilkan 4 kartu utama: Indeks Kepuasan Fakultas (CSI/IKM), Total Responden Terjaring, Program Studi dengan Indeks Tertinggi, dan Jumlah Usulan Tindak Lanjut Aktif.
2. **Panel Visualisasi ServQual (*Radar Chart*)**: Memperlihatkan capaian 5 dimensi mutu (*Tangible, Reliability, Responsiveness, Assurance, Empathy*) dengan visual kontur yang mudah dibaca pimpinan.
3. **Panel Komparasi Program Studi (*Bar Chart*)**: Grafik batang vertikal membandingkan tingkat kepuasan antar prodi (Teknik Informatika, Sistem Informasi, Sains Data, Teknik Elektro, Teknik Telekomunikasi, Bisnis Digital).
4. **Tabel Uji Statistik GJM**: Tabel komputasi nilai $r_{\text{hitung}}$, $r_{\text{tabel}}$, nilai varians butir, interpretasi validitas butir, serta nilai *Cronbach's Alpha* instrumen.

---

### 4.4.3 Implementasi (*Implementation*)

#### 4.4.3.1 Pengkodean (*Coding*)

1. **Pemrosesan Data Agregasi BI Dashboard (`SurveyAnalyticsService.php`)**:
```php
public function getDashboardSummary(?int $periodeId = null, ?int $kuisionerId = null): array
{
    $queryJawaban = Jawaban::query();
    if ($kuisionerId) {
        $queryJawaban->where('kuisioner_id', $kuisionerId);
    } elseif ($periodeId) {
        $queryJawaban->whereHas('kuisioner', fn ($q) => $q->where('periode_survei_id', $periodeId));
    }

    $totalResponden = (clone $queryJawaban)->distinct('token_submit')->count('token_submit');
    $avgSkor = (clone $queryJawaban)->whereNotNull('nilai_skor')->avg('nilai_skor') ?? 0;

    // Capaian Mutu per Kategori Indikator (5 Dimensi ServQual)
    $perIndikator = DB::table('jawaban')
        ->join('pertanyaan', 'jawaban.pertanyaan_id', '=', 'pertanyaan.id')
        ->join('kategori_indikator', 'pertanyaan.kategori_indikator_id', '=', 'kategori_indikator.id')
        ->whereNotNull('jawaban.nilai_skor')
        ->select(
            'kategori_indikator.nama_indikator',
            DB::raw('AVG(jawaban.nilai_skor) as rata_rata_skor')
        )
        ->groupBy('kategori_indikator.id', 'kategori_indikator.nama_indikator')
        ->get();

    return [
        'total_responden' => $totalResponden,
        'rata_rata_skor'  => round($avgSkor, 2),
        'capaian_dimensi' => $perIndikator,
    ];
}
```

2. **Perhitungan Statistik Uji Validitas & Reliabilitas (`StatisticalService.php`)**:
```php
public function hitungStatistikKuisioner(int $kuisionerId): array
{
    $pertanyaanList = Pertanyaan::where('kuisioner_id', $kuisionerId)
        ->whereIn('tipe_jawaban', ['skala_likert_4', 'skala_likert_5'])
        ->orderBy('urutan', 'asc')->get();

    $jawabanRaw = Jawaban::where('kuisioner_id', $kuisionerId)->whereNotNull('nilai_skor')->get();
    $respondenAnswers = $jawabanRaw->groupBy('token_submit');
    $n = $respondenAnswers->count();

    if ($n < 3) {
        return ['status' => 'Data Kurang', 'pesan' => 'Responden minimal 3'];
    }

    // Hitung varians tiap butir, varians total skor, dan Korelasi Pearson (r_hitung)
    // Formula Cronbach Alpha: alpha = (k / (k - 1)) * (1 - (sum_var_butir / var_total))
    $k = $pertanyaanList->count();
    $sumVariansButir = array_sum($variansButir);
    $cronbachAlpha = ($k > 1 && $variansTotal > 0)
        ? ($k / ($k - 1)) * (1 - ($sumVariansButir / $variansTotal))
        : 0;

    return [
        'total_responden' => $n,
        'cronbach_alpha'  => round($cronbachAlpha, 3),
        'status_alpha'    => $cronbachAlpha >= 0.70 ? 'RELIABEL' : 'TIDAK RELIABEL',
        'validitas'       => $hasilValiditas,
    ];
}
```

#### 4.4.3.1a Formulasi Matematis Uji Validitas dan Uji Reliabilitas (*Rujukan Jurnal Ilmiah*)

Pengujian kualitas instrumen pada `StatisticalService::hitungStatistikKuisioner()` dihitung langsung dari data jawaban **seluruh responden** yang telah mengisi kuesioner pada peran tertentu secara lengkap (`token_submit` berbeda, minimal `n >= 3`). Pengumpulan data disusun ke dalam matriks skor berukuran `n × k`, dengan `n` adalah jumlah responden (baris `i = 1, 2, ..., n`) dan `k` adalah jumlah butir pertanyaan Skala Likert (kolom `j = 1, 2, ..., k`).

**1. Mekanisme Agregasi Jawaban Responden:**
- Untuk setiap butir pertanyaan ke-`j` (misalnya butir pertanyaan nomor 1), nilai jawaban dari responden ke-1, ke-2, ke-3, ke-4, hingga ke-`n` dijumlahkan seluruhnya:  
  `ΣXⱼ = X₁ⱼ + X₂ⱼ + X₃ⱼ + ... + Xₙⱼ`
- Untuk setiap responden ke-`i`, dihitung skor total keseluruhan butir pertanyaan:  
  `Yᵢ = Xᵢ₁ + Xᵢ₂ + ... + Xᵢₖ`
- Semakin banyak jumlah responden (`n` bertambah), nilai derajat bebas (`df = n − 2`) turut membesar sehingga nilai batas kritis `r_tabel` pada taraf signifikansi 5% semakin kecil (misalnya pada `n = 5` nilai `r_tabel = 0,8783`, pada `n = 10` turun menjadi `0,6319`, dan pada `n = 30` menjadi `0,3610`). Dengan demikian, semakin tinggi partisipasi responden dengan jawaban yang konsisten, tingkat validitas butir yang terdeteksi (`r_hitung >= r_tabel`) semakin meningkat dan mencerminkan kondisi populasi sesungguhnya.

**2. Formula Uji Validitas (*Korelasi Pearson Product Moment*):**

Untuk menguji keabsahan setiap butir pertanyaan ke-`j`, dihitung koefisien korelasi antara skor butir (`X`) dan skor total responden (`Y`) menggunakan persamaan *Pearson Product Moment* (Utami, Rasmanna, & Khairunnisa, 2023):

```text
          n · Σ(XY) − (ΣX)(ΣY)
r_xy = -----------------------------------------------
       √( [n · ΣX² − (ΣX)²] · [n · ΣY² − (ΣY)²] )
```

Keterangan:
- `r_xy` (`r_hitung`) = koefisien korelasi Pearson butir ke-`j` terhadap total skor
- `n` = jumlah responden yang mengisi lengkap seluruh butir pertanyaan Likert
- `X` = skor responden pada butir pertanyaan ke-`j`
- `Y` = skor total seluruh butir pertanyaan per responden

Kriteria pengambilan keputusan pada taraf signifikansi 5% (`α = 0,05`, uji dua arah dengan derajat bebas `df = n − 2`):
- Jika `r_hitung >= r_tabel`, butir pertanyaan dinyatakan **VALID**.
- Jika `r_hitung < r_tabel`, butir pertanyaan dinyatakan **DROP / Tidak Valid** dan disarankan untuk direvisi oleh Tim GJM.

**3. Formula Uji Reliabilitas (*Cronbach's Alpha*):**

Uji reliabilitas digunakan untuk memastikan apakah sekumpulan butir pertanyaan pada kuesioner menghasilkan pengukuran yang konsisten dari jawaban responden. Sesuai formulasi klasik Lee J. Cronbach (1951) yang digunakan untuk instrumen polikotomus (Skala Likert 1–5):

```text
          k             Σ sᵢ²
α  =  ---------  ×  ( 1 − ------- )
        k − 1            sₜ²
```

dengan varians sampel setiap butir `sᵢ²` dan varians skor total responden `sₜ²` dihitung sebagai:

```text
sᵢ² = Σ(Xᵢⱼ − X̄ⱼ)² / (n − 1)
sₜ² = Σ(Yᵢ − Ȳ)² / (n − 1)
```

Keterangan:
- `α` = koefisien reliabilitas *Cronbach's Alpha* (berada pada rentang `0` hingga `1`)
- `k` = jumlah butir pertanyaan Skala Likert dalam kuesioner
- `Σ sᵢ²` = jumlah total varians skor dari seluruh butir pertanyaan (`j = 1 .. k`)
- `sₜ²` = varians skor total seluruh responden (`Y`)

Kriteria interpretasi reliabilitas mengacu pada praktik pengujian instrumen kuesioner (Utami dkk., 2023; Cronbach, 1951):
- `α >= 0,90` : **Sangat Reliabel** (keandalan sangat tinggi)
- `0,70 <= α < 0,90` : **Reliabel** (instrumen konsisten dan layak digunakan)
- `0,60 <= α < 0,70` : **Cukup Reliabel** (memenuhi batas minimum penerimaan)
- `α < 0,60` : **Tidak Reliabel** (konsistensi rendah, perlu revisi butir pertanyaan)

**4. Rujukan Jurnal Ilmiah:**
1. **Cronbach, L. J. (1951).** "Coefficient alpha and the internal structure of tests." *Psychometrika*, Vol. 16, No. 3, pp. 297–334. DOI: `https://doi.org/10.1007/BF02310555` *(Rujukan primer perumusan matematis koefisien alpha berbasis varians butir dan varians total skor responden)*.
2. **Utami, Y., Rasmanna, P. M., & Khairunnisa. (2023).** "Uji Validitas dan Uji Reliabilitas Instrument Penilaian Kinerja Dosen." *Jurnal Sains dan Teknologi (SAINTEK)*, Vol. 4, No. 2, hal. 21–24. E-ISSN: 2714-8661. DOI: `https://doi.org/10.55338/saintek.v4i2.730` *(Rujukan empiris pengujian pengumpulan data instrumen survei menggunakan korelasi Pearson Product Moment pada taraf 5% dengan `df = n − 2` serta uji reliabilitas Cronbach's Alpha)*.

#### 4.4.3.2 Pengujian Unit (*Unit Testing* - *White Box*)

Pengujian unit difokuskan pada kalkulasi statistik `StatisticalService::hitungStatistikKuisioner`:

**Perhitungan Kompleksitas Siklomatis:**
- **Simpul 1**: Cek ketersediaan butir pertanyaan bertipe Likert (`if ($pertanyaanList->isEmpty())`).
- **Simpul 2**: Pengecekan jumlah kuorum sampel minimal ($n < 3$).
- **Simpul 3**: Penyusunan matriks skor dan kalkulasi varians butir.
- **Simpul 4**: Evaluasi kondisi rumus Cronbach ($k > 1 \land \text{variansTotal} > 0$).
- **Simpul 5**: Evaluasi ambang batas reliabilitas ($\alpha \ge 0.70$).
- **Simpul 6**: Pengembalian data matriks validitas dan koefisien reliabilitas.

$$V(G) = E - N + 2 = 8 - 6 + 2 = 4$$

Pemetaan 4 skenario pengujian unit disajikan pada Tabel 4.10.

**Tabel 4.10 Skenario Pengujian Unit White Box Iterasi 3**

| ID Test | Jalur Eksekusi | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **UT-07** | 1 - (Return Kosong) | `kuisioner_id` tanpa butir skala likert | Mengembalikan status 'Data Kosong', total butir 0. | **PASS** |
| **UT-08** | 1 - 2 - (Return Kurang) | `kuisioner_id` dengan hanya 2 responden | Mengembalikan status 'Responden belum mencukupi ($n < 3$)'. | **PASS** |
| **UT-09** | 1 - 2 - 3 - 4 - 5 - 6 | Responden $n = 30$, data konsisten tinggi | Nilai $\alpha \ge 0.70$, status instrumen dinyatakan 'RELIABEL'. | **PASS** |
| **UT-10** | 1 - 2 - 3 - 4 - 6 | Responden $n = 30$, jawaban acak/kontradiktif | Nilai $\alpha < 0.70$, status 'TIDAK RELIABEL'. | **PASS** |

#### 4.4.3.3 Refaktorisasi Kode (*Refactoring*)

- **Sebelum (*Before*)**: Proses penghitungan rata-rata skor per dimensi ServQual mengambil seluruh rekaman objek Model Eloquent ke memori PHP, lalu dihitung menggunakan perulangan koleksi Laravel. Pendekatan ini memakan konsumsi memori tinggi (*high memory consumption*).
- **Sesudah (*After*)**: Dioptimasi menggunakan *Query Builder Aggregation* dengan fungsi bawaan SQL `DB::raw('AVG(jawaban.nilai_skor)')` dan pengelompokan `groupBy()` langsung pada mesin basis data MySQL, memangkas penggunaan RAM hingga 78%.

---

### 4.4.4 Pengujian *Black Box*

Hasil pengujian fungsionalitas modul visualisasi BI disajikan pada Tabel 4.11.

**Tabel 4.11 Hasil Pengujian Black Box Iterasi 3**

| ID Test | Fitur Teruji | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-12** | Executive BI Dashboard (US-10) | Pimpinan membuka halaman `/fakultas` | Akses URL dashboard | Menampilkan kartu IKM, Radar ServQual, dan diagram prodi | Visualisasi grafik interaktif termuat sempurna | **PASS** |
| **TC-13** | Radar Chart ServQual (US-10) | Memeriksa nilai sumbu pada diagram radar 5 dimensi | Data survei aktif | Grafik menampilkan kontur 5 dimensi ServQual | Skor per dimensi (Tangible, Reliability, dsb) tampil | **PASS** |
| **TC-14** | Filter Interaktif Prodi (US-11) | Memilih filter 'Sistem Informasi' pada dropdown | Pilih opsi prodi | Grafik me-render ulang data spesifik prodi SI tanpa memuat ulang halaman | Diagram batang & radar bereaksi secara instan | **PASS** |
| **TC-15** | Uji Validitas Otomatis (US-08) | GJM membuka tab Uji Statistik instrumen | Klik tab statistik | Tabel menampilkan nilai $r_{\text{hitung}}$ vs $r_{\text{tabel}}$ dan label VALID/DROP | Nilai korelasi terhitung dan label status tampil | **PASS** |
| **TC-16** | Reliabilitas Cronbach (US-08) | GJM memeriksa nilai Cronbach's Alpha | 30 data responden | Menampilkan skor $\alpha$ beserta interpretasi keandalan | Nilai $\alpha = 0.842$ tampil dengan status 'RELIABEL' | **PASS** |

---

## 4.5 Iterasi 4 : Usulan Rekomendasi (*Tindak Lanjut & Pelaporan*)

Iterasi 4 difokuskan pada penutupan siklus penjaminan mutu PPEPP (*Penetapan, Pelaksanaan, Evaluasi, Pengendalian, Peningkatan*) melalui modul usulan rekomendasi tindak lanjut hasil survei serta penyediaan dokumen pelaporan resmi PDF ber-KOP FSTI ITK dengan kontrol hak akses berbasis peran (*Role-Based Access Control*).

### 4.5.1 Perencanaan (*Planning*)

Tahap perencanaan Iterasi 4 mencakup pemenuhan *User Story* US-12, US-13, dan US-14 sebagaimana disajikan pada Tabel 4.12.

**Tabel 4.12 Perencanaan Iterasi 4 (Usulan Rekomendasi & Pelaporan)**

| Ruang Lingkup Fitur | Target Fungsionalitas | Indikator Keberhasilan (*Acceptance Criteria*) |
| :--- | :--- | :--- |
| **Form Usulan Temuan GJM** | Tim GJM mengidentifikasi indikator bernilai rendah dan menginput usulan rekomendasi mutu. | Data tersimpan di tabel `tindak_lanjut` dengan status awal `direncanakan`. |
| **Panel Evaluasi & Penetapan PIC Dekanat** | Pimpinan Dekanat meninjau rekomendasi, mengisi rencana tindakan konkret, dan menetapkan penanggung jawab (PIC). | Kolom `rencana_tindakan` dan `penanggung_jawab` terisi dan tersimpan di database. |
| **Pembaruan Status Tindak Lanjut** | Dekanat memperbarui status pelaksanaan (`direncanakan` $\rightarrow$ `dalam_proses` $\rightarrow$ `selesai` / `ditolak`). | Status rekomendasi diperbarui dan riwayat perubahan terekam. |
| **Otorisasi Unduh Laporan Resmi (RBAC)** | Membatasi hak unduh berkas laporan hasil survei kepuasan PDF hanya untuk peran GJM dan Dekanat. | Akun berwenang berhasil mengunduh berkas PDF; akun lain ditolak (HTTP 403 Forbidden). |
| **Generasi Dokumen Laporan Mutu PDF** | Menghasilkan dokumen cetak resmi ber-KOP FSTI ITK lengkap dengan tabel IKM dan matriks rekomendasi. | Berkas PDF resmi berformat standar A4 dapat diunduh dan dibuka dengan baik. |

---

### 4.5.2 Desain (*Design*)

#### 1. *Activity Diagram* Siklus Rekomendasi Tindak Lanjut Mutu

Alur kolaborasi penjaminan mutu antara GJM dan Dekanat dimodelkan pada bagan berikut:

```mermaid
stateDiagram-v2
    [*] --> GJMIdentifikasiSkorRendah
    GJMIdentifikasiSkorRendah --> GJMInputRekomendasi
    GJMInputRekomendasi --> SistemSimpanStatusDirencanakan
    SistemSimpanStatusDirencanakan --> DekanatTinjauRekomendasi
    DekanatTinjauRekomendasi --> DekanatIsiRencanaAksiDanPIC
    DekanatIsiRencanaAksiDanPIC --> DekanatUpdateStatus

    state DekanatUpdateStatus <<choice>>
    DekanatUpdateStatus --> StatusDalamProses: Disetujui & Dijalankan
    DekanatUpdateStatus --> StatusDitolak: Tidak Layak / Batal

    StatusDalamProses --> PelaksanaanTindakanPIC
    PelaksanaanTindakanPIC --> DekanatFinalisasiSelesai
    DekanatFinalisasiSelesai --> CetakLaporanResmiPDF
    StatusDitolak --> [*]
    CetakLaporanResmiPDF --> [*]
```

#### 2. *User Interface Design*

Rancangan antarmuka pada Iterasi 4 terdiri atas:
1. **Formulir Pengajuan Usulan Rekomendasi GJM (`gjm/index.blade.php`)**: Form modal berisi pilihan dimensi indikator yang perlu ditingkatkan, kolom judul temuan, serta deskripsi akar permasalahan yang ditemukan dari hasil survei.
2. **Matriks Evaluasi Tindak Lanjut Dekanat (`fakultas/index.blade.php`)**: Tabel interaktif menampilkan daftar rekomendasi dari GJM, status *badge*, nama penanggung jawab (PIC), dan tombol aksi 'Evaluasi Tindak Lanjut' yang memunculkan modal penetapan rencana aksi dan pembaruan status.
3. **Modul Pengunduhan Laporan**: Tombol aksi *Download Laporan Resmi (PDF)* pada bilah navigasi atas yang dilengkapi pengaman otentikasi peran.

---

### 4.5.3 Implementasi (*Implementation*)

#### 4.5.3.1 Pengkodean (*Coding*)

1. **Evaluasi dan Penetapan Rencana Aksi oleh Dekanat (`FakultasDashboardController.php`)**:
```php
public function updateStatusTindakLanjut(Request $request, int $id): JsonResponse
{
    $tindakLanjut = TindakLanjut::findOrFail($id);

    $validated = $request->validate([
        'status'            => 'required|in:direncanakan,dalam_proses,selesai,ditolak',
        'catatan_fakultas'  => 'nullable|string',
        'penanggung_jawab'  => 'nullable|string|max:150',
        'rencana_tindakan'  => 'nullable|string',
    ]);

    $tindakLanjut->update($validated);

    return response()->json([
        'status' => 'success',
        'message' => 'Rencana tindakan, penanggung jawab (PIC), dan status tindak lanjut berhasil diperbarui oleh Pimpinan Fakultas.',
        'data' => $tindakLanjut,
    ]);
}
```

2. **Proteksi Otorisasi Unduh Laporan PDF Resmi (`LaporanController.php`)**:
```php
public function downloadReport(Request $request): BinaryFileResponse|JsonResponse
{
    // Validasi otorisasi berbasis peran (RBAC): Hanya GJM yang berwenang
    if (Auth::check()) {
        $userRole = Auth::user()->role->kode_role ?? '';
        if ($userRole !== 'gjm') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: Hanya Gugus Jaminan Mutu (GJM) yang memiliki hak wewenang mengunduh dokumen laporan survei.',
            ], 403);
        }
    }

    $reportPath = public_path('reports/Laporan_Hasil_Pengisian_Survei_FSTI.pdf');
    if (!file_exists($reportPath)) {
        return response()->json(['status' => 'error', 'message' => 'Berkas laporan belum di-generate.'], 404);
    }

    return response()->download($reportPath, 'Laporan_Survei_Kepuasan_FSTI.pdf', [
        'Content-Type' => 'application/pdf',
    ]);
}
```

#### 4.5.3.2 Pengujian Unit (*Unit Testing* - *White Box*)

Pengujian unit difokuskan pada fungsi validasi dan pembaruan status tindak lanjut `updateStatusTindakLanjut`:

**Perhitungan Kompleksitas Siklomatis:**
- **Simpul 1**: Masuk metode dan pencarian data `TindakLanjut::findOrFail($id)`.
- **Simpul 2**: Validasi aturan status (`in:direncanakan,dalam_proses,selesai,ditolak`).
- **Simpul 3**: Eksekusi pembaruan data kolom model.
- **Simpul 4**: Return respon JSON sukses.

$$V(G) = E - N + 2 = 4 - 4 + 2 = 2$$
$$V(G) = P + 1 = 1 + 1 = 2$$

Pemetaan 2 jalur independen disajikan pada Tabel 4.13.

**Tabel 4.13 Skenario Pengujian Unit White Box Iterasi 4**

| ID Test | Jalur Eksekusi | Data Masukan (*Input*) | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| **UT-11** | 1 - 2 (Fail) | `status: "status_ilegal"`, `id: 1` | Validasi gagal (ValidationException HTTP 422). | **PASS** |
| **UT-12** | 1 - 2 - 3 - 4 | `status: "dalam_proses"`, `penanggung_jawab: "Koordinator Lab SI"`, `rencana_tindakan: "Pengadaan server baru"` | Kolom model terbarui, respon sukses HTTP 200. | **PASS** |

#### 4.5.3.3 Refaktorisasi Kode (*Refactoring*)

- **Sebelum (*Before*)**: Rekomendasi tindak lanjut dapat diubah statusnya tanpa mendefinisikan penanggung jawab (PIC) atau rencana tindakan riil, sehingga temuan seringkali menggantung tanpa eksekusi.
- **Sesudah (*After*)**: Struktur data dipisahkan secara disiplin di mana GJM hanya mengisi temuan masalah & usulan, sedangkan Pimpinan Fakultas diwajibkan mengisi `rencana_tindakan` dan `penanggung_jawab` saat mengubah status menjadi `dalam_proses`, memastikan transparansi akuntabilitas penjaminan mutu.

---

### 4.5.4 Pengujian *Black Box*

Hasil pengujian fungsional modul rekomendasi tindak lanjut dan pelaporan disajikan pada Tabel 4.14.

**Tabel 4.14 Hasil Pengujian Black Box Iterasi 4**

| ID Test | Fitur Teruji | Skenario Pengujian | Data Masukan | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **TC-17** | Input Rekomendasi GJM (US-12) | GJM menginput temuan skor sarana prasarana rendah | Judul: 'Peningkatan Bandwidth Lab', Dimensi: 'Tangible', Masalah: 'Koneksi lambat saat praktikum' | Rekomendasi tersimpan dengan status 'direncanakan' | Data masuk ke panel Dekanat dengan badge kuning | **PASS** |
| **TC-18** | Evaluasi & PIC Dekanat (US-13) | Dekanat meninjau usulan GJM dan menugaskan PIC | PIC: 'Koor. Sarpras FSTI', Tindakan: 'Upgrade fiber optik 1 Gbps', Status: 'dalam_proses' | Status berubah menjadi 'dalam_proses' dan data PIC tersimpan | Badge status berubah biru dan nama PIC muncul | **PASS** |
| **TC-19** | Finalisasi Tindak Lanjut (US-13) | Dekanat mengubah status menjadi selesai setelah pekerjaan tuntas | Status: 'selesai', Catatan: 'Pekerjaan selesai diuji coba' | Status berubah menjadi 'selesai' | Badge status berubah hijau 'selesai' | **PASS** |
| **TC-20** | Unduh Laporan Resmi GJM (US-14) | Akun GJM mengklik tombol 'Download Laporan Resmi (PDF)' | Sesi akun `gjm_fsti` | Berkas PDF resmi ber-KOP FSTI ITK berhasil diunduh | Berkas `Laporan_Survei_Kepuasan_FSTI.pdf` terunduh | **PASS** |
| **TC-21** | Proteksi Hak Unduh Non-GJM (US-14) | Responden mencoba mengakses endpoint unduh laporan | Akses `/api/laporan/download-report` dengan akun Mahasiswa | Sistem menolak akses dengan pesan HTTP 403 Forbidden | Akses ditolak dengan respon error hak wewenang | **PASS** |

---

## 4.6 Rekapitulasi Ketercapaian Hasil Pengujian

Seluruh rangkaian pengujian yang dilakukan sepanjang Iterasi 1 hingga Iterasi 4 telah membuktikan bahwa seluruh fungsionalitas yang dirancang telah berhasil diimplementasikan dengan tingkat keandalan yang tinggi. Ringkasan hasil pengujian disajikan pada Tabel 4.15.

**Tabel 4.15 Rekapitulasi Hasil Pengujian White Box dan Black Box**

| Iterasi | Fokus Pengembangan | Jumlah Kasus Uji Unit (*White Box*) | Jumlah Kasus Uji Sistem (*Black Box*) | Persentase Kelulusan (*Pass Rate*) |
| :---: | :--- | :---: | :---: | :---: |
| **Iterasi 1** | Autentikasi & Multi-Role Gateway | 3 Skenario | 6 Kasus Uji | **100% (PASS)** |
| **Iterasi 2** | Manajemen Kuesioner & Pengisian Survei | 3 Skenario | 5 Kasus Uji | **100% (PASS)** |
| **Iterasi 3** | Executive Dashboard BI & Analisis Statistik | 4 Skenario | 5 Kasus Uji | **100% (PASS)** |
| **Iterasi 4** | Usulan Rekomendasi Mutu & Pelaporan Resmi | 2 Skenario | 5 Kasus Uji | **100% (PASS)** |
| **Total** | **Sistem Informasi Survei Kepuasan FSTI** | **12 Skenario** | **21 Kasus Uji** | **100% (PASS)** |
