<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive BI Dashboard — Dekanat & Pimpinan FSTI ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <!-- Google Fonts: Plus Jakarta Sans (TailwindAdmin default) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- ================= 1. SIDEBAR (TAILWINDADMIN DESIGN) ================= -->
    <aside class="sidebar">
        <a href="/fakultas" class="sidebar-brand">
            <div class="brand-logo-icon" style="overflow: hidden; padding: 0; background: #1d4ed8;">
                <img src="{{ asset('images/logo-fsti.jpg') }}" alt="Logo FSTI ITK" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            </div>
            <div class="brand-text">
                <h1>FSTI Survei</h1>
                <p>Executive Dashboard</p>
            </div>
        </a>

        <!-- User Badge -->
        <div class="sidebar-user-card">
            <div class="user-avatar-circle">DK</div>
            <div class="user-details">
                <h4>Dekanat & Pimpinan</h4>
                <span class="role-pill">Admin Fakultas</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="sidebar-menu">
            <div class="menu-heading">Menu Utama</div>
            <li>
                <a href="#sectionOverview" class="nav-link-btn active">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <span>BI Dashboard</span>
                </a>
            </li>
            <li>
                <a href="#sectionRekomendasi" class="nav-link-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9 14l2 2 4-4"></path></svg>
                    <span>Tindak Lanjut Dekanat</span>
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
                <span style="font-size: 0.85rem; font-weight: 700; color: var(--dark);">Executive BI Dashboard — Dekanat FSTI</span>
            </div>
            <div class="topbar-right">
                <div class="badge-portal-status">
                    <span class="badge-dot"></span>
                    <span>Monitoring Mutu FSTI</span>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="content-wrapper" id="sectionOverview">
            
            <!-- Page Header -->
            <div class="page-header" style="flex-wrap: wrap; gap: 1rem;">
                <div class="page-header-title">
                    <h2>Executive BI Dashboard — Mutu FSTI ITK</h2>
                    <p>Business Intelligence hasil survei kepuasan sivitas akademika FSTI untuk pengambilan keputusan strategis Dekanat.</p>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <label for="filterRoleFakultas" style="font-size: 0.82rem; font-weight: 700; color: var(--dark);">Peran Responden:</label>
                    <select id="filterRoleFakultas" class="select-filter" onchange="loadDashboard()" style="min-width: 190px;">
                        <option value="">Semua Responden (4 Peran)</option>
                    </select>
                    <label for="filterProdiFakultas" style="font-size: 0.82rem; font-weight: 700; color: var(--dark);">Program Studi:</label>
                    <select id="filterProdiFakultas" class="select-filter" onchange="loadDashboard()" style="min-width: 220px;">
                        <option value="">Semua Program Studi (8 Prodi FSTI)</option>
                    </select>
                </div>
            </div>

            <!-- KPI Metric Cards (TailwindAdmin Style) -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-content">
                        <p class="kpi-label">Indeks Kepuasan (CSI)</p>
                        <h3 class="kpi-value" id="kpiSkor">0 <span style="font-size: 0.95rem; color: #94a3b8; font-weight: 500;">/ 5.0</span></h3>
                        <span class="kpi-sub" style="color: var(--primary); font-weight: 700;" id="kpiKategori">-</span>
                    </div>
                    <div class="kpi-icon-box kpi-icon-blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-content">
                        <p class="kpi-label">Total Responden</p>
                        <h3 class="kpi-value" id="kpiResponden">0</h3>
                        <span class="kpi-sub">Mahasiswa, Dosen & Tendik</span>
                    </div>
                    <div class="kpi-icon-box kpi-icon-mint">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-content">
                        <p class="kpi-label">Prodi Tertinggi</p>
                        <h3 class="kpi-value" style="font-size: 1.25rem;" id="kpiTopProdi">-</h3>
                        <span class="kpi-sub">Capaian skor terunggul</span>
                    </div>
                    <div class="kpi-icon-box kpi-icon-cyan">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-content">
                        <p class="kpi-label">Usulan Tindak Lanjut</p>
                        <h3 class="kpi-value" id="kpiTindakLanjut">0</h3>
                        <span class="kpi-sub">Rekomendasi dari GJM</span>
                    </div>
                    <div class="kpi-icon-box kpi-icon-yellow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9 14l2 2 4-4"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Charts Grid (TailwindAdmin Visuals) -->
            <div class="charts-grid">
                <div class="chart-card">
                    <div class="card-header-title">
                        <span>Capaian Dimensi Mutu (ServQual)</span>
                        <span class="pill-badge pill-primary">Skala 1 - 5</span>
                    </div>
                    <div class="chart-canvas-box">
                        <canvas id="chartRadarIndikator"></canvas>
                    </div>
                    <div id="narasiRadarIndikator" style="margin-top: 1rem; padding: 12px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; border-left: 3px solid var(--primary); font-size: 0.82rem; color: var(--bodytext); line-height: 1.55;">
                        <strong style="color: var(--dark); display: block; margin-bottom: 4px;">📝 Analisis Dimensi Mutu:</strong>
                        <span>Memuat analisis capaian dimensi ServQual...</span>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="card-header-title">
                        <span>Perbandingan Skor 8 Program Studi FSTI</span>
                        <span class="pill-badge pill-secondary" id="fakultasBarPillBadge">8 Prodi FSTI</span>
                    </div>
                    <div class="chart-canvas-box">
                        <canvas id="chartBarProdi"></canvas>
                    </div>
                    <div id="narasiBarProdi" style="margin-top: 1rem; padding: 12px 14px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; border-left: 3px solid var(--secondary); font-size: 0.82rem; color: var(--bodytext); line-height: 1.55;">
                        <strong style="color: var(--dark); display: block; margin-bottom: 4px;">📊 Analisis 8 Program Studi:</strong>
                        <span>Memuat analisis perbandingan 8 program studi FSTI...</span>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Tindak Lanjut Table -->
            <div class="card-container" id="sectionRekomendasi">
                <div class="card-header-title">
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Matriks Tindak Lanjut PIC & Siklus PPEPP / PDCA</h3>
                        <p style="font-size: 0.82rem; color: var(--bodytext); margin-top: 2px;">
                            Kelola penugasan PIC untuk perbaikan temuan maupun program peningkatan mutu berkelanjutan (continuous improvement).
                        </p>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="tw-table">
                        <thead>
                            <tr>
                                <th>Program / Temuan (GJM)</th>
                                <th>Jenis & Tahap PPEPP</th>
                                <th>Penanggung Jawab (PIC)</th>
                                <th>Rencana Tindakan & Target</th>
                                <th style="min-width: 175px;">Status Pelaksanaan</th>
                                <th style="text-align: center;">Aksi Penugasan</th>
                            </tr>
                        </thead>
                        <tbody id="tindakLanjutTbody">
                            <tr><td colspan="6" style="text-align: center; color: #94a3b8; padding: 2rem;">Memuat data rekomendasi...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- ================= MODAL LOGOUT ================= -->
    <div class="modal-overlay" id="modalLogout">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Konfirmasi Keluar</h3>
                <button type="button" class="btn-modal-close" onclick="closeLogoutModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </div>
                <p style="font-weight: 700; color: var(--dark); font-size: 0.95rem; margin-bottom: 6px;">Yakin ingin keluar dari sistem?</p>
                <p style="font-size: 0.82rem; color: var(--bodytext);">Sesi dashboard pimpinan Fakultas FSTI akan diakhiri.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeLogoutModal()">Batal</button>
                <button type="button" class="btn-primary-action" style="background: #ef4444;" onclick="executeLogout()">Ya, Keluar</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL TUGASKAN & TINDAK LANJUT DEKANAT ================= -->
    <div class="modal-overlay" id="modalTugaskan">
        <div class="modal-box" style="max-width: 580px;">
            <div class="modal-header">
                <h3>Penugasan PIC & Rencana Tindak Lanjut</h3>
                <button type="button" class="btn-modal-close" onclick="closeTugaskanModal()">&times;</button>
            </div>
            <form id="formTugaskan" onsubmit="handleSaveTugaskan(event)">
                <input type="hidden" id="tugaskanId">
                <div class="modal-body">
                    <div style="background: var(--bg); padding: 12px 14px; border-radius: 8px; margin-bottom: 1rem; border-left: 3px solid var(--primary);">
                        <p style="font-size: 0.78rem; color: var(--bodytext); font-weight: 700; text-transform: uppercase;">Temuan dari Tim GJM:</p>
                        <h4 id="tugaskanPreviewJudul" style="font-size: 0.95rem; font-weight: 700; color: var(--dark); margin: 4px 0;">-</h4>
                        <p id="tugaskanPreviewMasalah" style="font-size: 0.84rem; color: var(--bodytext); line-height: 1.4;">-</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label">Jenis Tindak Lanjut (PPEPP):</label>
                            <select id="tugaskanJenis" class="form-select">
                                <option value="perbaikan">🔧 Perbaikan / Korektif</option>
                                <option value="peningkatan_berkelanjutan">🚀 Peningkatan Mutu Berkelanjutan</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Tahap Siklus PPEPP:</label>
                            <select id="tugaskanTahap" class="form-select">
                                <option value="penetapan">Penetapan (Plan)</option>
                                <option value="pelaksanaan">Pelaksanaan (Do)</option>
                                <option value="evaluasi">Evaluasi (Check)</option>
                                <option value="pengendalian">Pengendalian (Act)</option>
                                <option value="peningkatan">Peningkatan Berkelanjutan</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label">Penanggung Jawab (PIC) Ditunjuk: <span style="color: red;">*</span></label>
                            <input type="text" id="tugaskanPj" class="form-input" placeholder="cth: Koordinator Lab Komputer FSTI / Kaprodi SI" required>
                        </div>
                        <div>
                            <label class="form-label">Target Penyelesaian (3-Bulanan):</label>
                            <input type="date" id="tugaskanTarget" class="form-input">
                        </div>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label class="form-label">Rencana Tindakan Dekanat: <span style="color: red;">*</span></label>
                        <textarea id="tugaskanTindakan" class="form-textarea" rows="3" placeholder="Uraikan tindakan perbaikan atau peningkatan mutu berkelanjutan yang harus dieksekusi..." required></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 1rem;">
                        <div>
                            <label class="form-label">Status Pelaksanaan Dekanat:</label>
                            <select id="tugaskanStatus" class="form-select">
                                <option value="direncanakan">🔵 Direncanakan (Baru Ditugaskan)</option>
                                <option value="dalam_proses">🟡 Dalam Proses Pengerjaan</option>
                                <option value="selesai">🟢 Selesai Dilaksanakan</option>
                                <option value="ditolak">🔴 Ditolak / Ditunda</option>
                            </select>
                        </div>
                        <div style="display: flex; align-items: flex-end; padding-bottom: 6px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.82rem; font-weight: 600; color: var(--dark); cursor: pointer;">
                                <input type="checkbox" id="tugaskanPublikasi" checked style="width: 16px; height: 16px;">
                                <span>Tampilkan di Transparansi Sivitas</span>
                            </label>
                        </div>
                    </div>

                    <div style="margin-bottom: 0.5rem;">
                        <label class="form-label">Catatan Tambahan Pimpinan:</label>
                        <textarea id="tugaskanCatatan" class="form-textarea" rows="2" placeholder="Catatan khusus pimpinan atau tenggat waktu penyelesaian..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" onclick="closeTugaskanModal()">Batal</button>
                    <button type="submit" class="btn-primary-action" id="btnSubmitTugaskan">Simpan Penugasan</button>
                </div>
            </form>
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
        let radarChart = null;
        let barChart = null;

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

        let allTindakLanjutFakultas = [];
        let prodiFilterInitialized = false;
        let roleFilterInitialized = false;

        async function loadDashboard() {
            try {
                const prodiSelect = document.getElementById('filterProdiFakultas');
                const roleSelect = document.getElementById('filterRoleFakultas');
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

                if (!prodiFilterInitialized && prodiSelect && Array.isArray(data.data.program_studi)) {
                    const prevVal = prodiSelect.value;
                    prodiSelect.innerHTML = '<option value="">Semua Program Studi (8 Prodi FSTI)</option>' +
                        data.data.program_studi.map(p => `<option value="${p.id}">${escapeHtml(p.nama_prodi)}</option>`).join('');
                    if (prevVal) prodiSelect.value = prevVal;
                    prodiFilterInitialized = true;
                }

                if (!roleFilterInitialized && roleSelect && Array.isArray(data.data.roles_responden)) {
                    const prevRole = roleSelect.value;
                    roleSelect.innerHTML = '<option value="">Semua Responden (4 Peran)</option>' +
                        data.data.roles_responden.map(r => `<option value="${r.id}">${escapeHtml(r.nama_role)}</option>`).join('');
                    if (prevRole) roleSelect.value = prevRole;
                    roleFilterInitialized = true;
                }

                const bi = data.data.ringkasan_bi;
                const barBadge = document.getElementById('fakultasBarPillBadge');
                if (barBadge) {
                    const parts = [];
                    if (bi.filter_program_studi_nama) parts.push(bi.filter_program_studi_nama);
                    if (bi.filter_role_nama) parts.push(bi.filter_role_nama);
                    barBadge.innerText = parts.length > 0 ? `Filter: ${parts.join(' • ')}` : '8 Prodi FSTI';
                }
                document.getElementById('kpiSkor').innerHTML = `${bi.indeks_kepuasan} <span style="font-size: 0.95rem; color: #94a3b8; font-weight: 500;">/ 5.0</span>`;
                document.getElementById('kpiKategori').innerText = bi.kategori_indeks;
                document.getElementById('kpiResponden').innerText = bi.total_responden;
                document.getElementById('kpiTindakLanjut').innerText = data.data.rekomendasi_tindak_lanjut.length;

                const prodiAktifList = (bi.capaian_per_prodi || []).filter(p => p.total_responden > 0);
                const topProdiObj = prodiAktifList.length > 0
                    ? [...prodiAktifList].sort((a, b) => b.rata_rata_skor - a.rata_rata_skor)[0]
                    : null;
                document.getElementById('kpiTopProdi').innerText = bi.prodi_tertinggi && bi.prodi_tertinggi !== '-'
                    ? bi.prodi_tertinggi
                    : (topProdiObj ? topProdiObj.nama_prodi : '-');

                // Render Radar Chart Dimensi ServQual
                const labelsInd = bi.capaian_per_indikator.map(i => i.nama_indikator);
                const skorInd = bi.capaian_per_indikator.map(i => i.rata_rata_skor);

                if (radarChart) radarChart.destroy();
                const ctxRadar = document.getElementById('chartRadarIndikator').getContext('2d');
                radarChart = new Chart(ctxRadar, {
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

                const narasiRadarEl = document.getElementById('narasiRadarIndikator');
                if (narasiRadarEl) {
                    const teksInd = bi.analisis_naratif?.indikator || buildClientNarasiIndikator(bi);
                    narasiRadarEl.innerHTML = `<strong style="color: var(--dark); display: block; margin-bottom: 4px;">📝 Analisis Dimensi Mutu ServQual:</strong><span>${escapeHtml(teksInd)}</span>`;
                }

                // Render Bar Chart 8 Program Studi FSTI
                const prodiData = bi.capaian_per_prodi || [];
                const labelsPr = prodiData.map(p => p.nama_prodi);
                const skorPr = prodiData.map(p => p.rata_rata_skor);
                const prodiColors = ['#5d87ff', '#49beff', '#13deb9', '#f6b51e', '#8754ec', '#fa896b', '#0ea5e9', '#10b981'];

                if (barChart) barChart.destroy();
                const ctxBar = document.getElementById('chartBarProdi').getContext('2d');
                barChart = new Chart(ctxBar, {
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

                const narasiBarEl = document.getElementById('narasiBarProdi');
                if (narasiBarEl) {
                    const teksBar = bi.analisis_naratif?.prodi || buildClientNarasiProdi(prodiData);
                    narasiBarEl.innerHTML = `<strong style="color: var(--dark); display: block; margin-bottom: 4px;">📊 Analisis Perbandingan 8 Program Studi FSTI:</strong><span>${escapeHtml(teksBar)}</span>`;
                }

                // Render Tabel Tindak Lanjut: PIC dan Tindakan diisi oleh Admin FSTI
                allTindakLanjutFakultas = data.data.rekomendasi_tindak_lanjut;
                const tbody = document.getElementById('tindakLanjutTbody');
                if (allTindakLanjutFakultas.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada usulan temuan dari GJM.</td></tr>';
                } else {
                    let rows = '';
                    allTindakLanjutFakultas.forEach(tl => {
                        const isCI = tl.jenis_tindak_lanjut === 'peningkatan_berkelanjutan';
                        const jenisBadge = isCI
                            ? '<span class="pill-badge" style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;">🚀 Peningkatan Berkelanjutan</span>'
                            : '<span class="pill-badge" style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;">🔧 Perbaikan / Korektif</span>';
                        const tahapLabel = formatTahapPpepp(tl.tahap_ppepp);
                        const prodiText = tl.program_studi ? tl.program_studi.nama_prodi : 'Seluruh FSTI';

                        const hasPj = tl.penanggung_jawab && tl.penanggung_jawab.trim() !== '';
                        const pjBadge = hasPj 
                            ? `<span style="font-weight: 700; color: var(--dark);">${escapeHtml(tl.penanggung_jawab)}</span>`
                            : `<span class="pill-badge pill-secondary" style="background: #fee2e2; color: #b91c1c; font-size: 0.75rem;">⚠️ Belum Ditunjuk</span>`;

                        const hasTindakan = tl.rencana_tindakan && tl.rencana_tindakan.trim() !== '' && tl.rencana_tindakan !== '-';
                        const targetHtml = tl.target_selesai ? `<div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">📅 Target: <strong>${escapeHtml(tl.target_selesai)}</strong></div>` : '';
                        const tindakanHtml = hasTindakan
                            ? `<div style="max-width: 250px; font-size: 0.85rem; color: var(--dark);">${escapeHtml(tl.rencana_tindakan)}</div>${targetHtml}`
                            : `<span style="color: #94a3b8; font-style: italic; font-size: 0.8rem;">(Belum dirumuskan Admin FSTI)</span>${targetHtml}`;

                        rows += `
                            <tr>
                                <td style="max-width: 240px;">
                                    <strong>${escapeHtml(tl.judul_rekomendasi)}</strong>
                                    <div style="font-size: 0.75rem; color: var(--primary); font-weight: 600; margin-top: 2px;">${escapeHtml(tl.kategori_indikator ? tl.kategori_indikator.nama_indikator : 'Umum')} • ${escapeHtml(prodiText)}</div>
                                    <div style="font-size: 0.78rem; color: var(--bodytext); margin-top: 3px; line-height: 1.35;">"${escapeHtml(tl.deskripsi_masalah)}"</div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                        ${jenisBadge}
                                        <span class="pill-badge pill-primary" style="font-size: 0.7rem;">${escapeHtml(tahapLabel)}</span>
                                    </div>
                                </td>
                                <td>${pjBadge}</td>
                                <td>${tindakanHtml}</td>
                                <td>
                                    <select class="select-status" onchange="changeStatusRekomendasi(${tl.id}, this.value)">
                                        <option value="direncanakan" ${tl.status === 'direncanakan' ? 'selected' : ''}>🔵 Direncanakan</option>
                                        <option value="dalam_proses" ${tl.status === 'dalam_proses' ? 'selected' : ''}>🟡 Dalam Proses</option>
                                        <option value="selesai" ${tl.status === 'selesai' ? 'selected' : ''}>🟢 Selesai</option>
                                        <option value="ditolak" ${tl.status === 'ditolak' ? 'selected' : ''}>🔴 Ditolak / Ditunda</option>
                                    </select>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <button type="button" class="btn-primary-action" style="padding: 6px 12px; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 4px;" onclick="openTugaskanModal(${tl.id})">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        <span>Tugaskan PIC</span>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                }
            } catch (e) {
                console.error(e);
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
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

        // =====================================================================
        // PENUGASAN PIC & TINDAK LANJUT DEKANAT
        // =====================================================================
        function openTugaskanModal(id) {
            const tl = allTindakLanjutFakultas.find(item => item.id === id);
            if (!tl) return;

            document.getElementById('tugaskanId').value = tl.id;
            document.getElementById('tugaskanPreviewJudul').innerText = tl.judul_rekomendasi;
            document.getElementById('tugaskanPreviewMasalah').innerText = tl.deskripsi_masalah;
            document.getElementById('tugaskanJenis').value = tl.jenis_tindak_lanjut || 'perbaikan';
            document.getElementById('tugaskanTahap').value = tl.tahap_ppepp || 'evaluasi';
            document.getElementById('tugaskanPj').value = tl.penanggung_jawab || '';
            document.getElementById('tugaskanTarget').value = tl.target_selesai ? tl.target_selesai.substring(0, 10) : '';
            document.getElementById('tugaskanTindakan').value = (tl.rencana_tindakan && tl.rencana_tindakan !== '-') ? tl.rencana_tindakan : '';
            document.getElementById('tugaskanStatus').value = tl.status || 'direncanakan';
            document.getElementById('tugaskanCatatan').value = tl.catatan_fakultas || '';
            document.getElementById('tugaskanPublikasi').checked = tl.publikasikan_ke_sivitas !== false;

            document.getElementById('modalTugaskan').style.display = 'flex';
        }

        function closeTugaskanModal() {
            document.getElementById('modalTugaskan').style.display = 'none';
        }

        async function handleSaveTugaskan(e) {
            e.preventDefault();
            const id = document.getElementById('tugaskanId').value;
            const btn = document.getElementById('btnSubmitTugaskan');
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            const targetVal = document.getElementById('tugaskanTarget').value;
            const payload = {
                jenis_tindak_lanjut: document.getElementById('tugaskanJenis').value,
                tahap_ppepp: document.getElementById('tugaskanTahap').value,
                penanggung_jawab: document.getElementById('tugaskanPj').value,
                target_selesai: targetVal || null,
                rencana_tindakan: document.getElementById('tugaskanTindakan').value,
                status: document.getElementById('tugaskanStatus').value,
                catatan_fakultas: document.getElementById('tugaskanCatatan').value,
                publikasikan_ke_sivitas: document.getElementById('tugaskanPublikasi').checked,
            };

            try {
                const res = await fetch(`/api/fakultas/tindak-lanjut/${id}/status`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    showToast('Penugasan PIC & Rencana Tindakan berhasil disimpan dan diteruskan ke GJM!');
                    closeTugaskanModal();
                    loadDashboard();
                } else {
                    const err = await res.json();
                    showToast('Gagal: ' + (err.message || 'Periksa input penugasan.'));
                }
            } catch (err) {
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Simpan Penugasan';
            }
        }

        async function changeStatusRekomendasi(id, newStatus) {
            try {
                const res = await fetch(`/api/fakultas/tindak-lanjut/${id}/status`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        status: newStatus,
                        catatan_fakultas: `Status disesuaikan menjadi ${newStatus.toUpperCase()} oleh Dekanat FSTI.`
                    })
                });

                if (res.ok) {
                    showToast(`Status rekomendasi diperbarui: ${newStatus.toUpperCase()}`);
                    loadDashboard();
                } else {
                    showToast('Gagal memperbarui status rekomendasi.');
                }
            } catch (e) {
                showToast('Kesalahan koneksi saat mengubah status.');
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            loadDashboard();
        });
    </script>
</body>
</html>
