<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive BI Dashboard — Dekanat & Pimpinan FSTI ITK</title>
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
            <div class="brand-logo-icon">F</div>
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
            <li>
                <a href="#sectionSaran" class="nav-link-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <span>Masukan Sivitas</span>
                </a>
            </li>

            <div class="menu-heading" style="margin-top: 10px;">Portal & Tautan</div>
            <li>
                <a href="/gjm" class="nav-link-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                    <span>Panel GJM</span>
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
                    <span>Monitoring Mutu FSTI</span>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="content-wrapper" id="sectionOverview">
            
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-title">
                    <h2>Executive BI Dashboard — Mutu FSTI ITK</h2>
                    <p>Business Intelligence hasil survei kepuasan sivitas akademika FSTI untuk pengambilan keputusan strategis Dekanat.</p>
                </div>
            </div>

            <!-- KPI Metric Cards (TailwindAdmin Style) -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-content">
                        <p class="kpi-label">Indeks Kepuasan (CSI)</p>
                        <h3 class="kpi-value" id="kpiSkor">4.28 <span style="font-size: 0.95rem; color: #94a3b8; font-weight: 500;">/ 5.0</span></h3>
                        <span class="kpi-sub" style="color: var(--primary); font-weight: 700;" id="kpiKategori">SANGAT PUAS</span>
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
                        <h3 class="kpi-value" style="font-size: 1.25rem;" id="kpiTopProdi">Sistem Informasi</h3>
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
                </div>

                <div class="chart-card">
                    <div class="card-header-title">
                        <span>Perbandingan Skor Program Studi</span>
                        <span class="pill-badge pill-secondary">FSTI ITK</span>
                    </div>
                    <div class="chart-canvas-box">
                        <canvas id="chartBarProdi"></canvas>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Tindak Lanjut Table -->
            <div class="card-container" id="sectionRekomendasi">
                <div class="card-header-title">
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Usulan Rekomendasi Tindak Lanjut dari GJM</h3>
                        <p style="font-size: 0.82rem; color: var(--bodytext); margin-top: 2px;">
                            Pimpinan Dekanat dapat menyetujui, menjadwalkan, atau merevisi status rekomendasi berikut.
                        </p>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="tw-table">
                        <thead>
                            <tr>
                                <th>Judul Rekomendasi</th>
                                <th>Dimensi Mutu</th>
                                <th>Rencana Tindakan</th>
                                <th>Penanggung Jawab</th>
                                <th style="min-width: 175px;">Status Dekanat</th>
                                <th>Catatan Pimpinan</th>
                            </tr>
                        </thead>
                        <tbody id="tindakLanjutTbody">
                            <tr><td colspan="6" style="text-align: center; color: #94a3b8; padding: 2rem;">Memuat data rekomendasi...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Masukan & Aspirasi Mahasiswa -->
            <div class="card-container" id="sectionSaran">
                <div class="card-header-title">
                    <h3 style="font-size: 1.05rem; font-weight: 700; color: var(--dark);">Aspirasi & Saran Terbuka Sivitas (Blind / Anonim)</h3>
                </div>
                <div id="boxSaran">
                    <p style="color: #94a3b8; font-size: 0.85rem;">Memuat masukan responden...</p>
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

        async function loadDashboard() {
            try {
                const res = await fetch('/api/fakultas/dashboard');
                const data = await res.json();
                if (!data.data) return;

                const bi = data.data.ringkasan_bi;
                document.getElementById('kpiSkor').innerHTML = `${bi.indeks_kepuasan} <span style="font-size: 0.95rem; color: #94a3b8; font-weight: 500;">/ 5.0</span>`;
                document.getElementById('kpiKategori').innerText = bi.kategori_indeks;
                document.getElementById('kpiResponden').innerText = bi.total_responden;
                document.getElementById('kpiTindakLanjut').innerText = data.data.rekomendasi_tindak_lanjut.length;

                // Render Radar Chart Dimensi ServQual dengan warna TailwindAdmin (#5d87ff)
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

                // Render Bar Chart Prodi dengan Palet Warna TailwindAdmin
                const labelsPr = bi.capaian_per_prodi.map(p => p.nama_prodi);
                const skorPr = bi.capaian_per_prodi.map(p => p.rata_rata_skor);

                if (barChart) barChart.destroy();
                const ctxBar = document.getElementById('chartBarProdi').getContext('2d');
                barChart = new Chart(ctxBar, {
                    type: 'bar',
                    data: {
                        labels: labelsPr,
                        datasets: [{
                            label: 'Rata-rata Skor Prodi',
                            data: skorPr,
                            backgroundColor: ['#5d87ff', '#49beff', '#13deb9', '#f6b51e', '#8754ec', '#fa896b'],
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
                                ticks: { font: { family: 'Plus Jakarta Sans' } }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });

                // Render Tabel Tindak Lanjut dengan Pilihan Status Lengkap
                const tbody = document.getElementById('tindakLanjutTbody');
                if (data.data.rekomendasi_tindak_lanjut.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #94a3b8;">Belum ada usulan tindak lanjut dari GJM.</td></tr>';
                } else {
                    let rows = '';
                    data.data.rekomendasi_tindak_lanjut.forEach(tl => {
                        rows += `
                            <tr>
                                <td><strong>${escapeHtml(tl.judul_rekomendasi)}</strong></td>
                                <td><span class="pill-badge pill-primary">${escapeHtml(tl.kategori_indikator ? tl.kategori_indikator.nama_indikator : 'Umum')}</span></td>
                                <td style="max-width: 260px;">${escapeHtml(tl.rencana_tindakan)}</td>
                                <td><span style="font-weight: 600; color: var(--dark);">${escapeHtml(tl.penanggung_jawab || '-')}</span></td>
                                <td>
                                    <select class="select-status" onchange="changeStatusRekomendasi(${tl.id}, this.value)">
                                        <option value="direncanakan" ${tl.status === 'direncanakan' ? 'selected' : ''}>🔵 Direncanakan</option>
                                        <option value="dalam_proses" ${tl.status === 'dalam_proses' ? 'selected' : ''}>🟡 Dalam Proses</option>
                                        <option value="selesai" ${tl.status === 'selesai' ? 'selected' : ''}>🟢 Selesai</option>
                                        <option value="ditolak" ${tl.status === 'ditolak' ? 'selected' : ''}>🔴 Ditolak / Ditunda</option>
                                    </select>
                                </td>
                                <td>
                                    <span style="font-size: 0.8rem; color: var(--bodytext);">${escapeHtml(tl.catatan_fakultas || 'Belum ada catatan pimpinan')}</span>
                                </td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                }

                // Render Aspirasi & Saran Masuk
                const box = document.getElementById('boxSaran');
                if (bi.saran_terbaru.length === 0) {
                    box.innerHTML = '<p style="color: #94a3b8; font-size: 0.85rem;">Belum ada masukan tersimpan pada periode ini.</p>';
                } else {
                    let sHtml = '';
                    bi.saran_terbaru.forEach(s => {
                        sHtml += `
                            <div class="feedback-item">
                                <div class="feedback-text">"${escapeHtml(s.teks_jawaban)}"</div>
                                <div class="feedback-author">
                                    <span class="pill-badge pill-secondary">${escapeHtml(s.nama_prodi)}</span> • Responden Sivitas FSTI
                                </div>
                            </div>
                        `;
                    });
                    box.innerHTML = sHtml;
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
