<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GJM Panel — Gugus Jaminan Mutu FSTI ITK</title>
    <!-- Google Fonts: Plus Jakarta Sans (TailwindAdmin default) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
</head>
<body>

    <!-- ================= 1. SIDEBAR (TAILWINDADMIN DESIGN) ================= -->
    <aside class="sidebar">
        <a href="/gjm" class="sidebar-brand">
            <div class="brand-logo-icon">F</div>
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

            <div class="menu-heading" style="margin-top: 10px;">Portal & Tautan</div>
            <li>
                <a href="/fakultas" class="nav-link-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <span>Dashboard Fakultas</span>
                </a>
            </li>
            <li>
                <a href="/" class="nav-link-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                    <span>Portal Survei FSTI</span>
                </a>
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
                <button type="button" class="btn-back-link" onclick="handleBack()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <span>Kembali ke Portal</span>
                </button>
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

            <!-- ================= SECTION 1: KELOLA PERTANYAAN (CRUD) ================= -->
            <div id="sectionPertanyaan">
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="page-header-title">
                        <h2>Kelola Butir Pertanyaan</h2>
                        <p>Atur struktur instrumen butir pertanyaan survei kepuasan mahasiswa & dosen FSTI.</p>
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
                            <span class="kpi-sub">Skala kepuasan 1-4</span>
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
                            <select id="filterKategori" class="select-filter" onchange="handleFilterChange()">
                                <option value="all">Semua Dimensi Mutu</option>
                            </select>
                            <select id="filterTipe" class="select-filter" onchange="handleFilterChange()">
                                <option value="all">Semua Tipe Jawaban</option>
                                <option value="skala">Skala Likert (1-4)</option>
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

            <!-- ================= SECTION 2: USULAN REKOMENDASI DEKANAT ================= -->
            <div id="sectionRekomendasi" style="display: none;">
                
                <div class="page-header">
                    <div class="page-header-title">
                        <h2>Usulan Rekomendasi Dekanat</h2>
                        <p>Kirim rekomendasi tindak lanjut hasil evaluasi mutu kepada Pimpinan Dekanat FSTI.</p>
                    </div>
                </div>

                <div class="card-container" style="max-width: 800px;">
                    <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark); margin-bottom: 1.25rem;">
                        Buat Usulan Rekomendasi Tindak Lanjut
                    </h3>
                    
                    <form id="formAddRec" onsubmit="handleSaveRekomendasi(event)">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <label class="form-label">Judul Rekomendasi:</label>
                                <input type="text" id="recJudul" class="form-input" placeholder="cth: Pengadaan Lisensi Software Lab" required>
                            </div>
                            <div>
                                <label class="form-label">Unit Penanggung Jawab:</label>
                                <input type="text" id="recPj" class="form-input" placeholder="cth: Koordinator Lab Komputer FSTI" required>
                            </div>
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label class="form-label">Status Usulan Rekomendasi:</label>
                            <select id="recStatus" class="form-select">
                                <option value="direncanakan">🔵 Direncanakan (Usulan Baru)</option>
                                <option value="dalam_proses">🟡 Dalam Proses Pengerjaan</option>
                                <option value="selesai">🟢 Selesai Dilaksanakan</option>
                                <option value="ditolak">🔴 Ditolak / Ditunda</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label class="form-label">Uraian Temuan / Masalah Survei:</label>
                            <textarea id="recMasalah" class="form-textarea" rows="3" placeholder="Jelaskan temuan skor survei yang rendah atau masukan mahasiswa..." required></textarea>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label class="form-label">Rencana Tindakan Perbaikan:</label>
                            <textarea id="recTindakan" class="form-textarea" rows="3" placeholder="Uraikan langkah nyata dan target perbaikan yang diusulkan..." required></textarea>
                        </div>

                        <button type="submit" class="btn-primary-action">
                            <span>Kirim Rekomendasi ke Dekanat</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </button>
                    </form>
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
                                <option value="skala">Skala Likert (1 - 4)</option>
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
        let currentFilterKategori = 'all';
        let currentFilterTipe = 'all';
        let searchQuery = '';
        let pendingDeleteId = null;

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

        function handleBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '/';
            }
        }

        function openLogoutModal() {
            document.getElementById('modalLogout').style.display = 'flex';
        }

        function closeLogoutModal() {
            document.getElementById('modalLogout').style.display = 'none';
        }

        function executeLogout() {
            document.getElementById('logoutForm').submit();
        }

        function switchSection(sectionId) {
            const secQ = document.getElementById('sectionPertanyaan');
            const secR = document.getElementById('sectionRekomendasi');
            const btnQ = document.getElementById('btnMenuPertanyaan');
            const btnR = document.getElementById('btnMenuRekomendasi');

            if (sectionId === 'pertanyaan') {
                secQ.style.display = 'block';
                secR.style.display = 'none';
                btnQ.classList.add('active');
                btnR.classList.remove('active');
            } else if (sectionId === 'rekomendasi') {
                secQ.style.display = 'none';
                secR.style.display = 'block';
                btnQ.classList.remove('active');
                btnR.classList.add('active');
            }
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

            let optionsHtml = '<option value="all">Semua Dimensi Mutu</option>';
            let modalKatHtml = '<option value="">Pilih Kategori Mutu</option>';

            allKategori.forEach(k => {
                const name = k.nama_indikator || k.nama_kategori || ('Dimensi #' + k.id);
                optionsHtml += `<option value="${k.id}">${escapeHtml(name)}</option>`;
                modalKatHtml += `<option value="${k.id}">${escapeHtml(name)}</option>`;
            });

            filterKat.innerHTML = optionsHtml;
            inputKat.innerHTML = modalKatHtml;
        }

        function updateStats() {
            const total = allPertanyaan.length;
            const likert = allPertanyaan.filter(q => q.tipe_jawaban !== 'teks_esai').length;
            const esai = allPertanyaan.filter(q => q.tipe_jawaban === 'teks_esai').length;

            document.getElementById('statTotalQ').innerText = total;
            document.getElementById('statLikertQ').innerText = likert;
            document.getElementById('statEsaiQ').innerText = esai;
        }

        function handleSearchPertanyaan() {
            searchQuery = document.getElementById('inputSearch').value.toLowerCase().trim();
            renderPertanyaanList();
        }

        function handleFilterChange() {
            currentFilterKategori = document.getElementById('filterKategori').value;
            currentFilterTipe = document.getElementById('filterTipe').value;
            renderPertanyaanList();
        }

        function renderPertanyaanList() {
            const container = document.getElementById('questionsList');

            let filtered = allPertanyaan.filter(q => {
                const matchSearch = !searchQuery || q.teks_pertanyaan.toLowerCase().includes(searchQuery);
                const matchKat = currentFilterKategori === 'all' || q.kategori_indikator_id == currentFilterKategori;
                const isLikert = q.tipe_jawaban !== 'teks_esai';
                const matchTipe = currentFilterTipe === 'all' || 
                    (currentFilterTipe === 'skala' && isLikert) || 
                    (currentFilterTipe === 'teks_esai' && !isLikert);
                return matchSearch && matchKat && matchTipe;
            });

            // Sort by urutan
            filtered.sort((a, b) => (a.urutan || 0) - (b.urutan || 0));

            if (filtered.length === 0) {
                container.innerHTML = `<div class="empty-state">Tidak ada butir pertanyaan yang sesuai dengan kriteria filter.</div>`;
                return;
            }

            let html = '';
            filtered.forEach(q => {
                const isLikert = q.tipe_jawaban !== 'teks_esai';
                const tipeClass = isLikert ? 'pill-secondary' : 'pill-warning';
                const tipeLabel = isLikert ? 'Skala Likert (1-5)' : 'Esai Terbuka';
                const katName = q.kategori_indikator?.nama_indikator || q.kategori?.nama_kategori || 'Dimensi Mutu';

                html += `
                    <div class="q-item-card">
                        <div class="q-order-badge">#${q.urutan || q.id}</div>
                        <div class="q-info-col">
                            <div class="q-title-text">${escapeHtml(q.teks_pertanyaan)}</div>
                            <div class="q-badges-wrap">
                                <span class="pill-badge pill-primary">${escapeHtml(katName)}</span>
                                <span class="pill-badge ${tipeClass}">${tipeLabel}</span>
                                ${q.wajib_diisi ? '<span class="pill-badge pill-success">Wajib Diisi</span>' : '<span class="pill-badge" style="background:#f1f5f9;color:#64748b;">Opsional</span>'}
                            </div>
                        </div>
                        <div class="q-actions-col">
                            <button type="button" class="btn-icon-action" title="Geser ke Atas" onclick="moveOrder(${q.id}, 'up')">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="18 15 12 9 6 15"></polyline></svg>
                            </button>
                            <button type="button" class="btn-icon-action" title="Geser ke Bawah" onclick="moveOrder(${q.id}, 'down')">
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
            try {
                const res = await fetch('/api/gjm/pertanyaan/reorder', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, direction: direction })
                });

                if (res.ok) {
                    showToast('Urutan pertanyaan berhasil dipindahkan.');
                    loadPertanyaanData();
                } else {
                    showToast('Gagal memindahkan urutan.');
                }
            } catch (err) {
                console.error(err);
            }
        }

        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Butir Pertanyaan';
            document.getElementById('editPertanyaanId').value = '';
            document.getElementById('inputTeks').value = '';
            document.getElementById('inputKategori').value = allKategori[0]?.id || '';
            document.getElementById('inputTipe').value = 'skala';
            document.getElementById('inputUrutan').value = (allPertanyaan.length + 1);
            document.getElementById('inputWajib').value = '1';
            document.getElementById('modalPertanyaan').style.display = 'flex';
        }

        function openEditModal(id) {
            const q = allPertanyaan.find(item => item.id === id);
            if (!q) return;

            document.getElementById('modalTitle').innerText = 'Edit Butir Pertanyaan';
            document.getElementById('editPertanyaanId').value = q.id;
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
                kuisioner_id: 1,
                teks_pertanyaan: document.getElementById('inputTeks').value,
                kategori_indikator_id: parseInt(document.getElementById('inputKategori').value),
                tipe_jawaban: tipeJawaban,
                urutan: parseInt(document.getElementById('inputUrutan').value),
                wajib_diisi: document.getElementById('inputWajib').value === '1'
            };

            const url = editId ? `/api/gjm/pertanyaan/${editId}` : '/api/gjm/pertanyaan';
            const method = editId ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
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
                    method: 'DELETE'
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
        // REKOMENDASI TINDAK LANJUT DEKANAT
        // =====================================================================
        async function handleSaveRekomendasi(e) {
            e.preventDefault();
            const payload = {
                periode_survei_id: 1,
                kategori_indikator_id: 1,
                judul_rekomendasi: document.getElementById('recJudul').value,
                penanggung_jawab: document.getElementById('recPj').value,
                deskripsi_masalah: document.getElementById('recMasalah').value,
                rencana_tindakan: document.getElementById('recTindakan').value,
                status: document.getElementById('recStatus').value
            };

            try {
                const res = await fetch('/api/gjm/tindak-lanjut', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    showToast('Rekomendasi berhasil diajukan ke Dekanat FSTI!');
                    document.getElementById('formAddRec').reset();
                } else {
                    showToast('Gagal mengirim rekomendasi.');
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan.');
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            loadPertanyaanData();
        });
    </script>
</body>
</html>
