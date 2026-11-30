<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Survei Kepuasan FSTI - ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js for BI Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Survey App Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/survey-app.css') }}">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="brand-box">
            <div class="brand-logo" style="overflow: hidden; padding: 0; background: #1d4ed8;">
                <img src="{{ asset('images/logo-fsti.jpg') }}" alt="Logo FSTI ITK" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            </div>
            <div class="brand-text">
                <h1>Survei Kepuasan FSTI</h1>
                <p>Fakultas Sains dan Teknologi Informasi — ITK</p>
            </div>
        </div>
        <div class="user-nav">
            <div class="user-badge" id="userBadge">
                <span id="userName">Ahmad Daffa</span>
                <span class="user-role-tag" id="userRoleTag">Mahasiswa</span>
            </div>
        </div>
    </header>

    <!-- Actor / Role Switcher Bar -->
    <div class="actor-bar">
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="switchView('survey')" id="tabSurvey">
                📝 Formulir Survei
            </button>
            <button class="nav-tab" onclick="switchView('fakultas')" id="tabFakultas">
                📊 BI Dashboard (Fakultas)
            </button>
            <button class="nav-tab" onclick="switchView('gjm')" id="tabGjm">
                🛡️ Panel Mutu & Statistik (GJM)
            </button>
        </div>

        <div class="demo-selector">
            <span>Simulasi Login Akun:</span>
            <button class="btn-demo" onclick="loginAs('mahasiswa')">🎓 Mahasiswa (SI)</button>
            <button class="btn-demo" onclick="loginAs('fakultas')">🏛️ Dekanat / Pimpinan</button>
            <button class="btn-demo" onclick="loginAs('gjm')">🛡️ Admin GJM</button>
            <button class="btn-demo" onclick="loginAs('mitra')">🌐 Mitra (Tanpa Login)</button>
        </div>
    </div>

    <!-- Main Content -->
    <main>

        <!-- =============================================================== -->
        <!-- VIEW 1: FORMULIR SURVEI (RESPONDEN MAHASISWA & MITRA)           -->
        <!-- =============================================================== -->
        <section id="viewSurvey">
            <div class="hero-banner">
                <h2 id="surveyTitle">Survei Kepuasan Layanan Akademik & Fasilitas FSTI 2024/2025</h2>
                <p id="surveyDesc">
                    Bantu fakultas meningkatkan mutu pembelajaran, laboratorium, dan sarana prasarana. 
                    Jawaban Anda dijamin <strong>100% Anonim</strong> oleh sistem.
                </p>
                <div class="hero-tags">
                    <div class="hero-tag">🔒 Anonimitas Terjamin</div>
                    <div class="hero-tag" id="tagProdi">🎓 Prodi: Terdeteksi Otomatis (Sistem Informasi)</div>
                    <div class="hero-tag">⏱️ Estimasi: 3 Menit</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">📝 Butir Penilaian Instrumen Mutu</h3>
                    <span class="badge badge-info" id="badgeStatusIsi">Belum Mengisi</span>
                </div>

                <form id="surveyForm" onsubmit="handleSurveySubmit(event)">
                    <div id="surveyQuestionsContainer">
                        <p style="color: var(--text-muted); text-align: center; padding: 2rem;">Memuat daftar pertanyaan survei...</p>
                    </div>

                    <div style="text-align: right; margin-top: 2rem;">
                        <button type="submit" class="btn-primary" id="btnSubmitSurvey">
                            🚀 Kirim Jawaban Survei (Anonim)
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- =============================================================== -->
        <!-- VIEW 2: BI DASHBOARD (PIMPINAN FAKULTAS / DEKANAT)              -->
        <!-- =============================================================== -->
        <section id="viewFakultas" style="display: none;">
            <div class="hero-banner" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                <h2>Executive BI Dashboard — Kepuasan FSTI</h2>
                <p>
                    Pemantauan capaian kepuasan layanan dan sarana prasarana secara agregat per indikator mutu dan program studi.
                    Data tersaji murni berbasis Business Intelligence tanpa eksposur identitas personal mahasiswa.
                </p>
                <div class="hero-tags">
                    <div class="hero-tag">🏛️ Level: Dekanat & Manajemen FSTI</div>
                    <div class="hero-tag">📊 Mode: Read-Only Executive View</div>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-label">Indeks Kepuasan Keseluruhan</div>
                    <div class="kpi-value" id="kpiSkor">4.21 <span style="font-size: 1rem; color: var(--text-muted);">/ 5.0</span></div>
                    <div class="kpi-sub" style="color: var(--success); font-weight: 700;" id="kpiKategori">Sangat Baik / Sangat Puas</div>
                </div>
                <div class="kpi-card purple">
                    <div class="kpi-label">Total Responden Terverifikasi</div>
                    <div class="kpi-value" id="kpiResponden">20</div>
                    <div class="kpi-sub">Mahasiswa, Tendik & Mitra</div>
                </div>
                <div class="kpi-card green">
                    <div class="kpi-label">Program Studi Tertinggi</div>
                    <div class="kpi-value" style="font-size: 1.5rem;" id="kpiTopProdi">Sistem Informasi</div>
                    <div class="kpi-sub">Skor: 4.45 (Puas)</div>
                </div>
                <div class="kpi-card amber">
                    <div class="kpi-label">Rekomendasi Tindak Lanjut</div>
                    <div class="kpi-value" id="kpiTindakLanjut">1</div>
                    <div class="kpi-sub">Dalam Proses Eksekusi</div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="chart-grid">
                <div class="card">
                    <h3 class="card-title">📈 Capaian per Dimensi ServQual</h3>
                    <div style="height: 320px; position: relative;">
                        <canvas id="chartIndikator"></canvas>
                    </div>
                </div>
                <div class="card">
                    <h3 class="card-title">🏫 Perbandingan Skor per Program Studi</h3>
                    <div style="height: 320px; position: relative;">
                        <canvas id="chartProdi"></canvas>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Tindak Lanjut Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">📋 Rekomendasi Tindak Lanjut Manajemen</h3>
                </div>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Judul Rekomendasi</th>
                            <th>Indikator Terkait</th>
                            <th>Rencana Tindakan</th>
                            <th>Penanggung Jawab</th>
                            <th>Status Eksekusi</th>
                        </tr>
                    </thead>
                    <tbody id="tableTindakLanjutBody">
                        <tr>
                            <td colspan="5" style="text-align: center;">Memuat data rekomendasi...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Aspirasi Anonim Terbaru -->
            <div class="card">
                <h3 class="card-title">💬 Kritik & Saran Terbuka (Anonim)</h3>
                <div id="listSaranAnonim" style="margin-top: 1rem; display: flex; flex-direction: column; gap: 10px;">
                    <!-- Diisi via JS -->
                </div>
            </div>
        </section>

        <!-- =============================================================== -->
        <!-- VIEW 3: PANEL GUGUS JAMINAN MUTU (GJM)                          -->
        <!-- =============================================================== -->
        <section id="viewGjm" style="display: none;">
            <div class="hero-banner" style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                <h2>Panel Pengendali Mutu Survei (GJM FSTI)</h2>
                <p>
                    Kelola butir kuesioner, validasi statistik instrumen (Korelasi Pearson Product Moment & Cronbach's Alpha), 
                    serta rumuskan rekomendasi evaluasi perbaikan untuk manajemen fakultas.
                </p>
                <div class="hero-tags">
                    <div class="hero-tag">🛡️ Gugus Jaminan Mutu FSTI</div>
                </div>
            </div>

            <!-- Form Tambah Rekomendasi -->
            <div class="card">
                <h3 class="card-title" style="margin-bottom: 1rem;">✍️ Rumuskan Rekomendasi Tindak Lanjut Baru</h3>
                <form id="formRekomendasi" onsubmit="handleTindakLanjutSubmit(event)">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="font-size: 0.85rem; font-weight: 600;">Judul Rekomendasi:</label>
                            <input type="text" id="recJudul" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); margin-top: 4px;">
                        </div>
                        <div>
                            <label style="font-size: 0.85rem; font-weight: 600;">Penanggung Jawab:</label>
                            <input type="text" id="recPj" placeholder="cth: Pengelola Laboratorium FSTI" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); margin-top: 4px;">
                        </div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.85rem; font-weight: 600;">Deskripsi Masalah / Temuan Survei:</label>
                        <textarea id="recMasalah" rows="2" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); margin-top: 4px;"></textarea>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.85rem; font-weight: 600;">Usulan Rencana Tindakan:</label>
                        <textarea id="recTindakan" rows="2" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); margin-top: 4px;"></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Ajukan Rekomendasi ke Dekanat</button>
                </form>
            </div>
        </section>

    </main>

    <!-- Toast Notification -->
    <div id="toast">Notifikasi pesan</div>

    <script>
        // State Global
        let currentUser = {
            id: 3,
            nama_lengkap: 'Ahmad Daffa',
            nomor_induk: '10211003',
            role: { kode_role: 'mahasiswa', nama_role: 'Mahasiswa' },
            program_studi: { nama_prodi: 'Sistem Informasi' }
        };

        let currentKuisionerId = 1;
        let chartIndikatorInstance = null;
        let chartProdiInstance = null;

        // Switch Tab Antara Form Survei, Dashboard Fakultas, dan Panel GJM
        function switchView(viewName) {
            document.getElementById('viewSurvey').style.display = (viewName === 'survey') ? 'block' : 'none';
            document.getElementById('viewFakultas').style.display = (viewName === 'fakultas') ? 'block' : 'none';
            document.getElementById('viewGjm').style.display = (viewName === 'gjm') ? 'block' : 'none';

            document.getElementById('tabSurvey').classList.toggle('active', viewName === 'survey');
            document.getElementById('tabFakultas').classList.toggle('active', viewName === 'fakultas');
            document.getElementById('tabGjm').classList.toggle('active', viewName === 'gjm');

            if (viewName === 'fakultas') {
                loadBiDashboard();
            } else if (viewName === 'gjm') {
                loadStatistikGjm();
            }
        }

        // Simulasi Login Akun Cepat untuk kemudahan testing
        function loginAs(role) {
            if (role === 'mahasiswa') {
                currentUser = {
                    id: 3,
                    nama_lengkap: 'Ahmad Daffa',
                    nomor_induk: '10211003',
                    role: { kode_role: 'mahasiswa', nama_role: 'Mahasiswa' },
                    program_studi: { nama_prodi: 'Sistem Informasi' }
                };
                showToast('Login sebagai Mahasiswa (NIM: 10211003 - Sistem Informasi)');
            } else if (role === 'fakultas') {
                currentUser = {
                    id: 2,
                    nama_lengkap: 'Prof. Dekan FSTI',
                    nomor_induk: '197505052000031002',
                    role: { kode_role: 'fakultas', nama_role: 'Pimpinan Fakultas' },
                    program_studi: null
                };
                showToast('Login sebagai Pimpinan Fakultas / Dekanat FSTI');
                switchView('fakultas');
            } else if (role === 'gjm') {
                currentUser = {
                    id: 1,
                    nama_lengkap: 'Admin GJM FSTI',
                    nomor_induk: '198501012010121001',
                    role: { kode_role: 'gjm', nama_role: 'Gugus Jaminan Mutu' },
                    program_studi: null
                };
                showToast('Login sebagai Pengelola Mutu (GJM)');
                switchView('gjm');
            } else if (role === 'mitra') {
                currentUser = null;
                showToast('Mode Pengunjung / Mitra Eksternal (Tanpa Login)');
            }

            updateHeaderUser();
            loadSurveyForm();
        }

        function updateHeaderUser() {
            if (currentUser) {
                document.getElementById('userName').innerText = currentUser.nama_lengkap;
                document.getElementById('userRoleTag').innerText = currentUser.role.nama_role;
                document.getElementById('tagProdi').innerText = currentUser.program_studi 
                    ? `🎓 Prodi: Terdeteksi Otomatis (${currentUser.program_studi.nama_prodi})` 
                    : '🎓 Non-Mahasiswa';
            } else {
                document.getElementById('userName').innerText = 'Mitra / Tamu Eksternal';
                document.getElementById('userRoleTag').innerText = 'Mitra';
                document.getElementById('tagProdi').innerText = '🌐 Akses Mitra (Tanpa Login)';
            }
        }

        // Tampilkan Toast
        function showToast(msg) {
            const toast = document.getElementById('toast');
            toast.innerText = msg;
            toast.style.display = 'block';
            setTimeout(() => { toast.style.display = 'none'; }, 3500);
        }

        // =====================================================================
        // 1. LOAD SURVEI
        // =====================================================================
        async function loadSurveyForm() {
            try {
                // Ambil daftar kuisioner aktif
                const res = await fetch('/api/survei/aktif');
                const json = await res.json();
                
                if (json.data && json.data.length > 0) {
                    const k = json.data[0];
                    currentKuisionerId = k.id;
                    document.getElementById('surveyTitle').innerText = k.judul;
                    document.getElementById('surveyDesc').innerText = k.deskripsi || '';

                    // Ambil detail butir pertanyaan
                    const detailRes = await fetch(`/api/survei/detail/${k.slug}`);
                    const detailJson = await detailRes.json();
                    
                    if (detailJson.data) {
                        renderQuestions(detailJson.data.kategori_pertanyaan);
                        if (detailJson.data.sudah_mengisi) {
                            document.getElementById('badgeStatusIsi').innerText = 'Sudah Mengisi';
                            document.getElementById('badgeStatusIsi').className = 'badge badge-success';
                            document.getElementById('btnSubmitSurvey').disabled = true;
                            document.getElementById('btnSubmitSurvey').innerText = '✅ Anda Sudah Mengisi Periode Ini';
                        } else {
                            document.getElementById('badgeStatusIsi').innerText = 'Belum Mengisi';
                            document.getElementById('badgeStatusIsi').className = 'badge badge-warning';
                            document.getElementById('btnSubmitSurvey').disabled = false;
                            document.getElementById('btnSubmitSurvey').innerText = '🚀 Kirim Jawaban Survei (Anonim)';
                        }
                    }
                }
            } catch (err) {
                console.error(err);
            }
        }

        function renderQuestions(kategoriList) {
            const container = document.getElementById('surveyQuestionsContainer');
            if (!kategoriList || kategoriList.length === 0) {
                container.innerHTML = '<p style="text-align:center;">Tidak ada pertanyaan aktif.</p>';
                return;
            }

            let html = '';
            kategoriList.forEach((kat) => {
                html += `
                    <div class="section-category">
                        <div class="category-header">
                            <span>📌</span> ${kat.nama_kategori}
                        </div>
                `;

                kat.items.forEach((p) => {
                    if (p.tipe_jawaban === 'teks_esai') {
                        html += `
                            <div class="question-item">
                                <div class="question-text">${p.urutan}. ${p.teks_pertanyaan}</div>
                                <textarea name="jawaban_${p.id}" rows="3" placeholder="Tuliskan kritik dan saran Anda secara anonim di sini..." style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); font-size: 0.9rem;"></textarea>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="question-item">
                                <div class="question-text">${p.urutan}. ${p.teks_pertanyaan}</div>
                                <div class="likert-scale">
                                    <div class="likert-option">
                                        <input type="radio" id="q_${p.id}_1" name="jawaban_${p.id}" value="1" required>
                                        <label class="likert-label" for="q_${p.id}_1">
                                            <span class="score-num">1</span>
                                            Sangat Tidak Puas
                                        </label>
                                    </div>
                                    <div class="likert-option">
                                        <input type="radio" id="q_${p.id}_2" name="jawaban_${p.id}" value="2">
                                        <label class="likert-label" for="q_${p.id}_2">
                                            <span class="score-num">2</span>
                                            Tidak Puas
                                        </label>
                                    </div>
                                    <div class="likert-option">
                                        <input type="radio" id="q_${p.id}_3" name="jawaban_${p.id}" value="3">
                                        <label class="likert-label" for="q_${p.id}_3">
                                            <span class="score-num">3</span>
                                            Cukup / Netral
                                        </label>
                                    </div>
                                    <div class="likert-option">
                                        <input type="radio" id="q_${p.id}_4" name="jawaban_${p.id}" value="4">
                                        <label class="likert-label" for="q_${p.id}_4">
                                            <span class="score-num">4</span>
                                            Puas / Baik
                                        </label>
                                    </div>
                                    <div class="likert-option">
                                        <input type="radio" id="q_${p.id}_5" name="jawaban_${p.id}" value="5">
                                        <label class="likert-label" for="q_${p.id}_5">
                                            <span class="score-num">5</span>
                                            Sangat Puas
                                        </label>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                });

                html += `</div>`;
            });

            container.innerHTML = html;
        }

        async function handleSurveySubmit(e) {
            e.preventDefault();
            const form = document.getElementById('surveyForm');
            const formData = new FormData(form);

            const payloadJawaban = [];
            for (let [key, val] of formData.entries()) {
                if (key.startsWith('jawaban_')) {
                    const pId = parseInt(key.replace('jawaban_', ''));
                    if (val === '1' || val === '2' || val === '3' || val === '4' || val === '5') {
                        payloadJawaban.push({
                            pertanyaan_id: pId,
                            nilai_skor: parseInt(val),
                            teks_jawaban: null
                        });
                    } else {
                        payloadJawaban.push({
                            pertanyaan_id: pId,
                            nilai_skor: null,
                            teks_jawaban: val
                        });
                    }
                }
            }

            try {
                const res = await fetch(`/api/survei/${currentKuisionerId}/submit`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ jawaban: payloadJawaban })
                });
                const resJson = await res.json();

                if (res.ok) {
                    showToast('🎉 ' + resJson.message);
                    loadSurveyForm();
                } else {
                    showToast('⚠️ ' + (resJson.message || 'Gagal menyimpan jawaban.'));
                }
            } catch (err) {
                showToast('Error koneksi ke server.');
            }
        }

        // =====================================================================
        // 2. LOAD BI DASHBOARD (FAKULTAS)
        // =====================================================================
        async function loadBiDashboard() {
            try {
                const res = await fetch('/api/fakultas/dashboard');
                const json = await res.json();
                if (!json.data) return;

                const bi = json.data.ringkasan_bi;
                document.getElementById('kpiSkor').innerHTML = `${bi.indeks_kepuasan} <span style="font-size: 1rem; color: var(--text-muted);">/ 5.0</span>`;
                document.getElementById('kpiKategori').innerText = bi.kategori_indeks;
                document.getElementById('kpiResponden').innerText = bi.total_responden;
                document.getElementById('kpiTindakLanjut').innerText = json.data.rekomendasi_tindak_lanjut.length;

                // Render Chart Indikator (Radar / Bar)
                const labelsIndikator = bi.capaian_per_indikator.map(i => i.nama_indikator);
                const skorIndikator = bi.capaian_per_indikator.map(i => i.rata_rata_skor);

                if (chartIndikatorInstance) chartIndikatorInstance.destroy();
                const ctxIndikator = document.getElementById('chartIndikator').getContext('2d');
                chartIndikatorInstance = new Chart(ctxIndikator, {
                    type: 'radar',
                    data: {
                        labels: labelsIndikator,
                        datasets: [{
                            label: 'Rata-rata Skor Dimensi (Skala 5)',
                            data: skorIndikator,
                            backgroundColor: 'rgba(2, 132, 199, 0.25)',
                            borderColor: '#0284c7',
                            pointBackgroundColor: '#0284c7',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            r: {
                                min: 0,
                                max: 5,
                                ticks: { stepSize: 1 }
                            }
                        }
                    }
                });

                // Render Chart Prodi (Bar - 8 Program Studi FSTI)
                const labelsProdi = bi.capaian_per_prodi.map(p => p.nama_prodi);
                const skorProdi = bi.capaian_per_prodi.map(p => p.rata_rata_skor);

                if (chartProdiInstance) chartProdiInstance.destroy();
                const ctxProdi = document.getElementById('chartProdi').getContext('2d');
                chartProdiInstance = new Chart(ctxProdi, {
                    type: 'bar',
                    data: {
                        labels: labelsProdi,
                        datasets: [{
                            label: 'Capaian Skor Kepuasan Prodi',
                            data: skorProdi,
                            backgroundColor: ['#38bdf8', '#818cf8', '#34d399', '#fbbf24', '#f87171', '#c084fc', '#0ea5e9', '#10b981'],
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { min: 0, max: 5 },
                            x: { ticks: { autoSkip: false, maxRotation: 25, minRotation: 0 } }
                        }
                    }
                });

                // Render Rekomendasi Table
                const tbody = document.getElementById('tableTindakLanjutBody');
                if (json.data.rekomendasi_tindak_lanjut.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Belum ada rekomendasi.</td></tr>';
                } else {
                    let rows = '';
                    json.data.rekomendasi_tindak_lanjut.forEach(tl => {
                        rows += `
                            <tr>
                                <td><strong>${tl.judul_rekomendasi}</strong></td>
                                <td><span class="badge badge-info">${tl.kategori_indikator ? tl.kategori_indikator.nama_indikator : 'Umum'}</span></td>
                                <td>${tl.rencana_tindakan}</td>
                                <td>${tl.penanggung_jawab || '-'}</td>
                                <td><span class="badge badge-warning">${tl.status.replace('_', ' ').toUpperCase()}</span></td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rows;
                }

                // Render Saran Anonim
                const saranDiv = document.getElementById('listSaranAnonim');
                if (bi.saran_terbaru.length === 0) {
                    saranDiv.innerHTML = '<p style="color:var(--text-muted);">Belum ada saran masuk.</p>';
                } else {
                    let sHtml = '';
                    bi.saran_terbaru.forEach(s => {
                        sHtml += `
                            <div style="background: #f8fafc; border-left: 4px solid var(--primary); padding: 12px; border-radius: 6px;">
                                <div style="font-size: 0.9rem; color: var(--secondary);">"${s.teks_jawaban}"</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">— Mahasiswa (${s.nama_prodi}) • ${s.waktu_submit || ''}</div>
                            </div>
                        `;
                    });
                    saranDiv.innerHTML = sHtml;
                }

            } catch (err) {
                console.error(err);
            }
        }

        // =====================================================================
        // REKOMENDASI TINDAK LANJUT GJM
        // =====================================================================

        async function handleTindakLanjutSubmit(e) {
            e.preventDefault();
            const payload = {
                periode_survei_id: 1,
                kategori_indikator_id: 1,
                judul_rekomendasi: document.getElementById('recJudul').value,
                penanggung_jawab: document.getElementById('recPj').value,
                deskripsi_masalah: document.getElementById('recMasalah').value,
                rencana_tindakan: document.getElementById('recTindakan').value,
                status: 'direncanakan'
            };

            try {
                const res = await fetch('/api/gjm/tindak-lanjut', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                if (res.ok) {
                    showToast('✅ Rekomendasi berhasil diajukan ke Dekanat!');
                    document.getElementById('formRekomendasi').reset();
                }
            } catch (err) {
                showToast('Gagal mengirim rekomendasi.');
            }
        }

        // Jalankan saat pertama dibuka
        window.addEventListener('DOMContentLoaded', () => {
            loadSurveyForm();
        });
    </script>
</body>
</html>
