# Dokumen Spesifikasi User Story
## Sistem Informasi Survei Kepuasan FSTI - Institut Teknologi Kalimantan (ITK)

Dokumen ini memetakan seluruh kebutuhan fungsional sistem berdasarkan metodologi *Agile/Scrum*, menghubungkan 3 peran utama pengguna: **Responden (Mahasiswa, Dosen, Tendik, Mitra)**, **Gugus Jaminan Mutu (GJM)**, dan **Pimpinan Fakultas (Dekanat)**.

---

### Format Standar User Story:
> **Sebagai** *[Peran / Aktor]*  
> **Saya ingin** *[Kebutuhan / Fitur]*  
> **Sehingga** *[Manfaat Bisnis / Solusi]*

---

### Tabel Matriks User Story

| ID | Modul / Epic | Sebagai (*Role*) | Saya Ingin (*Feature*) | Sehingga (*Benefit*) | Kriteria Keberterimaan (*Acceptance Criteria*) | Prioritas |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| **US-01** | Autentikasi | Pengguna (Mhs, Dosen, GJM, Dekanat) | Memilih jenis peran pada portal login dan memasukkan kredensial (NIM/NIP/Email) | Langsung diarahkan ke modul yang sesuai tanpa salah kamar hak akses | • Terdapat 3 opsi login: Responden, GJM, Dekanat<br>• Validasi kredensial sesuai database<br>• Mitra/tamu dapat mengisi survei tanpa login SSO | **Must Have** |
| **US-02** | Autentikasi | Responden Login | Sistem otomatis mendeteksi nama, identitas, dan prodi saya di header | Tidak perlu mengisi ulang biodata dasar setiap kali survei | • Header menampilkan nama, inisial avatar, & tag prodi<br>• API `/api/auth/me` terhubung mulus<br>• Tersedia tombol *Keluar* yang membersihkan sesi | **Must Have** |
| **US-03** | Pengisian Survei | Responden | Melihat daftar kuesioner yang aktif sesuai semester dan kategori saya | Hanya mengisi survei yang relevan dengan peran saya | • Kuesioner nonaktif/lewat tanggal tidak tampil<br>• Filter kategori peran responden berfungsi otomatis | **Must Have** |
| **US-04** | Pengisian Survei | Responden | Menjawab pertanyaan dengan skala Likert 1–5 dan mengisi saran perbaikan | Penilaian kepuasan terukur dan aspirasi tersampaikan | • Tiap butir memiliki opsi 1 (Sangat Tidak Puas) s/d 5 (Sangat Puas)<br>• Terdapat kolom saran bebas/kualitatif | **Must Have** |
| **US-05** | Pengisian Survei | Responden | Sistem memeriksa kelengkapan jawaban sebelum respons dikirim | Tidak ada data kuesioner yang kosong (*incomplete*) | • Muncul penanda visual jika ada butir terlewat<br>• Proteksi tombol submit dari klik ganda (*anti double-submit*)<br>• Menampilkan konfirmasi tanda terima survei | **Must Have** |
| **US-06** | Manajemen Mutu | Tim GJM | Membuka, mengubah, dan menutup periode jadwal survei | Waktu pengisian terkontrol rapi sesuai kalender akademik | • Form tanggal mulai dan batas akhir penutupan<br>• Survei otomatis terkunci jika tanggal telah berakhir | **Must Have** |
| **US-07** | Manajemen Mutu | Tim GJM | Melakukan CRUD dan mengubah urutan (*reorder*) butir pertanyaan | Instrumen survei selalu *up-to-date* sesuai standar akreditasi | • Input butir pertanyaan per 5 dimensi ServQual<br>• Fitur nomor urut/reorder posisi pertanyaan<br>• Pertanyaan yang sudah dijawab terlindungi dari penghapusan sembarangan | **Must Have** |
| **US-08** | Analisis Statistik | Tim GJM | Menjalankan Uji Validitas Pearson dan Uji Reliabilitas Cronbach's Alpha otomatis | Kualitas instrumen teruji secara ilmiah tanpa perlu ekspor ke SPSS manual | • Nilai $r_{\text{hitung}}$ vs $r_{\text{tabel}}$ terhitung otomatis<br>• Label butir `VALID` atau `DROP` muncul otomatis<br>• Menampilkan nilai Cronbach's Alpha (reliabel $\ge 0.70$) | **Must Have** |
| **US-09** | Analisis Statistik | Tim GJM | Memantau target minimal jumlah responden berdasarkan rumus Lemeshow | Memastikan jumlah sampel responden memenuhi kuorum statistik | • Menampilkan progress bar responden terisi vs target<br>• Indikator status kuorum per program studi | **Should Have** |
| **US-10** | Executive BI | Pimpinan Dekanat | Memantau nilai rata-rata IKM dan Radar Chart 5 dimensi mutu ServQual | Memetakan keunggulan dan kelemahan layanan fakultas secara cepat | • Kartu metrik skor IKM dengan predikat mutu<br>• Visualisasi Radar Chart interaktif (Tangible, Reliability, Responsiveness, Assurance, Empathy) | **Must Have** |
| **US-11** | Executive BI | Pimpinan Dekanat | Memfilter grafik analitik berdasarkan Program Studi, Kategori Responden, dan Tahun | Evaluasi mutu dapat ditinjau per program studi secara spesifik | • Dropdown filter bereaksi instan (tanpa reload halaman)<br>• Metrik dan diagram menyesuaikan pilihan filter | **Should Have** |
| **US-12** | Tindak Lanjut | Tim GJM | Menginput butir usulan rekomendasi perbaikan untuk indikator yang nilainya rendah | Hasil survei menghasilkan solusi riil bagi manajemen fakultas | • Form rekomendasi terkait indikator/dimensi tertentu<br>• Rekomendasi otomatis masuk ke panel Dekanat dengan status `Menunggu Evaluasi` | **Must Have** |
| **US-13** | Tindak Lanjut | Pimpinan Dekanat | Mengevaluasi dan memperbarui status pelaksanaan tindak lanjut | Siklus penjaminan mutu PPEPP berjalan tuntas dan terdokumentasi | • Dropdown update status: *Disetujui*, *Sedang Berjalan*, *Selesai*<br>• Riwayat tanggal perubahan dan catatan pimpinan tersimpan | **Must Have** |
| **US-14** | Pelaporan | Dekanat / Tim Akreditasi | Mengunduh dokumen ringkasan eksekutif dalam format cetak resmi (PDF/Excel) | Laporan siap dijadikan bukti sahih (*evidence*) akreditasi fakultas | • Cetak PDF resmi dengan kop FSTI ITK<br>• Memuat tabel skor IKM, grafik dimensi, dan status tindak lanjut | **Should Have** |

---

### Keterangan Skala Prioritas (MoSCoW):
1. **Must Have (Kritis):** Fitur esensial yang wajib ada agar sistem dapat berfungsi dan memberikan nilai dasar.
2. **Should Have (Penting):** Fitur yang bernilai tinggi dan sangat dibutuhkan, namun sistem masih dapat berjalan sementara tanpa fitur ini.
3. **Could Have (Opsional/Tambahan):** Fitur penunjang yang dapat dikembangkan pada fase rilis berikutnya.
