<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Survei Kepuasan — FSTI Institut Teknologi Kalimantan</title>
    <!-- Google Fonts: Plus Jakarta Sans (TailwindAdmin default) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
</head>
<body class="portal-page">

    <!-- Top Bar -->
    <div class="top-notification">
        <span>Gedung Laboratorium Terpadu & Kuliah FSTI — <strong>Institut Teknologi Kalimantan</strong></span>
        <span>Semester Ganjil TA 2024/2025</span>
    </div>

    <!-- Navigation -->
    <nav class="landing-nav">
        <a href="/" class="brand-container">
            <div class="brand-badge">ITK</div>
            <div class="brand-text">
                <h1 style="font-size: 1.15rem; font-weight: 800; color: #2a3547;">Survei Kepuasan FSTI</h1>
                <p style="font-size: 0.78rem; color: #94a3b8;">Fakultas Sains dan Teknologi Informasi</p>
            </div>
        </a>
        <div class="nav-actions">
            <a href="#alur" class="nav-link">Alur Pengisian</a>
            <a href="#peran" class="nav-link">Peran & Akses</a>
            <a href="/login" class="btn-login">
                <span>🔐</span> Masuk ke Portal
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-inner">
            <div class="badge-status">
                <span class="badge-pulse"></span>
                Periode Survei Semester Ganjil 2024/2025 Sedang Dibuka
            </div>
            <h2>Suara Anda, Pijakan Evaluasi & <span>Peningkatan Mutu FSTI</span></h2>
            <p>
                Platform resmi evaluasi mutu layanan akademik, dosen, dan sarana prasarana FSTI ITK. 
                Partisipasi Anda sangat berharga untuk perbaikan berkelanjutan, dan dijamin 
                <strong>100% anonim</strong> oleh sistem.
            </p>
            <div class="hero-cta">
                <a href="/login" class="btn-cta-primary">
                    ✍️ Mulai Isi Survei Sekarang
                </a>
                <a href="#alur" class="btn-cta-secondary">
                    ℹ️ Pelajari Sistem & Jaminan Privasi
                </a>
            </div>
        </div>
    </section>

    <!-- Alur Pengisian -->
    <section class="section-flow" id="alur">
        <div class="section-header">
            <h3>Cara Mengisi Kuesioner</h3>
            <p>Tiga langkah mudah untuk menyampaikan aspirasi dan evaluasi Anda secara terverifikasi dan aman.</p>
        </div>

        <div class="flow-grid">
            <div class="flow-card">
                <div class="step-number">1</div>
                <h4>Login dengan NIM / NIP</h4>
                <p>
                    Mahasiswa dan Dosen masuk menggunakan NIM atau NIP. Untuk kemudahan, password default sama dengan NIM/NIP Anda.
                </p>
            </div>

            <div class="flow-card">
                <div class="step-number">2</div>
                <h4>Prodi Otomatis Terdeteksi</h4>
                <p>
                    Anda <strong>tidak perlu memilih program studi</strong> secara manual lagi. Sistem otomatis menyematkannya ke profil survei Anda.
                </p>
            </div>

            <div class="flow-card">
                <div class="step-number">3</div>
                <h4>Jawaban Dipisah & Anonim</h4>
                <p>
                    Sistem memutus relasi akun Anda dari jawaban. GJM dan Dekanat hanya membaca skor agregat tanpa tahu siapa pengisinya.
                </p>
            </div>
        </div>
    </section>

    <!-- Komitmen Anonimitas Box -->
    <div style="padding: 0 2rem;">
        <div class="privacy-box">
            <div class="privacy-content">
                <h4>🔒 Mengapa Harus Login Jika Tetap Anonim?</h4>
                <p>
                    Login memastikan bahwa hanya sivitas akademika resmi FSTI yang mengisi dan mencegah pengisian ganda (1 orang = 1 suara). 
                    Saat data dikirim, sistem menggunakan mekanisme <em>Decoupled Submission</em> yang menghapus identitas NIM Anda dari lembar jawaban.
                </p>
            </div>
            <div>
                <a href="/login" class="btn-cta-primary" style="background: #38bdf8; color: #0f172a; white-space: nowrap;">
                    Masuk Sekarang ➔
                </a>
            </div>
        </div>
    </div>

    <!-- 3 Aktor Sistem -->
    <section class="actors-section" id="peran">
        <div class="actors-inner">
            <div class="section-header">
                <h3>3 Peran Pengguna dalam Sistem</h3>
                <p>Sistem ini dirancang dengan pembatasan hak akses yang tegas sesuai analisis kebutuhan mutu FSTI ITK.</p>
            </div>

            <div class="actors-grid">
                <!-- Aktor 1: Mahasiswa & Dosen -->
                <div class="actor-card">
                    <span class="actor-badge mhs">Peran 1: Responden</span>
                    <h4>Mahasiswa & Dosen</h4>
                    <p style="font-size: 0.88rem; color: #94a3b8; margin-bottom: 1rem;">
                        Pihak pengisi evaluasi layanan perkuliahan dan fasilitas kampus.
                    </p>
                    <ul>
                        <li>Login mudah via NIM/NIP.</li>
                        <li>Prodi otomatis terikat, hemat waktu pengisian.</li>
                        <li>Jaminan privasi dan kerahasiaan jawaban 100%.</li>
                        <li>Mitra eksternal dapat mengisi via link publik khusus.</li>
                    </ul>
                </div>

                <!-- Aktor 2: Admin FSTI / Fakultas -->
                <div class="actor-card">
                    <span class="actor-badge fsti">Peran 2: Manajemen</span>
                    <h4>Pimpinan Fakultas (Dekanat)</h4>
                    <p style="font-size: 0.88rem; color: #94a3b8; margin-bottom: 1rem;">
                        Penerima hasil evaluasi untuk ditindaklanjuti dalam kebijakan fakultas.
                    </p>
                    <ul>
                        <li>View-only BI Dashboard capaian kepuasan FSTI.</li>
                        <li>Melihat skor per prodi dan radar 5 dimensi ServQual.</li>
                        <li>Tidak dapat melihat nama/identitas mahasiswa pengisi.</li>
                        <li>Memantau dan mengeksekusi rekomendasi tindak lanjut.</li>
                    </ul>
                </div>

                <!-- Aktor 3: GJM -->
                <div class="actor-card">
                    <span class="actor-badge gjm">Peran 3: Pengendali Mutu</span>
                    <h4>Gugus Jaminan Mutu (GJM)</h4>
                    <p style="font-size: 0.88rem; color: #94a3b8; margin-bottom: 1rem;">
                        Pengelola teknis kuesioner, pengolah statistik, dan penyusun rekomendasi.
                    </p>
                    <ul>
                        <li>Kelola butir kuesioner dan periode survei aktif.</li>
                        <li>Pemetaan Kategori Standar Mutu Pendidikan & Layanan FSTI.</li>
                        <li>Merumuskan rekomendasi perbaikan untuk Dekanat.</li>
                        <li>Menerbitkan Laporan Resmi hasil evaluasi mutu berkala.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
        <div class="footer-inner">
            <div>
                <h5 style="color: white; font-size: 1rem; font-weight: 700; margin-bottom: 0.3rem;">Fakultas Sains dan Teknologi Informasi</h5>
                <p>Institut Teknologi Kalimantan (ITK) — Jl. Soekarno-Hatta Km. 15, Karang Joang, Balikpapan</p>
            </div>
            <div>
                <a href="/login" style="color: #38bdf8; text-decoration: none; font-weight: 600;">Masuk ke Portal Survei ➔</a>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2024 FSTI ITK — Sistem Informasi Survei Kepuasan Sivitas Akademika
        </div>
    </footer>

</body>
</html>
