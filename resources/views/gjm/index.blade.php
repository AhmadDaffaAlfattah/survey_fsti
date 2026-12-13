<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GJM Panel — Gugus Jaminan Mutu FSTI ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <!-- Google Fonts: Plus Jakarta Sans (TailwindAdmin default) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
    <!-- Chart.js for BI Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- ================= 1. SIDEBAR (TAILWINDADMIN DESIGN) ================= -->
    <aside class="sidebar">
        <a href="/gjm" class="sidebar-brand">
            <div class="brand-logo-icon" style="overflow: hidden; padding: 0; background: #1d4ed8;">
                <img src="{{ asset('images/logo-fsti.jpg') }}" alt="Logo FSTI ITK" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            </div>
            <div class="brand-text">
                <h1>FSTI Survei</h1>
                <p>Gugus Jaminan Mutu</p>
            </div>
        </a>

        <!-- User Badge -->
        <div class="sidebar-user-card">
            <div class="user-avatar-circle">GJ</div>
            <div class="user-details">
                <h4>Tim Penjaminan Mutu</h4>
                <span class="role-pill">Pengendali Mutu</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="sidebar-menu">
            <div class="menu-heading">Menu Utama</div>
            <li>
                <button class="nav-link-btn" id="btnMenuLaporan" onclick="switchSection('laporan')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <span>Hasil Survey</span>
                </button>
            </li>
            <li>
                <button class="nav-link-btn active" id="btnMenuPertanyaan" onclick="switchSection('pertanyaan')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <span>Kelola Pertanyaan</span>
                </button>
            </li>
            <li>
                <button class="nav-link-btn" id="btnMenuRekomendasi" onclick="switchSection('rekomendasi')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9 14l2 2 4-4"></path></svg>
                    <span>Usulan Rekomendasi</span>
                </button>
            </li>
            <li>
                <button class="nav-link-btn" id="btnMenuPeriode" onclick="switchSection('periode')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>Periode Survei</span>
                </button>
            </li>
            <li>
                <button class="nav-link-btn" id="btnMenuStatistik" onclick="switchSection('statistik')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    <span>Uji Statistik</span>
                </button>
            </li>
        </ul>

        <!-- Sidebar Footer Logout -->
        <div class="sidebar-footer">
            <button type="button" class="btn-sidebar-logout" onclick="openLogoutModal()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>Keluar Sistem</span>
            </button>
        </div>
    </aside>

    <!-- ================= 2. MAIN CONTAINER ================= -->
    <div class="main-container">
        
        <!-- Header Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <span style="font-size: 0.85rem; font-weight: 700; color: var(--dark);">Panel Gugus Jaminan Mutu (GJM) FSTI</span>
            </div>
            <div class="topbar-right">
                <div class="badge-portal-status">
                    <span class="badge-dot"></span>
                    <span>Periode Survei Aktif</span>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="content-wrapper">

            <!-- ================= SECTION: LAPORAN HASIL PENGISIAN SURVEI (DASHBOARD) ================= -->
            <div id="sectionLaporan" style="display: none;">
                <!-- Page Header -->
                <div class="page-header" style="flex-wrap: wrap; gap: 1rem;">
                    <div class="page-header-title">
                        <h2>Laporan Hasil Pengisian Survei Mutu FSTI</h2>
                        <p>Executive Dashboard monitoring capaian indeks kepuasan, analisis dimensi ServQual, dan rekapitulasi data responden.</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <select id="filterRoleGjm" class="select-filter" onchange="loadDashboardGjm()" style="min-width: 190px;">
                            <option value="">Semua Responden (4 Peran)</option>
                        </select>
                        <select id="filterProdiGjm" class="select-filter" onchange="loadDashboardGjm()" style="min-width: 220px;">
                            <option value="">Semua Program Studi (8 Prodi FSTI)</option>
                        </select>
                        <a href="/api/laporan/download-report" target="_blank" class="btn-primary-action" style="background: #0284c7; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            <span>Unduh Laporan (PDF)</span>
                        </a>
                    </div>
                </div>

                <!-- KPI Metric Cards -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Indeks Kepuasan (CSI)</p>
                            <h3 class="kpi-value" id="gjmKpiSkor">0 <span style="font-size: 0.95rem; color: #94a3b8; font-weight: 500;">/ 5.0</span></h3>
                            <span class="kpi-sub" style="color: var(--primary); font-weight: 700;" id="gjmKpiKategori">-</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Total Responden</p>
                            <h3 class="kpi-value" id="gjmKpiResponden">0</h3>
                            <span class="kpi-sub">Mahasiswa, Dosen & Tendik</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-mint">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Prodi Tertinggi</p>
                            <h3 class="kpi-value" style="font-size: 1.25rem;" id="gjmKpiTopProdi">-</h3>
                            <span class="kpi-sub">Capaian skor terunggul</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-cyan">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Usulan Tindak Lanjut</p>
                            <h3 class="kpi-value" id="gjmKpiTindakLanjut">0</h3>
                            <span class="kpi-sub">Rekomendasi diajukan</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-yellow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9 14l2 2 4-4"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Charts Grid -->
                <div class="charts-grid">
                    <div class="chart-card">
                        <div class="card-header-title">
                            <span>Capaian Dimensi Mutu (ServQual)</span>
                            <span class="pill-badge pill-primary">Skala 1 - 5</span>
                        </div>
                        <div class="chart-canvas-box">
                            <canvas id="gjmChartRadar"></canvas>
                        </div>
                        <div id="gjmNarasiRadar" style="margin-top: 1rem; padding: 12px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; border-left: 3px solid var(--primary); font-size: 0.82rem; color: var(--bodytext); line-height: 1.55;">
                            <strong style="color: var(--dark); display: block; margin-bottom: 4px;">📝 Analisis Dimensi Mutu:</strong>
                            <span>Memuat analisis capaian dimensi ServQual...</span>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="card-header-title">
                            <span>Perbandingan Skor 8 Program Studi FSTI</span>
                            <span class="pill-badge pill-secondary" id="gjmBarPillBadge">8 Prodi FSTI</span>
                        </div>
                        <div class="chart-canvas-box">
                            <canvas id="gjmChartBar"></canvas>
                        </div>
                        <div id="gjmNarasiBar" style="margin-top: 1rem; padding: 12px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; border-left: 3px solid var(--secondary); font-size: 0.82rem; color: var(--bodytext); line-height: 1.55;">
                            <strong style="color: var(--dark); display: block; margin-bottom: 4px;">📊 Analisis 8 Program Studi:</strong>
                            <span>Memuat analisis perbandingan 8 program studi FSTI...</span>
                        </div>
                    </div>
                </div>

                <!-- Aspirasi & Saran Terbuka Sivitas -->
                <div class="card-container">
                    <div class="card-header-title">
                        <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Aspirasi & Saran Terbuka Sivitas (Blind / Anonim)</h3>
                    </div>
                    <div id="gjmBoxSaran">
                        <p style="color: #94a3b8; font-size: 0.85rem;">Memuat masukan responden...</p>
                    </div>
                </div>
            </div>

            <!-- ================= SECTION 1: KELOLA PERTANYAAN (CRUD) ================= -->
            <div id="sectionPertanyaan">
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-header-title">
                        <h2>Kelola Butir Pertanyaan</h2>
                        <p>Atur struktur instrumen butir pertanyaan per peran responden (Mahasiswa, Dosen, Tendik, &amp; Mitra FSTI).</p>
                    </div>
                    <button type="button" class="btn-primary-action" onclick="openAddModal()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        <span>Tambah Pertanyaan</span>
                    </button>
                </div>

                <!-- KPI Metric Cards (TailwindAdmin Style) -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Total Pertanyaan</p>
                            <h3 class="kpi-value" id="statTotalQ">0</h3>
                            <span class="kpi-sub">Seluruh instrumen aktif</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Skala Likert</p>
                            <h3 class="kpi-value" id="statLikertQ">0</h3>
                            <span class="kpi-sub">Skala kepuasan 1-5</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-cyan">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Esai / Masukan</p>
                            <h3 class="kpi-value" id="statEsaiQ">0</h3>
                            <span class="kpi-sub">Kritik & aspirasi terbuka</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-yellow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Status Instrumen</p>
                            <h3 class="kpi-value" style="color: var(--success); font-size: 1.3rem;">Dipublikasi</h3>
                            <span class="kpi-sub">Dapat diisi responden</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-mint">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                    </div>
                </div>

                <!-- Card Content List -->
                <div class="card-container">
                    
                    <!-- Search & Filter Toolbar -->
                    <div class="toolbar-flex">
                        <div class="search-box-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            <input type="text" id="inputSearch" placeholder="Cari isi pertanyaan..." oninput="handleSearchPertanyaan()">
                        </div>
                        <div class="filter-controls">
                            <select id="filterKuisionerRole" class="select-filter" onchange="handleFilterChange()" style="min-width: 220px;">
                                <option value="all">Semua Role Responden</option>
                            </select>
                            <select id="filterKategori" class="select-filter" onchange="handleFilterChange()">
                                <option value="all">Semua Dimensi Mutu</option>
                            </select>
                            <select id="filterTipe" class="select-filter" onchange="handleFilterChange()">
                                <option value="all">Semua Tipe Jawaban</option>
                                <option value="skala">Skala Likert (1-5)</option>
                                <option value="teks_esai">Esai / Kualitatif</option>
                            </select>
                        </div>
                    </div>

                    <!-- Question Cards List -->
                    <div id="questionsList">
                        <div class="empty-state">Memuat data instrumen butir pertanyaan...</div>
                    </div>
                </div>
            </div>

            <!-- ================= SECTION 2: USULAN REKOMENDASI & PENINGKATAN MUTU (PPEPP / PDCA) ================= -->
            <div id="sectionRekomendasi" style="display: none;">
                
                <div class="page-header">
                    <div class="page-header-title">
                        <h2>Tindak Lanjut & Siklus Mutu Berkelanjutan (PPEPP / PDCA)</h2>
                        <p>Kelola rekomendasi perbaikan untuk temuan bermasalah sekaligus rencana peningkatan mutu berkelanjutan bagi layanan yang sudah baik.</p>
                    </div>
                </div>

                <div class="card-container" style="max-width: 920px;">
                    <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark); margin-bottom: 0.5rem;">
                        Buat Usulan Tindak Lanjut / Peningkatan Mutu (PPEPP)
                    </h3>
                    <p style="font-size: 0.82rem; color: var(--bodytext); margin-bottom: 1.25rem;">
                        Ajukan <strong>Tindakan Perbaikan</strong> (untuk skor rendah/kendala) atau <strong>Peningkatan Mutu Berkelanjutan (Continuous Improvement)</strong> untuk layanan yang sudah baik. Penentuan PIC & Rencana Tindakan resmi dapat ditetapkan oleh <strong>Admin FSTI / Dekanat</strong>.
                    </p>
                    
                    <form id="formAddRec" onsubmit="handleSaveRekomendasi(event)">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label class="form-label">Jenis Tindak Lanjut (PPEPP / PDCA): <span style="color: red;">*</span></label>
                                <select id="recJenis" class="form-select" onchange="handleRecJenisChange()" required>
                                    <option value="perbaikan">🔧 Perbaikan / Korektif (Temuan Bermasalah)</option>
                                    <option value="peningkatan_berkelanjutan">🚀 Peningkatan Mutu Berkelanjutan (Continuous Improvement)</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Tahap Siklus PPEPP:</label>
                                <select id="recTahapPpepp" class="form-select">
                                    <option value="evaluasi">Evaluasi (Check)</option>
                                    <option value="pengendalian">Pengendalian (Act)</option>
                                    <option value="penetapan">Penetapan (Plan)</option>
                                    <option value="pelaksanaan">Pelaksanaan (Do)</option>
                                    <option value="peningkatan">Peningkatan Berkelanjutan (Continuous Improvement)</option>
                                </select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label class="form-label">Judul Rekomendasi / Program Mutu: <span style="color: red;">*</span></label>
                                <input type="text" id="recJudul" class="form-input" placeholder="cth: Peningkatan Kualitas Sarpras Laboratorium" required>
                            </div>
                            <div>
                                <label class="form-label">Dimensi / Kategori Mutu: <span style="color: red;">*</span></label>
                                <select id="recKategori" class="form-select" required>
                                    <option value="">Pilih Kategori Mutu</option>
                                </select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label class="form-label">Cakupan Program Studi:</label>
                                <select id="recProdi" class="form-select">
                                    <option value="">Seluruh Program Studi FSTI</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Target Penyelesaian (Siklus 3-Bulanan):</label>
                                <input type="date" id="recTargetSelesai" class="form-input">
                            </div>
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label class="form-label" id="recMasalahLabel">Uraian Temuan / Dasar Evaluasi Survei: <span style="color: red;">*</span></label>
                            <textarea id="recMasalah" class="form-textarea" rows="3" placeholder="Jelaskan temuan skor survei, aspirasi sivitas, atau peluang peningkatan mutu layanan..." required></textarea>
                        </div>

                        <div style="margin-bottom: 1rem; display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="recPublikasi" checked style="width: 16px; height: 16px; cursor: pointer;">
                            <label for="recPublikasi" style="font-size: 0.84rem; color: var(--dark); font-weight: 600; cursor: pointer;">
                                Publikasikan status tindak lanjut ini ke Portal Transparansi Survei 3-Bulanan (Mahasiswa & Dosen)
                            </label>
                        </div>

                        <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 1.25rem; background: #f8fafc; padding: 10px 14px; border-radius: 8px; border-left: 3px solid var(--primary);">
                            💡 <em>Catatan: Penunjukan <strong>Penanggung Jawab (PIC)</strong> dan perumusan <strong>Rencana Tindakan Dekanat</strong> akan dilengkapi oleh Admin FSTI / Pimpinan Fakultas, lalu dipantau secara transparan pada siklus survei 3-bulanan.</em>
                        </div>

                        <button type="submit" class="btn-primary-action" id="btnSubmitRec">
                            <span>Kirim Usulan PPEPP ke Admin FSTI</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </button>
                    </form>
                </div>

                <!-- Tabel Status & Penugasan dari Admin FSTI -->
                <div class="card-container" style="margin-top: 1.5rem;">
                    <div class="card-header-title" style="flex-wrap: wrap; gap: 12px;">
                        <div>
                            <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Matriks Tindak Lanjut PIC & Siklus PPEPP</h3>
                            <p style="font-size: 0.82rem; color: var(--bodytext); margin-top: 2px;">
                                Monitoring penugasan PIC, rencana perbaikan maupun peningkatan mutu berkelanjutan, serta status eksekusi Dekanat FSTI.
                            </p>
                        </div>
                        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                            <select id="filterJenisTindakLanjut" class="select-filter" onchange="renderTindakLanjutGjm()">
                                <option value="all">Semua Jenis PPEPP</option>
                                <option value="perbaikan">Perbaikan / Korektif</option>
                                <option value="peningkatan_berkelanjutan">Peningkatan Berkelanjutan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table class="tw-table">
                            <thead>
                                <tr>
                                    <th>Program / Temuan GJM</th>
                                    <th>Jenis & Tahap PPEPP</th>
                                    <th>Penanggung Jawab (PIC)</th>
                                    <th>Rencana Tindakan & Target</th>
                                    <th>Status Pelaksanaan</th>
                                    <th>Catatan Pimpinan</th>
                                </tr>
                            </thead>
                            <tbody id="gjmTindakLanjutTbody">
                                <tr><td colspan="6" style="text-align: center; color: #94a3b8; padding: 2rem;">Memuat daftar usulan tindak lanjut...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= SECTION 3: UJI STATISTIK (VALIDITAS PEARSON & CRONBACH'S ALPHA) ================= -->
            <div id="sectionStatistik" style="display: none;">
                <div class="page-header" style="flex-wrap: wrap; gap: 1rem;">
                    <div class="page-header-title">
                        <h2>Uji Validitas &amp; Reliabilitas Instrumen (US-08)</h2>
                        <p>Analisis ilmiah kualitas butir pertanyaan Likert menggunakan Korelasi Pearson Product Moment (TC-15) dan Cronbach's Alpha (TC-16).</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <select id="statSelectKuisioner" class="select-filter" onchange="loadUjiStatistik()" style="min-width: 220px;">
                            <option value="1">Kuesioner Aktif (#1)</option>
                        </select>
                        <button type="button" class="btn-primary-action" onclick="loadUjiStatistik()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                            <span>Hitung Ulang Statistik</span>
                        </button>
                    </div>
                </div>

                <!-- KPI Cards Uji Statistik -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Skor Cronbach's Alpha (α)</p>
                            <h3 class="kpi-value" id="statCronbachAlpha">0.0000</h3>
                            <span class="kpi-sub" id="statAlphaKriteria">Kriteria: Minimal &ge; 0.60 (Standar &ge; 0.70)</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Status Reliabilitas (TC-16)</p>
                            <h3 class="kpi-value" style="font-size: 1.25rem;" id="statAlphaStatus">-</h3>
                            <span class="kpi-sub" id="statAlphaTingkat">Tingkat Keandalan: -</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-mint">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Responden Lengkap (n)</p>
                            <h3 class="kpi-value" id="statTotalResponden">0</h3>
                            <span class="kpi-sub">Syarat minimal n &ge; 3 responden lengkap</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-cyan">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-content">
                            <p class="kpi-label">Validitas Butir (TC-15)</p>
                            <h3 class="kpi-value" id="statRingkasanValid">0 / 0 Valid</h3>
                            <span class="kpi-sub" id="statRTabelInfo">r_tabel (5%): -</span>
                        </div>
                        <div class="kpi-icon-box kpi-icon-yellow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        </div>
                    </div>
                </div>

                <!-- Interpretasi Reliabilitas -->
                <div class="card-container" id="statInterpretasiBox" style="padding: 1.15rem 1.4rem; border-left: 4px solid var(--primary);">
                    <strong style="color: var(--dark); font-size: 0.92rem; display: block; margin-bottom: 4px;">Interpretasi Uji Reliabilitas Instrumen:</strong>
                    <span id="statInterpretasiText" style="font-size: 0.85rem; color: var(--bodytext);">Memuat hasil analisis statistik...</span>
                </div>

                <!-- Tabel Uji Validitas Pearson -->
                <div class="card-container">
                    <div class="card-header-title">
                        <div>
                            <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Hasil Uji Validitas Korelasi Pearson Product Moment (TC-15)</h3>
                            <p style="font-size: 0.82rem; color: var(--bodytext); margin-top: 2px;">
                                Butir dinyatakan <strong>VALID</strong> apabila nilai r_hitung &ge; r_tabel (taraf signifikansi 5%), atau <strong>DROP (Tidak Valid)</strong> jika r_hitung &lt; r_tabel.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table class="tw-table">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">No.</th>
                                    <th>Butir Pertanyaan Likert</th>
                                    <th>Dimensi Mutu</th>
                                    <th>&Sigma; Skor (X)</th>
                                    <th>r_hitung</th>
                                    <th>r_tabel (5%)</th>
                                    <th>Perbandingan</th>
                                    <th>Status Validitas</th>
                                </tr>
                            </thead>
                            <tbody id="statValiditasTbody">
                                <tr><td colspan="8" style="text-align: center; color: #94a3b8; padding: 2rem;">Memuat hasil uji validitas butir...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= SECTION 4: KELOLA PERIODE SURVEI ================= -->
            <div id="sectionPeriode" style="display: none;">
                <div class="page-header">
                    <div class="page-header-title">
                        <h2>Kelola Periode Survei</h2>
                        <p>Atur jadwal pelaksanaan periode survei kepuasan dan status aktivasi pengisian kuesioner sivitas FSTI.</p>
                    </div>
                </div>

                <!-- Form Tambah Periode Survei -->
                <div class="card-container" style="margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark); margin-bottom: 0.35rem;">
                        Tambah Periode Survei Baru
                    </h3>
                    <p style="font-size: 0.82rem; color: var(--bodytext); margin-bottom: 1.25rem;">
                        Buat periode pelaksanaan survei baru dan tetapkan statusnya menjadi <strong>Aktif</strong> agar dapat digunakan dalam siklus survei berjalan.
                    </p>

                    <form id="formPeriodeSurvei" onsubmit="handleSavePeriode(event)">
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label class="form-label" for="periodeNama">Nama Periode Survei: <span style="color: red;">*</span></label>
                                <input type="text" id="periodeNama" class="form-input" placeholder="cth: Semester Genap 2025/2026" oninput="autoSyncPeriodeMeta(this.value)" required>
                            </div>
                            <div>
                                <label class="form-label" for="periodeTahunAkademik">Tahun Akademik: <span style="color: red;">*</span></label>
                                <input type="text" id="periodeTahunAkademik" class="form-input" value="2025/2026" placeholder="cth: 2025/2026" required>
                            </div>
                            <div>
                                <label class="form-label" for="periodeSemester">Semester: <span style="color: red;">*</span></label>
                                <select id="periodeSemester" class="form-select" required>
                                    <option value="genap" selected>Genap</option>
                                    <option value="ganjil">Ganjil</option>
                                    <option value="pendek">Pendek</option>
                                </select>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                            <div>
                                <label class="form-label" for="periodeMulai">Tanggal Mulai: <span style="color: red;">*</span></label>
                                <input type="date" id="periodeMulai" class="form-input" required>
                            </div>
                            <div>
                                <label class="form-label" for="periodeSelesai">Tanggal Selesai: <span style="color: red;">*</span></label>
                                <input type="date" id="periodeSelesai" class="form-input" required>
                            </div>
                            <div>
                                <label class="form-label" for="periodeStatus">Status Periode: <span style="color: red;">*</span></label>
                                <select id="periodeStatus" class="form-select" required>
                                    <option value="aktif" selected>Aktif</option>
                                    <option value="draft">Draft</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-action" id="btnSubmitPeriode">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            <span>Simpan Periode</span>
                        </button>
                    </form>
                </div>

                <!-- Tabel Daftar Periode Survei -->
                <div class="card-container">
                    <div class="card-header-title">
                        <div>
                            <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Daftar Periode Survei</h3>
                            <p style="font-size: 0.82rem; color: var(--bodytext); margin-top: 2px;">
                                Monitoring seluruh periode survei FSTI ITK beserta rentang tanggal dan status keaktifannya.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive" style="margin-top: 1rem;">
                        <table class="tw-table">
                            <thead>
                                <tr>
                                    <th style="width: 55px;">No</th>
                                    <th>Nama Periode</th>
                                    <th>Tahun / Semester</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Status</th>
                                    <th style="min-width: 150px;">Ubah Status</th>
                                </tr>
                            </thead>
                            <tbody id="periodeTbody">
                                <tr><td colspan="7" style="text-align: center; color: #94a3b8; padding: 2rem;">Memuat daftar periode survei...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- ================= MODAL TAMBAH / EDIT PERTANYAAN ================= -->
    <div class="modal-overlay" id="modalPertanyaan">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle">Tambah Butir Pertanyaan</h3>
                <button type="button" class="btn-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form id="formPertanyaan" onsubmit="handleSavePertanyaan(event)">
                <input type="hidden" id="editPertanyaanId">
                <div class="modal-body">
                    <div id="targetAddKuisionerGroup" style="margin-bottom: 1rem;">
                        <label class="form-label">Target Responden (Berlaku untuk Role): <span style="color: red;">*</span></label>
                        <div id="targetKuisionerCheckboxes" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 10px 12px; background: var(--bg-body); border: 1px solid var(--border); border-radius: var(--radius-sm);">
                            <span style="font-size: 0.8rem; color: #94a3b8;">Memuat daftar role...</span>
                        </div>
                    </div>

                    <div id="targetEditKuisionerGroup" style="margin-bottom: 1rem; display: none;">
                        <label class="form-label">Kuesioner Target Responden (Role):</label>
                        <select id="inputEditKuisioner" class="form-select"></select>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">Teks Pertanyaan Survei:</label>
                        <textarea id="inputTeks" class="form-textarea" rows="3" placeholder="Masukkan butir pertanyaan kuesioner..." required></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label">Dimensi / Kategori Mutu:</label>
                            <select id="inputKategori" class="form-select" required>
                                <option value="">Pilih Kategori Mutu</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Tipe Jawaban:</label>
                            <select id="inputTipe" class="form-select">
                                <option value="skala">Skala Likert (1 - 5)</option>
                                <option value="teks_esai">Esai / Masukan Kualitatif</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Nomor Urut:</label>
                            <input type="number" id="inputUrutan" class="form-input" min="1" value="1" required>
                        </div>
                        <div>
                            <label class="form-label">Status Wajib Diisi:</label>
                            <select id="inputWajib" class="form-select">
                                <option value="1">Wajib Diisi (Mandatori)</option>
                                <option value="0">Opsional (Opsional)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-primary-action" id="btnSubmitPertanyaan">Simpan Pertanyaan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL KONFIRMASI HAPUS PERTANYAAN ================= -->
    <div class="modal-overlay" id="modalDelete">
        <div class="modal-box" style="max-width: 440px;">
            <div class="modal-header">
                <h3 style="color: #ef4444;">Hapus Butir Pertanyaan</h3>
                <button type="button" class="btn-modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body" style="text-align: center; padding: 1.75rem 1.5rem;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: var(--danger-light); color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </div>
                <p style="font-weight: 700; color: var(--dark); font-size: 0.95rem; margin-bottom: 6px;">Yakin ingin menghapus pertanyaan ini?</p>
                <p style="font-size: 0.82rem; color: var(--bodytext); margin-bottom: 12px;">Tindakan ini tidak dapat dibatalkan:</p>
                <div id="deletePertanyaanPreview" style="background: var(--bg-body); border: 1px solid var(--border); padding: 10px; border-radius: var(--radius-sm); font-size: 0.82rem; font-style: italic; color: var(--dark); max-height: 80px; overflow-y: auto;">
                    ...
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn-primary-action" id="btnConfirmDelete" style="background: #ef4444;" onclick="executeDeletePertanyaan()">Ya, Hapus Butir</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL KONFIRMASI LOGOUT ================= -->
    <div class="modal-overlay" id="modalLogout">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3>Konfirmasi Keluar</h3>
                <button type="button" class="btn-modal-close" onclick="closeLogoutModal()">&times;</button>
            </div>
            <div class="modal-body" style="text-align: center; padding: 1.75rem 1.5rem;">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </div>
                <p style="font-weight: 700; color: var(--dark); font-size: 0.95rem; margin-bottom: 6px;">Yakin ingin keluar dari sistem?</p>
                <p style="font-size: 0.82rem; color: var(--bodytext);">Sesi login GJM Anda akan diakhiri secara aman.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeLogoutModal()">Batal</button>
                <button type="button" class="btn-primary-action" style="background: #ef4444;" onclick="executeLogout()">Ya, Keluar</button>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div id="toastContainer"></div>

    <!-- Hidden Logout Form -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- ================= JAVASCRIPT LOGIC ================= -->
    <script>
        let allPertanyaan = [];
        let allKategori = [];
        let allKuisioner = [];
        let allProdi = [];
        let allTindakLanjutGjm = [];
        let currentFilterKuisioner = 'all';
        let currentFilterKategori = 'all';
        let currentFilterTipe = 'all';
        let searchQuery = '';
        let pendingDeleteId = null;
        let isReordering = false;

        function getApiHeaders(hasBody = true) {
            const headers = { 'Accept': 'application/json' };
            if (hasBody) headers['Content-Type'] = 'application/json';
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrf) headers['X-CSRF-TOKEN'] = csrf;
            return headers;
        }

        function showToast(message) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast-item';
            toast.innerHTML = `<span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                toast.style.transition = 'all 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function openLogoutModal() {
            document.getElementById('modalLogout').style.display = 'flex';
        }

        function closeLogoutModal() {
            document.getElementById('modalLogout').style.display = 'none';
        }

        function executeLogout() {
            localStorage.removeItem('fsti_user');
            document.getElementById('logoutForm').submit();
        }

        let gjmRadarChart = null;
        let gjmBarChart = null;
        let gjmProdiFilterInitialized = false;
        let gjmRoleFilterInitialized = false;

        function switchSection(sectionId) {
            const secL = document.getElementById('sectionLaporan');
            const secQ = document.getElementById('sectionPertanyaan');
            const secR = document.getElementById('sectionRekomendasi');
            const secS = document.getElementById('sectionStatistik');
            const secP = document.getElementById('sectionPeriode');
            const btnL = document.getElementById('btnMenuLaporan');
            const btnQ = document.getElementById('btnMenuPertanyaan');
            const btnR = document.getElementById('btnMenuRekomendasi');
            const btnS = document.getElementById('btnMenuStatistik');
            const btnP = document.getElementById('btnMenuPeriode');

            if (secL) secL.style.display = 'none';
            if (secQ) secQ.style.display = 'none';
            if (secR) secR.style.display = 'none';
            if (secS) secS.style.display = 'none';
            if (secP) secP.style.display = 'none';

            if (btnL) btnL.classList.remove('active');
            if (btnQ) btnQ.classList.remove('active');
            if (btnR) btnR.classList.remove('active');
            if (btnS) btnS.classList.remove('active');
            if (btnP) btnP.classList.remove('active');

            if (sectionId === 'laporan' || sectionId === 'dashboard') {
                if (secL) secL.style.display = 'block';
                if (btnL) btnL.classList.add('active');
                loadDashboardGjm();
            } else if (sectionId === 'pertanyaan') {
                if (secQ) secQ.style.display = 'block';
                if (btnQ) btnQ.classList.add('active');
            } else if (sectionId === 'rekomendasi') {
                if (secR) secR.style.display = 'block';
                if (btnR) btnR.classList.add('active');
                loadTindakLanjutGjm();
            } else if (sectionId === 'statistik') {
                if (secS) secS.style.display = 'block';
                if (btnS) btnS.classList.add('active');
                loadUjiStatistik();
            } else if (sectionId === 'periode') {
                if (secP) secP.style.display = 'block';
                if (btnP) btnP.classList.add('active');
                loadPeriodeData();
            }
        }

        async function loadDashboardGjm() {
            try {
                const prodiSelect = document.getElementById('filterProdiGjm');
                const roleSelect = document.getElementById('filterRoleGjm');
                const selectedProdiId = prodiSelect ? prodiSelect.value : '';
                const selectedRoleId = roleSelect ? roleSelect.value : '';
                const params = new URLSearchParams();
                if (selectedProdiId) params.set('program_studi_id', selectedProdiId);
                if (selectedRoleId) params.set('role_id', selectedRoleId);
                const queryString = params.toString() ? `?${params.toString()}` : '';

                const res = await fetch(`/api/fakultas/dashboard${queryString}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (!data.data) return;

                if (!gjmProdiFilterInitialized && prodiSelect && Array.isArray(data.data.program_studi)) {
                    const prevVal = prodiSelect.value;
                    prodiSelect.innerHTML = '<option value="">Semua Program Studi (8 Prodi FSTI)</option>' +
                        data.data.program_studi.map(p => `<option value="${p.id}">${escapeHtml(p.nama_prodi)}</option>`).join('');
                    if (prevVal) prodiSelect.value = prevVal;
                    gjmProdiFilterInitialized = true;
                }

                if (!gjmRoleFilterInitialized && roleSelect && Array.isArray(data.data.roles_responden)) {
                    const prevRole = roleSelect.value;
                    roleSelect.innerHTML = '<option value="">Semua Responden (4 Peran)</option>' +
                        data.data.roles_responden.map(r => `<option value="${r.id}">${escapeHtml(r.nama_role)}</option>`).join('');
                    if (prevRole) roleSelect.value = prevRole;
                    gjmRoleFilterInitialized = true;
                }

                const bi = data.data.ringkasan_bi;
                const barBadge = document.getElementById('gjmBarPillBadge');
                if (barBadge) {
                    const parts = [];
                    if (bi.filter_program_studi_nama) parts.push(bi.filter_program_studi_nama);
                    if (bi.filter_role_nama) parts.push(bi.filter_role_nama);
                    barBadge.innerText = parts.length > 0 ? `Filter: ${parts.join(' • ')}` : '8 Prodi FSTI';
                }
                document.getElementById('gjmKpiSkor').innerHTML = `${bi.indeks_kepuasan} <span style="font-size: 0.95rem; color: #94a3b8; font-weight: 500;">/ 5.0</span>`;
                document.getElementById('gjmKpiKategori').innerText = bi.kategori_indeks;
                document.getElementById('gjmKpiResponden').innerText = bi.total_responden;
                document.getElementById('gjmKpiTindakLanjut').innerText = data.data.rekomendasi_tindak_lanjut.length;

                const prodiAktifList = (bi.capaian_per_prodi || []).filter(p => p.total_responden > 0);
                const topProdiObj = prodiAktifList.length > 0
                    ? [...prodiAktifList].sort((a, b) => b.rata_rata_skor - a.rata_rata_skor)[0]
                    : null;
                document.getElementById('gjmKpiTopProdi').innerText = bi.prodi_tertinggi && bi.prodi_tertinggi !== '-'
                    ? bi.prodi_tertinggi
                    : (topProdiObj ? topProdiObj.nama_prodi : '-');

                // Radar Chart Dimensi ServQual
                const labelsInd = bi.capaian_per_indikator.map(i => i.nama_indikator);
                const skorInd = bi.capaian_per_indikator.map(i => i.rata_rata_skor);

                if (gjmRadarChart) gjmRadarChart.destroy();
                const ctxRadar = document.getElementById('gjmChartRadar').getContext('2d');
                gjmRadarChart = new Chart(ctxRadar, {
                    type: 'radar',
                    data: {
                        labels: labelsInd,
                        datasets: [{
                            label: 'Skor Mutu (Skala 5)',
                            data: skorInd,
                            backgroundColor: 'rgba(93, 135, 255, 0.22)',
                            borderColor: '#5d87ff',
                            pointBackgroundColor: '#5d87ff',
                            pointBorderColor: '#ffffff',
                            pointHoverBackgroundColor: '#ffffff',
                            pointHoverBorderColor: '#5d87ff',
                            borderWidth: 2.5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { 
                            r: { 
                                min: 0, 
                                max: 5, 
                                ticks: { stepSize: 1, backdropColor: 'transparent' },
                                grid: { color: '#dfe5ef' },
                                angleLines: { color: '#dfe5ef' },
                                pointLabels: { font: { family: 'Plus Jakarta Sans', size: 12 } }
                            } 
                        },
                        plugins: {
                            legend: { labels: { font: { family: 'Plus Jakarta Sans', weight: '600' } } }
                        }
                    }
                });

                // Narasi Analisis di bawah Radar Chart
                const narasiRadarEl = document.getElementById('gjmNarasiRadar');
                if (narasiRadarEl) {
                    const teksInd = bi.analisis_naratif?.indikator || buildClientNarasiIndikator(bi);
                    narasiRadarEl.innerHTML = `<strong style="color: var(--dark); display: block; margin-bottom: 4px;">📝 Analisis Dimensi Mutu ServQual:</strong><span>${escapeHtml(teksInd)}</span>`;
                }

                // Bar Chart Perbandingan 8 Program Studi FSTI
                const prodiData = bi.capaian_per_prodi || [];
                const labelsPr = prodiData.map(p => p.nama_prodi);
                const skorPr = prodiData.map(p => p.rata_rata_skor);
                const prodiColors = ['#5d87ff', '#49beff', '#13deb9', '#f6b51e', '#8754ec', '#fa896b', '#0ea5e9', '#10b981'];

                if (gjmBarChart) gjmBarChart.destroy();
                const ctxBar = document.getElementById('gjmChartBar').getContext('2d');
                gjmBarChart = new Chart(ctxBar, {
                    type: 'bar',
                    data: {
                        labels: labelsPr,
                        datasets: [{
                            label: 'Rata-rata Skor Prodi',
                            data: skorPr,
                            backgroundColor: labelsPr.map((_, idx) => prodiColors[idx % prodiColors.length]),
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { 
                            y: { 
                                min: 0, 
                                max: 5, 
                                grid: { color: '#dfe5ef' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    autoSkip: false,
                                    maxRotation: 25,
                                    minRotation: 0,
                                    font: { family: 'Plus Jakarta Sans', size: 11 }
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    afterLabel: function(context) {
                                        const item = prodiData[context.dataIndex];
                                        return item ? `Responden: ${item.total_responden} | Status: ${item.kategori}` : '';
                                    }
                                }
                            }
                        }
                    }
                });

                // Narasi Analisis di bawah Bar Chart 8 Prodi
                const narasiBarEl = document.getElementById('gjmNarasiBar');
                if (narasiBarEl) {
                    const teksBar = bi.analisis_naratif?.prodi || buildClientNarasiProdi(prodiData);
                    narasiBarEl.innerHTML = `<strong style="color: var(--dark); display: block; margin-bottom: 4px;">📊 Analisis Perbandingan 8 Program Studi FSTI:</strong><span>${escapeHtml(teksBar)}</span>`;
                }

                // Render Aspirasi & Saran (gunakan bi.saran_terbaru & s.teks_jawaban)
                const boxSaran = document.getElementById('gjmBoxSaran');
                const listSaran = bi.saran_terbaru || bi.saran_kualitatif || [];
                if (listSaran.length > 0) {
                    boxSaran.innerHTML = listSaran.map(s => `
                        <div style="padding: 12px 14px; background: var(--bg-body); border-radius: 8px; margin-bottom: 8px; border-left: 3px solid var(--primary);">
                            <p style="font-size: 0.88rem; color: var(--dark); font-style: italic;">"${escapeHtml(s.teks_jawaban || s.saran || '')}"</p>
                            <span style="font-size: 0.75rem; color: var(--bodytext); font-weight: 600;">${escapeHtml(s.nama_role || 'Responden')} • Prodi: ${escapeHtml(s.nama_prodi || 'FSTI ITK')}${s.waktu_submit ? ' • ' + escapeHtml(s.waktu_submit) : ''}</span>
                        </div>
                    `).join('');
                } else {
                    boxSaran.innerHTML = '<p style="color: #94a3b8; font-size: 0.85rem;">Belum ada masukan kualitatif masuk pada periode ini.</p>';
                }
            } catch (err) {
                console.error('Error loading GJM dashboard:', err);
            }
        }

        function buildClientNarasiIndikator(bi) {
            const list = bi.capaian_per_indikator || [];
            if (list.length === 0) return 'Belum ada data indikator ServQual untuk dianalisis.';
            const sorted = [...list].sort((a, b) => b.rata_rata_skor - a.rata_rata_skor);
            const top = sorted[0];
            const low = sorted[sorted.length - 1];
            return `Indeks kepuasan rata-rata berada pada ${bi.indeks_kepuasan}/5.00 (${bi.kategori_indeks}). Dimensi tertinggi adalah ${top.nama_indikator} (${top.rata_rata_skor}) dan terendah adalah ${low.nama_indikator} (${low.rata_rata_skor}).`;
        }

        function buildClientNarasiProdi(prodiList) {
            const aktif = (prodiList || []).filter(p => p.total_responden > 0);
            if (aktif.length === 0) return `Mencakup ${prodiList.length} program studi FSTI, namun belum ada responden masuk.`;
            const sorted = [...aktif].sort((a, b) => b.rata_rata_skor - a.rata_rata_skor);
            const top = sorted[0];
            const low = sorted[sorted.length - 1];
            return `Dari ${prodiList.length} program studi FSTI (${aktif.length} prodi terisi), skor tertinggi dicapai oleh ${top.nama_prodi} (${top.rata_rata_skor}) dan terendah oleh ${low.nama_prodi} (${low.rata_rata_skor}).`;
        }

        // =====================================================================
        // CRUD PERTANYAAN (TERINTEGRASI DENGAN BACKEND GJM)
        // =====================================================================
        async function loadPertanyaanData() {
            try {
                const res = await fetch('/api/gjm/pertanyaan');
                const json = await res.json();
                
                if (json.data && json.data.pertanyaan) {
                    allPertanyaan = json.data.pertanyaan;
                    allKategori = json.data.kategori || [];
                    allKuisioner = json.data.kuisioner || [];
                    allProdi = json.data.program_studi || [];
                } else if (Array.isArray(json.data)) {
                    allPertanyaan = json.data;
                } else {
                    allPertanyaan = [];
                }

                if (allKategori.length === 0) {
                    try {
                        const resKat = await fetch('/api/gjm/kategori');
                        const jsonKat = await resKat.json();
                        allKategori = jsonKat.data || [];
                    } catch (e) {}
                }

                populateKategoriOptions();
                updateStats();
                renderPertanyaanList();
            } catch (err) {
                console.error(err);
                document.getElementById('questionsList').innerHTML = 
                    `<div class="empty-state">Gagal memuat data pertanyaan. Silakan periksa koneksi backend.</div>`;
            }
        }

        function populateKategoriOptions() {
            const filterKat = document.getElementById('filterKategori');
            const inputKat = document.getElementById('inputKategori');
            const recKat = document.getElementById('recKategori');

            let optionsHtml = '<option value="all">Semua Dimensi Mutu</option>';
            let modalKatHtml = '<option value="">Pilih Kategori Mutu</option>';
            let recKatHtml = '<option value="">Pilih Kategori Mutu</option>';

            allKategori.forEach(k => {
                const name = k.nama_indikator || k.nama_kategori || ('Dimensi #' + k.id);
                optionsHtml += `<option value="${k.id}">${escapeHtml(name)}</option>`;
                modalKatHtml += `<option value="${k.id}">${escapeHtml(name)}</option>`;
                recKatHtml += `<option value="${k.id}">${escapeHtml(name)}</option>`;
            });

            if (filterKat) filterKat.innerHTML = optionsHtml;
            if (inputKat) inputKat.innerHTML = modalKatHtml;
            if (recKat) recKat.innerHTML = recKatHtml;

            const recProdi = document.getElementById('recProdi');
            if (recProdi) {
                let prodiHtml = '<option value="">Seluruh Program Studi FSTI (8 Prodi)</option>';
                allProdi.forEach(p => {
                    prodiHtml += `<option value="${p.id}">${escapeHtml(p.nama_prodi)} (${escapeHtml(p.kode_prodi || p.jenjang || 'S1')})</option>`;
                });
                recProdi.innerHTML = prodiHtml;
            }

            const filterKuisioner = document.getElementById('filterKuisionerRole');
            if (filterKuisioner && allKuisioner.length > 0) {
                const prevK = currentFilterKuisioner || filterKuisioner.value || 'all';
                filterKuisioner.innerHTML = '<option value="all">Semua Role Responden</option>' +
                    allKuisioner.map(k => {
                        const roleName = k.role ? k.role.nama_role : ('Kuesioner #' + k.id);
                        return `<option value="${k.id}">Role: ${escapeHtml(roleName)}</option>`;
                    }).join('');
                if ([...filterKuisioner.options].some(o => o.value === String(prevK))) {
                    filterKuisioner.value = String(prevK);
                }
            }

            const editKuisionerSel = document.getElementById('inputEditKuisioner');
            if (editKuisionerSel && allKuisioner.length > 0) {
                editKuisionerSel.innerHTML = allKuisioner.map(k => {
                    const roleName = k.role ? k.role.nama_role : ('Kuesioner #' + k.id);
                    return `<option value="${k.id}">${escapeHtml(roleName)} — ${escapeHtml(k.judul || '')}</option>`;
                }).join('');
            }

            const statKuisioner = document.getElementById('statSelectKuisioner');
            if (statKuisioner && allKuisioner.length > 0) {
                const currentVal = statKuisioner.value;
                statKuisioner.innerHTML = allKuisioner.map(k => {
                    const roleTag = k.role ? `[${k.role.nama_role}] ` : '';
                    return `<option value="${k.id}">${escapeHtml(roleTag + (k.judul || ('Kuesioner #' + k.id)))}</option>`;
                }).join('');
                if ([...statKuisioner.options].some(opt => opt.value === currentVal)) {
                    statKuisioner.value = currentVal;
                }
            }
        }

        function updateStats() {
            const baseList = currentFilterKuisioner === 'all'
                ? allPertanyaan
                : allPertanyaan.filter(q => String(q.kuisioner_id) === String(currentFilterKuisioner));
            const total = baseList.length;
            const likert = baseList.filter(q => q.tipe_jawaban !== 'teks_esai').length;
            const esai = baseList.filter(q => q.tipe_jawaban === 'teks_esai').length;

            document.getElementById('statTotalQ').innerText = total;
            document.getElementById('statLikertQ').innerText = likert;
            document.getElementById('statEsaiQ').innerText = esai;
        }

        function handleSearchPertanyaan() {
            searchQuery = document.getElementById('inputSearch').value.toLowerCase().trim();
            renderPertanyaanList();
        }

        function handleFilterChange() {
            currentFilterKuisioner = document.getElementById('filterKuisionerRole')?.value || 'all';
            currentFilterKategori = document.getElementById('filterKategori').value;
            currentFilterTipe = document.getElementById('filterTipe').value;
            updateStats();
            renderPertanyaanList();
        }

        function getKuisionerRoleLabel(q) {
            if (q.kuisioner && q.kuisioner.role && q.kuisioner.role.nama_role) {
                return q.kuisioner.role.nama_role;
            }
            const kObj = allKuisioner.find(item => String(item.id) === String(q.kuisioner_id));
            return (kObj && kObj.role) ? kObj.role.nama_role : ('Kuesioner #' + q.kuisioner_id);
        }

        function renderPertanyaanList() {
            const container = document.getElementById('questionsList');

            let filtered = allPertanyaan.filter(q => {
                const matchRole = currentFilterKuisioner === 'all' || String(q.kuisioner_id) === String(currentFilterKuisioner);
                const matchSearch = !searchQuery || q.teks_pertanyaan.toLowerCase().includes(searchQuery);
                const matchKat = currentFilterKategori === 'all' || q.kategori_indikator_id == currentFilterKategori;
                const isLikert = q.tipe_jawaban !== 'teks_esai';
                const matchTipe = currentFilterTipe === 'all' || 
                    (currentFilterTipe === 'skala' && isLikert) || 
                    (currentFilterTipe === 'teks_esai' && !isLikert);
                return matchRole && matchSearch && matchKat && matchTipe;
            });

            // Sort by kuisioner_id, lalu urutan, lalu id agar tiap role tertata berurutan
            filtered.sort((a, b) => (a.kuisioner_id - b.kuisioner_id) || ((a.urutan || 0) - (b.urutan || 0)) || (a.id - b.id));

            if (filtered.length === 0) {
                container.innerHTML = `<div class="empty-state">Tidak ada butir pertanyaan yang sesuai dengan kriteria filter.</div>`;
                return;
            }

            const isFilteredNonRole = searchQuery !== '' || currentFilterKategori !== 'all' || currentFilterTipe !== 'all';

            let html = '';
            filtered.forEach((q, idx) => {
                const isLikert = q.tipe_jawaban !== 'teks_esai';
                const tipeClass = isLikert ? 'pill-secondary' : 'pill-warning';
                const tipeLabel = isLikert ? 'Skala Likert (1-5)' : 'Esai Terbuka';
                const katName = q.kategori_indikator?.nama_indikator || q.kategori?.nama_kategori || 'Dimensi Mutu';
                const roleLabel = getKuisionerRoleLabel(q);

                const sameKuisionerItems = allPertanyaan
                    .filter(item => String(item.kuisioner_id) === String(q.kuisioner_id))
                    .sort((a, b) => (a.urutan || 0) - (b.urutan || 0) || (a.id - b.id));
                const idxInK = sameKuisionerItems.findIndex(item => item.id === q.id);
                const totalInK = sameKuisionerItems.length;

                const isFirst = !isFilteredNonRole && idxInK === 0;
                const isLast = !isFilteredNonRole && idxInK === totalInK - 1;
                const currentPos = q.urutan || (idxInK + 1);

                let posOptions = '';
                for (let pos = 1; pos <= totalInK; pos++) {
                    posOptions += `<option value="${pos}" ${pos === currentPos ? 'selected' : ''}>No. ${pos}</option>`;
                }

                html += `
                    <div class="q-item-card">
                        <div class="q-order-badge">#${currentPos}</div>
                        <div class="q-info-col">
                            <div class="q-title-text">${escapeHtml(q.teks_pertanyaan)}</div>
                            <div class="q-badges-wrap">
                                <span class="pill-badge" style="background:#eef2ff;color:#3730a3;border:1px solid #c7d2fe;">👤 ${escapeHtml(roleLabel)}</span>
                                <span class="pill-badge pill-primary">${escapeHtml(katName)}</span>
                                <span class="pill-badge ${tipeClass}">${tipeLabel}</span>
                                ${q.wajib_diisi ? '<span class="pill-badge pill-success">Wajib Diisi</span>' : '<span class="pill-badge" style="background:#f1f5f9;color:#64748b;">Opsional</span>'}
                            </div>
                        </div>
                        <div class="q-actions-col">
                            <select class="select-filter" style="padding: 4px 8px; font-size: 0.76rem; height: 32px; width: auto;" title="Pindah langsung ke nomor urut" onchange="moveToPosition(${q.id}, this.value)">
                                ${posOptions}
                            </select>
                            <button type="button" class="btn-icon-action" title="Geser ke Atas" onclick="moveOrder(${q.id}, 'up')" ${isFirst ? 'disabled style="opacity:0.4;cursor:not-allowed;"' : ''}>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="18 15 12 9 6 15"></polyline></svg>
                            </button>
                            <button type="button" class="btn-icon-action" title="Geser ke Bawah" onclick="moveOrder(${q.id}, 'down')" ${isLast ? 'disabled style="opacity:0.4;cursor:not-allowed;"' : ''}>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </button>
                            <button type="button" class="btn-icon-action btn-icon-edit" title="Edit Pertanyaan" onclick="openEditModal(${q.id})">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            </button>
                            <button type="button" class="btn-icon-action btn-icon-delete" title="Hapus Pertanyaan" onclick="openDeleteModal(${q.id})">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function moveOrder(id, direction) {
            if (isReordering) return;
            isReordering = true;
            try {
                const res = await fetch('/api/gjm/pertanyaan/reorder', {
                    method: 'POST',
                    headers: getApiHeaders(true),
                    body: JSON.stringify({ id: id, direction: direction })
                });

                const json = await res.json().catch(() => ({}));
                if (res.ok && json.status === 'success') {
                    showToast(json.message || 'Urutan pertanyaan berhasil dipindahkan.');
                    await loadPertanyaanData();
                } else if (res.ok && json.status === 'info') {
                    showToast(json.message || 'Pertanyaan sudah berada di posisi paling ujung.');
                } else {
                    showToast('Gagal memindahkan urutan: ' + (json.message || `HTTP ${res.status}`));
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan saat memindahkan urutan.');
            } finally {
                isReordering = false;
            }
        }

        async function moveToPosition(id, targetUrutan) {
            if (isReordering) return;
            isReordering = true;
            try {
                const res = await fetch('/api/gjm/pertanyaan/reorder', {
                    method: 'POST',
                    headers: getApiHeaders(true),
                    body: JSON.stringify({ id: id, target_urutan: parseInt(targetUrutan) })
                });

                const json = await res.json().catch(() => ({}));
                if (res.ok && json.status === 'success') {
                    showToast(`Pertanyaan dipindahkan ke posisi #${targetUrutan}.`);
                    await loadPertanyaanData();
                } else if (res.ok && json.status === 'info') {
                    showToast(json.message || 'Posisi tidak berubah.');
                } else {
                    showToast('Gagal memindahkan posisi: ' + (json.message || `HTTP ${res.status}`));
                    await loadPertanyaanData();
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                isReordering = false;
            }
        }

        function renderTargetRoleCheckboxes() {
            const box = document.getElementById('targetKuisionerCheckboxes');
            if (!box) return;
            if (allKuisioner.length === 0) {
                box.innerHTML = '<span style="font-size:0.8rem;color:#94a3b8;">Belum ada kuesioner role.</span>';
                return;
            }
            const defaultTargetId = currentFilterKuisioner !== 'all'
                ? String(currentFilterKuisioner)
                : String(allKuisioner[0].id);

            box.innerHTML = allKuisioner.map(k => {
                const roleName = k.role ? k.role.nama_role : ('Kuesioner #' + k.id);
                const checked = String(k.id) === defaultTargetId ? 'checked' : '';
                return `
                    <label style="display: flex; align-items: center; gap: 7px; font-size: 0.82rem; font-weight: 600; color: var(--dark); cursor: pointer;">
                        <input type="checkbox" name="target_kuisioner_ids" value="${k.id}" ${checked} style="width: 15px; height: 15px; cursor: pointer;">
                        <span>${escapeHtml(roleName)}</span>
                    </label>
                `;
            }).join('');
        }

        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Butir Pertanyaan';
            document.getElementById('editPertanyaanId').value = '';
            document.getElementById('targetAddKuisionerGroup').style.display = 'block';
            document.getElementById('targetEditKuisionerGroup').style.display = 'none';
            renderTargetRoleCheckboxes();

            const targetId = currentFilterKuisioner !== 'all' ? currentFilterKuisioner : (allKuisioner[0]?.id || 1);
            const countInTarget = allPertanyaan.filter(q => String(q.kuisioner_id) === String(targetId)).length;

            document.getElementById('inputTeks').value = '';
            document.getElementById('inputKategori').value = allKategori[0]?.id || '';
            document.getElementById('inputTipe').value = 'skala';
            document.getElementById('inputUrutan').value = (countInTarget + 1);
            document.getElementById('inputWajib').value = '1';
            document.getElementById('modalPertanyaan').style.display = 'flex';
        }

        function openEditModal(id) {
            const q = allPertanyaan.find(item => item.id === id);
            if (!q) return;

            document.getElementById('modalTitle').innerText = 'Edit Butir Pertanyaan';
            document.getElementById('editPertanyaanId').value = q.id;
            document.getElementById('targetAddKuisionerGroup').style.display = 'none';
            document.getElementById('targetEditKuisionerGroup').style.display = 'block';
            document.getElementById('inputEditKuisioner').value = q.kuisioner_id;
            document.getElementById('inputTeks').value = q.teks_pertanyaan;
            document.getElementById('inputKategori').value = q.kategori_indikator_id;
            document.getElementById('inputTipe').value = q.tipe_jawaban === 'teks_esai' ? 'teks_esai' : 'skala';
            document.getElementById('inputUrutan').value = q.urutan || 1;
            document.getElementById('inputWajib').value = q.wajib_diisi ? '1' : '0';
            document.getElementById('modalPertanyaan').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('modalPertanyaan').style.display = 'none';
        }

        async function handleSavePertanyaan(e) {
            e.preventDefault();
            const editId = document.getElementById('editPertanyaanId').value;
            const btn = document.getElementById('btnSubmitPertanyaan');
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            const rawTipe = document.getElementById('inputTipe').value;
            const tipeJawaban = rawTipe === 'teks_esai' ? 'teks_esai' : 'skala_likert_5';

            const payload = {
                teks_pertanyaan: document.getElementById('inputTeks').value,
                kategori_indikator_id: parseInt(document.getElementById('inputKategori').value),
                tipe_jawaban: tipeJawaban,
                urutan: parseInt(document.getElementById('inputUrutan').value),
                wajib_diisi: document.getElementById('inputWajib').value === '1'
            };

            if (editId) {
                payload.kuisioner_id = parseInt(document.getElementById('inputEditKuisioner').value) || 1;
            } else {
                const selectedIds = [...document.querySelectorAll('input[name="target_kuisioner_ids"]:checked')]
                    .map(el => parseInt(el.value))
                    .filter(Boolean);
                if (selectedIds.length === 0) {
                    showToast('Pilih minimal satu target peran responden.');
                    btn.disabled = false;
                    btn.innerText = 'Simpan Pertanyaan';
                    return;
                }
                payload.kuisioner_ids = selectedIds;
            }

            const url = editId ? `/api/gjm/pertanyaan/${editId}` : '/api/gjm/pertanyaan';
            const method = editId ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: getApiHeaders(true),
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    showToast(editId ? 'Perubahan butir berhasil disimpan!' : 'Butir pertanyaan baru berhasil ditambahkan!');
                    closeModal();
                    loadPertanyaanData();
                } else {
                    const errJson = await res.json();
                    showToast('Gagal: ' + (errJson.message || 'Periksa input pertanyaan.'));
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Simpan Pertanyaan';
            }
        }

        function openDeleteModal(id) {
            const q = allPertanyaan.find(item => item.id === id);
            if (!q) return;

            pendingDeleteId = id;
            document.getElementById('deletePertanyaanPreview').innerText = `"${q.teks_pertanyaan}"`;
            document.getElementById('modalDelete').style.display = 'flex';
        }

        function closeDeleteModal() {
            pendingDeleteId = null;
            document.getElementById('modalDelete').style.display = 'none';
        }

        async function executeDeletePertanyaan() {
            if (!pendingDeleteId) return;
            const btn = document.getElementById('btnConfirmDelete');
            btn.disabled = true;
            btn.innerText = 'Menghapus...';

            try {
                const res = await fetch(`/api/gjm/pertanyaan/${pendingDeleteId}`, {
                    method: 'DELETE',
                    headers: getApiHeaders(false)
                });

                if (res.ok) {
                    showToast('Butir pertanyaan berhasil dihapus.');
                    closeDeleteModal();
                    loadPertanyaanData();
                } else {
                    showToast('Gagal menghapus butir pertanyaan.');
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Ya, Hapus Butir';
            }
        }

        // =====================================================================
        // REKOMENDASI TINDAK LANJUT & SIKLUS PPEPP / PDCA
        // =====================================================================
        function handleRecJenisChange() {
            const jenis = document.getElementById('recJenis').value;
            const label = document.getElementById('recMasalahLabel');
            const textarea = document.getElementById('recMasalah');
            const judulInput = document.getElementById('recJudul');
            const tahapSelect = document.getElementById('recTahapPpepp');

            if (jenis === 'peningkatan_berkelanjutan') {
                label.innerHTML = 'Dasar Capaian Baik & Peluang Peningkatan Berkelanjutan: <span style="color: red;">*</span>';
                textarea.placeholder = 'Jelaskan layanan yang nilainya sudah baik dan bagaimana standar mutunya dapat terus ditingkatkan (Continuous Improvement)...';
                judulInput.placeholder = 'cth: Penguatan Layanan Konsultasi Akademik Berkelanjutan';
                tahapSelect.value = 'peningkatan';
            } else {
                label.innerHTML = 'Uraian Temuan / Dasar Evaluasi Survei: <span style="color: red;">*</span>';
                textarea.placeholder = 'Jelaskan temuan skor survei yang rendah atau aspirasi kritis sivitas...';
                judulInput.placeholder = 'cth: Peningkatan Kualitas Sarpras Laboratorium';
                tahapSelect.value = 'evaluasi';
            }
        }

        async function handleSaveRekomendasi(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitRec');
            btn.disabled = true;
            btn.innerHTML = '<span>Mengirim Usulan...</span>';

            const prodiVal = document.getElementById('recProdi').value;
            const targetVal = document.getElementById('recTargetSelesai').value;

            const payload = {
                periode_survei_id: 1,
                kategori_indikator_id: parseInt(document.getElementById('recKategori').value) || 1,
                jenis_tindak_lanjut: document.getElementById('recJenis').value,
                tahap_ppepp: document.getElementById('recTahapPpepp').value,
                program_studi_id: prodiVal ? parseInt(prodiVal) : null,
                target_selesai: targetVal || null,
                publikasikan_ke_sivitas: document.getElementById('recPublikasi').checked,
                judul_rekomendasi: document.getElementById('recJudul').value,
                deskripsi_masalah: document.getElementById('recMasalah').value
            };

            try {
                const res = await fetch('/api/gjm/tindak-lanjut', {
                    method: 'POST',
                    headers: getApiHeaders(true),
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    showToast('Usulan PPEPP berhasil dikirim ke Admin FSTI!');
                    document.getElementById('formAddRec').reset();
                    document.getElementById('recPublikasi').checked = true;
                    handleRecJenisChange();
                    loadTindakLanjutGjm();
                } else {
                    const err = await res.json();
                    showToast('Gagal: ' + (err.message || 'Periksa input usulan rekomendasi.'));
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<span>Kirim Usulan PPEPP ke Admin FSTI</span> <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>';
            }
        }

        function formatTahapPpepp(tahap) {
            const map = {
                'penetapan': 'Penetapan (Plan)',
                'pelaksanaan': 'Pelaksanaan (Do)',
                'evaluasi': 'Evaluasi (Check)',
                'pengendalian': 'Pengendalian (Act)',
                'peningkatan': 'Peningkatan (PPEPP)'
            };
            return map[tahap] || 'Evaluasi (Check)';
        }

        async function loadTindakLanjutGjm() {
            try {
                const res = await fetch('/api/gjm/tindak-lanjut');
                const data = await res.json();
                allTindakLanjutGjm = data.data || [];
                renderTindakLanjutGjm();
            } catch (err) {
                console.error('Error loadTindakLanjutGjm:', err);
            }
        }

        function renderTindakLanjutGjm() {
            const tbody = document.getElementById('gjmTindakLanjutTbody');
            if (!tbody) return;

            const filterJenis = document.getElementById('filterJenisTindakLanjut')?.value || 'all';
            const filtered = allTindakLanjutGjm.filter(tl => {
                if (filterJenis === 'all') return true;
                return (tl.jenis_tindak_lanjut || 'perbaikan') === filterJenis;
            });

            if (filtered.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada usulan rekomendasi / program peningkatan mutu pada filter ini.</td></tr>';
                return;
            }

            let rows = '';
            filtered.forEach(tl => {
                const isCI = tl.jenis_tindak_lanjut === 'peningkatan_berkelanjutan';
                const jenisBadge = isCI
                    ? '<span class="pill-badge" style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;">🚀 Peningkatan Berkelanjutan</span>'
                    : '<span class="pill-badge" style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;">🔧 Perbaikan / Korektif</span>';
                const tahapText = formatTahapPpepp(tl.tahap_ppepp);
                const prodiText = tl.program_studi ? tl.program_studi.nama_prodi : 'Seluruh FSTI';

                const hasPj = tl.penanggung_jawab && tl.penanggung_jawab.trim() !== '';
                const pjBadge = hasPj 
                    ? `<span style="font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; display: inline-block;">👤 ${escapeHtml(tl.penanggung_jawab)}</span>`
                    : `<span class="pill-badge pill-secondary" style="background: #fee2e2; color: #b91c1c; font-size: 0.75rem;">⏳ Menunggu Penunjukan Admin FSTI</span>`;

                const hasTindakan = tl.rencana_tindakan && tl.rencana_tindakan.trim() !== '' && tl.rencana_tindakan !== '-';
                const targetHtml = tl.target_selesai ? `<div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">📅 Target: <strong>${escapeHtml(tl.target_selesai)}</strong></div>` : '';
                const tindakanHtml = hasTindakan
                    ? `<div style="max-width: 250px; font-size: 0.84rem; color: var(--dark); font-weight: 500;">${escapeHtml(tl.rencana_tindakan)}</div>${targetHtml}`
                    : `<span style="color: #94a3b8; font-style: italic; font-size: 0.78rem;">(Belum dirumuskan Admin FSTI)</span>${targetHtml}`;

                let statusBadge = '';
                if (tl.status === 'selesai') {
                    statusBadge = '<span class="pill-badge" style="background: #dcfce7; color: #15803d;">🟢 Selesai</span>';
                } else if (tl.status === 'dalam_proses') {
                    statusBadge = '<span class="pill-badge" style="background: #fef9c3; color: #a16207;">🟡 Dalam Proses</span>';
                } else if (tl.status === 'ditolak') {
                    statusBadge = '<span class="pill-badge" style="background: #fee2e2; color: #b91c1c;">🔴 Ditolak / Ditunda</span>';
                } else {
                    statusBadge = '<span class="pill-badge" style="background: #e0f2fe; color: #0369a1;">🔵 Direncanakan</span>';
                }

                const catatanHtml = tl.catatan_fakultas && tl.catatan_fakultas.trim() !== ''
                    ? `<div style="max-width: 200px; font-size: 0.78rem; color: #64748b; font-style: italic;">"${escapeHtml(tl.catatan_fakultas)}"</div>`
                    : `<span style="color: #cbd5e1; font-size: 0.78rem;">-</span>`;

                rows += `
                    <tr>
                        <td style="max-width: 250px;">
                            <strong>${escapeHtml(tl.judul_rekomendasi)}</strong>
                            <div style="font-size: 0.75rem; color: var(--primary); font-weight: 600; margin-top: 2px;">${escapeHtml(tl.kategori_indikator ? tl.kategori_indikator.nama_indikator : 'Umum')} • ${escapeHtml(prodiText)}</div>
                            <div style="font-size: 0.78rem; color: var(--bodytext); margin-top: 3px; line-height: 1.35;">"${escapeHtml(tl.deskripsi_masalah)}"</div>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                ${jenisBadge}
                                <span class="pill-badge pill-primary" style="font-size: 0.7rem;">${escapeHtml(tahapText)}</span>
                            </div>
                        </td>
                        <td>${pjBadge}</td>
                        <td>${tindakanHtml}</td>
                        <td>${statusBadge}</td>
                        <td>${catatanHtml}</td>
                    </tr>
                `;
            });
            tbody.innerHTML = rows;
        }

        // =====================================================================
        // UJI STATISTIK (VALIDITAS PEARSON & RELIABILITAS CRONBACH'S ALPHA)
        // =====================================================================
        async function loadUjiStatistik() {
            const selectEl = document.getElementById('statSelectKuisioner');
            const kuisionerId = selectEl ? (selectEl.value || 1) : 1;
            const tbody = document.getElementById('statValiditasTbody');

            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: #94a3b8; padding: 2rem;">Menghitung Korelasi Pearson & Cronbach\'s Alpha...</td></tr>';
            }

            try {
                const res = await fetch(`/api/gjm/analytics/uji-statistik/${kuisionerId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                const stat = json.data || {};
                const rel = stat.reliabilitas || {};
                const validitas = stat.validitas || [];

                const alphaVal = Number(rel.cronbach_alpha ?? 0);
                document.getElementById('statCronbachAlpha').innerText = alphaVal.toFixed(4);
                document.getElementById('statAlphaKriteria').innerText = `Kriteria: ${rel.kriteria || 'Minimal >= 0.60'}`;

                const statusEl = document.getElementById('statAlphaStatus');
                const statusRaw = rel.status || 'Belum Cukup Data';
                const statusLower = statusRaw.toLowerCase();
                if (statusLower.includes('tidak') || statusLower.includes('kosong') || statusLower.includes('belum')) {
                    statusEl.innerHTML = `<span class="pill-badge pill-danger" style="font-size: 0.85rem; padding: 5px 12px;">${escapeHtml(statusRaw.toUpperCase())}</span>`;
                } else if (statusLower.includes('cukup')) {
                    statusEl.innerHTML = `<span class="pill-badge pill-warning" style="font-size: 0.85rem; padding: 5px 12px;">${escapeHtml(statusRaw.toUpperCase())}</span>`;
                } else {
                    statusEl.innerHTML = `<span class="pill-badge pill-success" style="font-size: 0.85rem; padding: 5px 12px;">${escapeHtml(statusRaw.toUpperCase())}</span>`;
                }

                document.getElementById('statAlphaTingkat').innerText = `Tingkat Keandalan: ${rel.tingkat_keandalan || '-'}`;
                document.getElementById('statTotalResponden').innerText = stat.total_responden ?? 0;

                const validCount = validitas.filter(v => (v.status || '').toLowerCase() === 'valid').length;
                const totalButir = stat.total_butir ?? validitas.length;
                document.getElementById('statRingkasanValid').innerText = `${validCount} / ${totalButir} Valid`;
                document.getElementById('statRTabelInfo').innerText = stat.r_tabel_digunakan
                    ? `r_tabel (5%): ${Number(stat.r_tabel_digunakan).toFixed(4)}`
                    : 'r_tabel (5%): Belum dihitung';

                const interpEl = document.getElementById('statInterpretasiText');
                if (interpEl) {
                    interpEl.innerText = stat.pesan || rel.interpretasi || 'Belum ada ringkasan statistik untuk kuesioner ini.';
                }

                if (!tbody) return;

                if (validitas.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: #94a3b8; padding: 2rem;">${escapeHtml(stat.pesan || 'Belum ada data butir pertanyaan Likert atau responden lengkap belum mencapai minimal 3.')}</td></tr>`;
                    return;
                }

                tbody.innerHTML = validitas.map((item, idx) => {
                    const isValid = (item.status || '').toLowerCase() === 'valid';
                    const statusBadge = isValid
                        ? '<span class="pill-badge pill-success">VALID</span>'
                        : '<span class="pill-badge pill-danger">DROP / Tidak Valid</span>';

                    return `
                        <tr>
                            <td><strong>#${item.urutan || (idx + 1)}</strong></td>
                            <td style="max-width: 320px;">${escapeHtml(item.teks_pertanyaan)}</td>
                            <td><span class="pill-badge pill-primary">${escapeHtml(item.kategori || '-')}</span></td>
                            <td><strong>${item.total_skor_butir ?? '-'}</strong></td>
                            <td><strong>${Number(item.r_hitung).toFixed(4)}</strong></td>
                            <td>${Number(item.r_tabel).toFixed(4)}</td>
                            <td style="font-size: 0.78rem; color: var(--bodytext);">${escapeHtml(item.keterangan || '-')}</td>
                            <td>${statusBadge}</td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                console.error('Error loadUjiStatistik:', err);
                if (tbody) {
                    tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: #ef4444; padding: 2rem;">Gagal memuat hasil uji statistik dari server.</td></tr>';
                }
            }
        }

        // =====================================================================
        // KELOLA PERIODE SURVEI
        // =====================================================================
        function autoSyncPeriodeMeta(nama) {
            const lower = (nama || '').toLowerCase();
            const semEl = document.getElementById('periodeSemester');
            if (semEl) {
                if (lower.includes('genap')) semEl.value = 'genap';
                else if (lower.includes('ganjil')) semEl.value = 'ganjil';
                else if (lower.includes('pendek')) semEl.value = 'pendek';
            }

            const taEl = document.getElementById('periodeTahunAkademik');
            const matchTa = (nama || '').match(/\b(20\d{2}\s*\/\s*20\d{2})\b/);
            if (taEl && matchTa) {
                taEl.value = matchTa[1].replace(/\s+/g, '');
            }
        }

        function formatDateOnly(val) {
            if (!val) return '-';
            return String(val).substring(0, 10);
        }

        async function loadPeriodeData() {
            const tbody = document.getElementById('periodeTbody');
            if (!tbody) return;

            try {
                const res = await fetch('/api/gjm/periode', {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                const list = json.data || [];

                if (list.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada periode survei terdaftar.</td></tr>';
                    return;
                }

                tbody.innerHTML = list.map((p, idx) => {
                    const statusRaw = (p.status || 'draft').toLowerCase();
                    let statusBadge = '<span class="pill-badge pill-secondary">DRAFT</span>';
                    if (statusRaw === 'aktif') {
                        statusBadge = '<span class="pill-badge pill-success">AKTIF</span>';
                    } else if (statusRaw === 'selesai') {
                        statusBadge = '<span class="pill-badge pill-primary">SELESAI</span>';
                    }

                    const semLabel = (p.semester || '-').charAt(0).toUpperCase() + (p.semester || '-').slice(1);

                    return `
                        <tr>
                            <td><strong>${idx + 1}</strong></td>
                            <td>
                                <strong style="color: var(--dark);">${escapeHtml(p.nama_periode)}</strong>
                                <div style="font-size: 0.75rem; color: var(--bodytext); margin-top: 2px;">${p.kuisioner_count ?? 0} Kuesioner terhubung</div>
                            </td>
                            <td>${escapeHtml(p.tahun_akademik)} &bull; ${escapeHtml(semLabel)}</td>
                            <td>${escapeHtml(formatDateOnly(p.tanggal_mulai))}</td>
                            <td>${escapeHtml(formatDateOnly(p.tanggal_selesai))}</td>
                            <td>${statusBadge}</td>
                            <td>
                                <select class="select-status" onchange="changePeriodeStatus(${p.id}, this.value)">
                                    <option value="aktif" ${statusRaw === 'aktif' ? 'selected' : ''}>🟢 Aktif</option>
                                    <option value="draft" ${statusRaw === 'draft' ? 'selected' : ''}>⚪ Draft</option>
                                    <option value="selesai" ${statusRaw === 'selesai' ? 'selected' : ''}>🔵 Selesai</option>
                                </select>
                            </td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                console.error('Error loadPeriodeData:', err);
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #ef4444; padding: 2rem;">Gagal memuat daftar periode survei.</td></tr>';
            }
        }

        async function handleSavePeriode(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitPeriode');
            btn.disabled = true;
            btn.innerHTML = '<span>Menyimpan...</span>';

            const payload = {
                nama_periode: document.getElementById('periodeNama').value.trim(),
                tahun_akademik: document.getElementById('periodeTahunAkademik').value.trim(),
                semester: document.getElementById('periodeSemester').value,
                tanggal_mulai: document.getElementById('periodeMulai').value,
                tanggal_selesai: document.getElementById('periodeSelesai').value,
                status: document.getElementById('periodeStatus').value,
            };

            try {
                const res = await fetch('/api/gjm/periode', {
                    method: 'POST',
                    headers: getApiHeaders(true),
                    body: JSON.stringify(payload)
                });
                const json = await res.json();

                if (res.ok) {
                    showToast('Periode survei berhasil disimpan!');
                    document.getElementById('formPeriodeSurvei').reset();
                    document.getElementById('periodeTahunAkademik').value = '2025/2026';
                    document.getElementById('periodeSemester').value = 'genap';
                    document.getElementById('periodeStatus').value = 'aktif';
                    loadPeriodeData();
                } else {
                    const errMsg = json.errors ? Object.values(json.errors).flat().join(' ') : (json.message || 'Gagal menyimpan periode.');
                    showToast('Gagal: ' + errMsg);
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan saat menyimpan periode.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg> <span>Simpan Periode</span>';
            }
        }

        async function changePeriodeStatus(id, newStatus) {
            try {
                const res = await fetch(`/api/gjm/periode/${id}`, {
                    method: 'PUT',
                    headers: getApiHeaders(true),
                    body: JSON.stringify({ status: newStatus })
                });

                if (res.ok) {
                    showToast(`Status periode berhasil diubah menjadi ${newStatus.toUpperCase()}.`);
                    loadPeriodeData();
                } else {
                    showToast('Gagal memperbarui status periode.');
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan.');
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            loadPertanyaanData();
            loadTindakLanjutGjm();
            loadDashboardGjm();
            loadPeriodeData();
        });
    </script>
</body>
</html>
