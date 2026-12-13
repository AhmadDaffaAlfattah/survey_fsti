<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Survei Kepuasan — FSTI ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
    <!-- Survey Responden Dedicated Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/survey-responden.css') }}">
</head>
<body class="survey-page">

    <!-- ================= TOPBAR (FULL WIDTH, CLEAN & MODERN) ================= -->
    <header class="survey-topbar">
        <div class="survey-topbar-left">
            <div class="survey-brand">
                <div class="brand-logo-icon" style="overflow: hidden; padding: 0; background: #1d4ed8;">
                    <img src="{{ asset('images/logo-fsti.jpg') }}" alt="Logo FSTI ITK" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
                <div class="brand-title-box">
                    <h1>Portal Kuesioner FSTI</h1>
                    <p>Survei Kepuasan Sivitas Akademika</p>
                </div>
            </div>
        </div>
        <div class="survey-topbar-right">
            <div class="user-profile-badge">
                <div class="avatar-circle" id="avatarInitial">M</div>
                <div class="user-text-box">
                    <div class="user-text-name" id="displayNama">Memuat pengguna...</div>
                    <div class="user-text-role" id="displayRole">Responden</div>
                </div>
            </div>
            <button type="button" class="btn-topbar-logout" onclick="openLogoutModal()" style="background: #ef4444; color: #ffffff; border-color: #ef4444;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>Keluar Sistem</span>
            </button>
        </div>
    </header>

    <!-- ================= MAIN CONTENT (CENTERED KUESIONER) ================= -->
    <main class="survey-main-container">
        
        <!-- Info Banner Card -->
        <div class="banner-card">
            <h2 id="surveyBannerTitle">Kuesioner Kepuasan Layanan &amp; Sarpras FSTI</h2>
            <p id="surveyBannerDesc">
                Terima kasih atas kesediaan Anda meluangkan waktu demi penjaminan mutu FSTI ITK.
                Seluruh butir pertanyaan ditampilkan <strong>langsung dalam satu tampilan</strong> tanpa perpindahan tab.
                Sistem otomatis mendeteksi peran serta program studi dari akun Anda, dan jawaban disimpan secara <strong>blind / anonim</strong> (terpisah dari identitas Anda) sehingga kerahasiaan pengisi terjamin penuh.
            </p>
            <div class="tag-pills-row" style="justify-content: space-between; align-items: center;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <span class="pill-badge pill-success">🔒 Kerahasiaan Terjamin (Blind Survey)</span>
                    <span class="pill-badge pill-secondary" id="tagRoleAuto">👤 Peran: Mendeteksi...</span>
                    <span class="pill-badge pill-primary" id="tagProdiAuto">🎓 Prodi: Mendeteksi...</span>
                </div>
                <a href="#sectionTransparansi" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 50px; font-size: 0.78rem; font-weight: 700; text-decoration: none;">
                    <span>📋 Transparansi Tindak Lanjut 3-Bulanan</span>
                </a>
            </div>
        </div>

        <!-- Progres Pengisian (Satu Tampilan Penuh) -->
        <div id="surveyProgressCard" style="display: none; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; margin-bottom: 1.5rem; box-shadow: 0 2px 6px rgba(0,0,0,0.03); position: sticky; top: 80px; z-index: 40;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 8px; flex-wrap: wrap;">
                <span style="font-size: 0.84rem; font-weight: 700; color: #1e293b;">📝 Progres Pengisian Kuesioner (Seluruh Butir)</span>
                <span id="surveyProgressText" style="font-size: 0.82rem; font-weight: 700; color: #2563eb;">0 / 0 butir terjawab</span>
            </div>
            <div style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                <div id="surveyProgressBar" style="width: 0%; height: 100%; background: linear-gradient(90deg, #2563eb, #10b981); transition: width 0.25s ease;"></div>
            </div>
        </div>

        <!-- Form Kuesioner -->
        <form id="formKuesioner" onsubmit="submitJawaban(event)">
            <div id="pertanyaanList">
                <div class="question-card" style="text-align: center; color: var(--bodytext); padding: 3rem;">
                    Memuat daftar instrumen butir pertanyaan survei...
                </div>
            </div>

            <div id="submitContainer">
                <button type="submit" class="btn-submit-action" id="btnKirim">
                    <span>Kirim Jawaban Survei</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                </button>
            </div>
        </form>

        <!-- Transparansi Status Tindak Lanjut Survei 3-Bulanan (PPEPP / PDCA) -->
        <section id="sectionTransparansi" style="margin-top: 2.5rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 1.75rem 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; border-radius: 999px; font-size: 0.72rem; font-weight: 700; margin-bottom: 8px;">
                        <span>🔄 Siklus Penjaminan Mutu PPEPP / PDCA (3-Bulanan)</span>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 800; color: #1e293b; margin: 0 0 4px;">Transparansi Tindak Lanjut Hasil Survei FSTI</h3>
                    <p style="font-size: 0.85rem; color: #64748b; margin: 0;">
                        Pantau penanggung jawab (PIC), rencana perbaikan, serta program peningkatan mutu berkelanjutan dari hasil survei sivitas akademika.
                    </p>
                </div>
                <select id="filterTransparansiJenis" onchange="renderTransparansiList()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; color: #1e293b; background: #ffffff; cursor: pointer;">
                    <option value="all">Semua Program Tindak Lanjut</option>
                    <option value="perbaikan">🔧 Perbaikan / Korektif</option>
                    <option value="peningkatan_berkelanjutan">🚀 Peningkatan Berkelanjutan</option>
                </select>
            </div>

            <!-- Ringkasan Statistik Tindak Lanjut -->
            <div id="transparansiStats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; margin-bottom: 1.25rem;"></div>

            <!-- Daftar Kartu Tindak Lanjut -->
            <div id="transparansiList" style="display: flex; flex-direction: column; gap: 12px;">
                <p style="color: #94a3b8; font-size: 0.85rem; text-align: center; padding: 1.5rem;">Memuat status tindak lanjut 3-bulanan...</p>
            </div>
        </section>

    </main>

    <!-- ================= MODAL LOGOUT ================= -->
    <div class="modal-overlay" id="modalLogout">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Konfirmasi Keluar</h3>
                <button type="button" class="btn-modal-close" onclick="closeLogoutModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </div>
                <p style="font-weight: 700; color: #1e293b; font-size: 0.95rem; margin-bottom: 6px;">Yakin ingin keluar dari sistem?</p>
                <p style="font-size: 0.82rem; color: #64748b;">Pastikan lembar kuesioner Anda telah terkirim sebelum meninggalkan sesi.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeLogoutModal()">Batal</button>
                <button type="button" class="btn-modal-danger" onclick="executeLogout()">Ya, Keluar</button>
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
        let currentKuisionerId = 1;
        let userData = null;
        let totalRenderedQuestions = 0;
        let allTransparansiItems = [];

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
            }, 3500);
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

        async function checkAuth() {
            try {
                const res = await fetch('/api/auth/me');
                if (res.ok) {
                    const json = await res.json();
                    userData = json.data.user;
                    updateUserView();
                } else {
                    const local = localStorage.getItem('fsti_user');
                    if (local) {
                        userData = JSON.parse(local);
                        updateUserView();
                    }
                }
            } catch (e) {
                console.error(e);
            }
        }

        function updateUserView() {
            if (!userData) return;
            document.getElementById('displayNama').innerText = userData.nama_lengkap;

            const prodiObj = userData.program_studi || userData.programStudi;
            const roleLabel = userData.role ? userData.role.nama_role.replace(/\s*FSTI$/i, '') : 'Responden';
            const prodiName = prodiObj ? prodiObj.nama_prodi : 'FSTI ITK';

            document.getElementById('displayRole').innerText = prodiObj
                ? `${roleLabel} • ${prodiName}`
                : (userData.role ? userData.role.nama_role : 'Responden');

            const initial = userData.nama_lengkap ? userData.nama_lengkap.trim().charAt(0).toUpperCase() : 'M';
            const avatarEl = document.getElementById('avatarInitial');
            if (avatarEl) avatarEl.innerText = initial;

            const roleTag = document.getElementById('tagRoleAuto');
            if (roleTag) {
                roleTag.innerText = `👤 Peran: ${userData.role ? userData.role.nama_role : 'Responden'}`;
            }
            document.getElementById('tagProdiAuto').innerText = `🎓 Prodi: ${prodiObj ? prodiName : 'Lintas Prodi / Umum'}`;
        }

        async function loadQuestions() {
            try {
                const uId = userData ? `?user_id=${userData.id}` : '';
                const res = await fetch(`/api/survei/aktif${uId}`);
                const data = await res.json();

                if (data.data && data.data.length > 0) {
                    const kuisioner = data.data[0];
                    currentKuisionerId = kuisioner.id;

                    const titleEl = document.getElementById('surveyBannerTitle');
                    const descEl = document.getElementById('surveyBannerDesc');
                    if (titleEl && kuisioner.judul) titleEl.innerText = kuisioner.judul;
                    if (descEl && kuisioner.deskripsi) {
                        descEl.innerHTML = `${escapeHtml(kuisioner.deskripsi)} Seluruh butir pertanyaan disusun khusus untuk peran <strong>${escapeHtml(kuisioner.target_role || 'Anda')}</strong> dan disimpan secara <strong>blind / anonim</strong>.`;
                    }

                    const detailRes = await fetch(`/api/survei/detail/${kuisioner.slug}${uId}`);
                    const detail = await detailRes.json();

                    if (detail.data) {
                        if (detail.data.sudah_mengisi) {
                            document.getElementById('pertanyaanList').innerHTML = `
                                <div class="question-card" style="text-align: center; padding: 3rem 1.5rem;">
                                    <div style="width: 56px; height: 56px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </div>
                                    <h3 style="font-size: 1.25rem; color: #1e293b; margin-bottom: 0.5rem; font-weight: 800;">Terima Kasih! Anda Sudah Mengisi Kuesioner Ini</h3>
                                    <p style="color: #64748b; font-size: 0.9rem; max-width: 520px; margin: 0 auto 1rem; line-height: 1.55;">
                                        Partisipasi Anda pada periode aktif ini telah berhasil tersimpan secara anonim dalam sistem penjaminan mutu FSTI ITK. Anda dapat memantau progres tindak lanjut 3-bulanan pada bagian di bawah ini.
                                    </p>
                                </div>
                            `;
                            document.getElementById('submitContainer').style.display = 'none';
                            const progCard = document.getElementById('surveyProgressCard');
                            if (progCard) progCard.style.display = 'none';
                            return;
                        }

                        if (detail.data.kategori_pertanyaan && detail.data.kategori_pertanyaan.length > 0) {
                            renderQuestions(detail.data.kategori_pertanyaan);
                            return;
                        }
                    }
                }

                document.getElementById('pertanyaanList').innerHTML = '<div class="question-card" style="text-align:center; color:#94a3b8; padding:2rem;">Belum ada kuesioner atau butir pertanyaan aktif khusus untuk peran Anda pada periode ini.</div>';
                document.getElementById('submitContainer').style.display = 'none';
            } catch (e) {
                console.error(e);
                document.getElementById('pertanyaanList').innerHTML = '<div class="question-card" style="text-align:center; color:#ef4444; padding:2rem;">Gagal memuat pertanyaan. Silakan refresh halaman.</div>';
                document.getElementById('submitContainer').style.display = 'none';
            }
        }

        function renderQuestions(kategoris) {
            const container = document.getElementById('pertanyaanList');
            let html = '';
            let globalNumber = 0;

            const likertLabels = [
                { val: 1, text: 'Sangat Tidak Puas' },
                { val: 2, text: 'Tidak Puas' },
                { val: 3, text: 'Cukup Puas' },
                { val: 4, text: 'Puas' },
                { val: 5, text: 'Sangat Puas' }
            ];

            kategoris.forEach((kat) => {
                html += `
                    <div class="category-container">
                        <div class="category-heading">
                            <span>Dimensi Mutu:</span> ${escapeHtml(kat.nama_kategori)}
                        </div>
                `;

                kat.items.forEach((p) => {
                    globalNumber++;
                    const isRequired = p.wajib_diisi !== false;
                    const reqAttr = isRequired ? 'required' : '';
                    const reqBadge = isRequired
                        ? '<span style="color: #ef4444; font-weight: 800; margin-left: 4px;" title="Wajib diisi">*</span>'
                        : '<span style="font-size: 0.72rem; color: #94a3b8; font-weight: 600; margin-left: 6px;">(Opsional)</span>';

                    if (p.tipe_jawaban === 'teks_esai') {
                        html += `
                            <div class="question-card" data-qid="${p.id}">
                                <div class="question-header">
                                    <div class="q-number-pill">${p.urutan || globalNumber}</div>
                                    <div class="q-text-label">${escapeHtml(p.teks_pertanyaan)}${reqBadge}</div>
                                </div>
                                <textarea name="jawaban_${p.id}" class="q-textarea" rows="3" placeholder="Tuliskan saran, kritik konstruktif, atau aspirasi Anda di sini..." oninput="updateSurveyProgress()" ${reqAttr}></textarea>
                            </div>
                        `;
                    } else {
                        let likertHtml = '';
                        likertLabels.forEach(opt => {
                            likertHtml += `
                                <div class="likert-option-box">
                                    <input type="radio" id="p_${p.id}_${opt.val}" name="jawaban_${p.id}" value="${opt.val}" onchange="updateSurveyProgress()" ${reqAttr}>
                                    <label for="p_${p.id}_${opt.val}" class="likert-btn-label">
                                        <div class="likert-score-number">${opt.val}</div>
                                        <div class="likert-score-text">${opt.text}</div>
                                    </label>
                                </div>
                            `;
                        });

                        html += `
                            <div class="question-card" data-qid="${p.id}">
                                <div class="question-header">
                                    <div class="q-number-pill">${p.urutan || globalNumber}</div>
                                    <div class="q-text-label">${escapeHtml(p.teks_pertanyaan)}${reqBadge}</div>
                                </div>
                                <div class="likert-cards-grid">
                                    ${likertHtml}
                                </div>
                            </div>
                        `;
                    }
                });

                html += `</div>`;
            });

            totalRenderedQuestions = globalNumber;
            container.innerHTML = html;

            const progCard = document.getElementById('surveyProgressCard');
            if (progCard && totalRenderedQuestions > 0) {
                progCard.style.display = 'block';
                updateSurveyProgress();
            }
        }

        function updateSurveyProgress() {
            const cards = document.querySelectorAll('#pertanyaanList .question-card[data-qid]');
            const total = cards.length;
            let answered = 0;

            cards.forEach(card => {
                const radios = card.querySelectorAll('input[type="radio"]');
                if (radios.length > 0) {
                    if ([...radios].some(r => r.checked)) answered++;
                } else {
                    const ta = card.querySelector('textarea');
                    if (ta && ta.value.trim().length > 0) answered++;
                }
            });

            const pct = total > 0 ? Math.round((answered / total) * 100) : 0;
            const txtEl = document.getElementById('surveyProgressText');
            const barEl = document.getElementById('surveyProgressBar');
            if (txtEl) txtEl.innerText = `${answered} / ${total} butir terjawab (${pct}%)`;
            if (barEl) barEl.style.width = `${pct}%`;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function submitJawaban(e) {
            e.preventDefault();
            const btn = document.getElementById('btnKirim');
            btn.disabled = true;
            btn.innerText = 'Mengirim jawaban secara anonim...';

            const form = document.getElementById('formKuesioner');
            const formData = new FormData(form);

            const payloadJawaban = [];
            for (let [key, val] of formData.entries()) {
                if (key.startsWith('jawaban_')) {
                    const pId = parseInt(key.replace('jawaban_', ''));
                    if (['1', '2', '3', '4', '5'].includes(val)) {
                        payloadJawaban.push({ pertanyaan_id: pId, nilai_skor: parseInt(val), teks_jawaban: null });
                    } else {
                        payloadJawaban.push({ pertanyaan_id: pId, nilai_skor: null, teks_jawaban: val });
                    }
                }
            }

            try {
                const res = await fetch(`/api/survei/${currentKuisionerId}/submit`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        user_id: userData ? userData.id : null,
                        jawaban: payloadJawaban
                    })
                });

                const resJson = await res.json();
                if (res.ok) {
                    showToast('Jawaban berhasil tersimpan! Terima kasih.');
                    loadQuestions();
                } else {
                    showToast('Gagal: ' + (resJson.message || 'Silakan lengkapi pertanyaan.'));
                    btn.disabled = false;
                    btn.innerText = 'Kirim Jawaban Survei';
                }
            } catch (err) {
                showToast('Terjadi kesalahan koneksi.');
                btn.disabled = false;
                btn.innerText = 'Kirim Jawaban Survei';
            }
        }

        async function loadTransparansiTindakLanjut() {
            try {
                const res = await fetch('/api/survei/transparansi-tindak-lanjut');
                const json = await res.json();
                if (!json.data) return;

                const ringkasan = json.data.ringkasan || {};
                allTransparansiItems = json.data.daftar_tindak_lanjut || [];

                const statsEl = document.getElementById('transparansiStats');
                if (statsEl) {
                    statsEl.innerHTML = `
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px;">
                            <div style="font-size: 0.72rem; color: #64748b; font-weight: 600;">Total Rencana</div>
                            <div style="font-size: 1.25rem; font-weight: 800; color: #1e293b;">${ringkasan.total ?? 0}</div>
                        </div>
                        <div style="background: #fefce8; border: 1px solid #fde68a; border-radius: 12px; padding: 10px 14px;">
                            <div style="font-size: 0.72rem; color: #a16207; font-weight: 600;">Dalam Proses</div>
                            <div style="font-size: 1.25rem; font-weight: 800; color: #a16207;">${ringkasan.dalam_proses ?? 0}</div>
                        </div>
                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 10px 14px;">
                            <div style="font-size: 0.72rem; color: #15803d; font-weight: 600;">Selesai Dieksekusi</div>
                            <div style="font-size: 1.25rem; font-weight: 800; color: #15803d;">${ringkasan.selesai ?? 0}</div>
                        </div>
                        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; padding: 10px 14px;">
                            <div style="font-size: 0.72rem; color: #047857; font-weight: 600;">Peningkatan Berkelanjutan</div>
                            <div style="font-size: 1.25rem; font-weight: 800; color: #047857;">${ringkasan.peningkatan_berkelanjutan ?? 0}</div>
                        </div>
                    `;
                }

                renderTransparansiList();
            } catch (e) {
                console.error('Gagal memuat transparansi tindak lanjut:', e);
            }
        }

        function renderTransparansiList() {
            const container = document.getElementById('transparansiList');
            if (!container) return;

            const filterVal = document.getElementById('filterTransparansiJenis')?.value || 'all';
            const items = allTransparansiItems.filter(item => {
                if (filterVal === 'all') return true;
                return (item.jenis_tindak_lanjut || 'perbaikan') === filterVal;
            });

            if (items.length === 0) {
                container.innerHTML = '<p style="color: #94a3b8; font-size: 0.85rem; text-align: center; padding: 1.5rem;">Belum ada publikasi tindak lanjut pada kategori ini.</p>';
                return;
            }

            const tahapLabels = {
                'penetapan': 'Penetapan (Plan)',
                'pelaksanaan': 'Pelaksanaan (Do)',
                'evaluasi': 'Evaluasi (Check)',
                'pengendalian': 'Pengendalian (Act)',
                'peningkatan': 'Peningkatan (PPEPP)'
            };

            container.innerHTML = items.map(item => {
                const isCI = item.jenis_tindak_lanjut === 'peningkatan_berkelanjutan';
                const jenisPill = isCI
                    ? '<span style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 3px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">🚀 Peningkatan Berkelanjutan</span>'
                    : '<span style="background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; padding: 3px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">🔧 Perbaikan / Korektif</span>';

                let statusPill = '<span style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">🔵 Direncanakan</span>';
                if (item.status === 'selesai') {
                    statusPill = '<span style="background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">🟢 Selesai</span>';
                } else if (item.status === 'dalam_proses') {
                    statusPill = '<span style="background: #fef9c3; color: #a16207; padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">🟡 Dalam Proses</span>';
                }

                return `
                    <div style="border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 16px; background: #f8fafc;">
                        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 8px;">
                            <div>
                                <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 6px;">
                                    ${jenisPill}
                                    <span style="background: #eff6ff; color: #1d4ed8; padding: 3px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700;">${escapeHtml(tahapLabels[item.tahap_ppepp] || 'Evaluasi (Check)')}</span>
                                    <span style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; padding: 3px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 600;">${escapeHtml(item.kategori)} • ${escapeHtml(item.prodi)}</span>
                                </div>
                                <h4 style="font-size: 0.95rem; font-weight: 700; color: #1e293b; margin: 0;">${escapeHtml(item.judul_rekomendasi)}</h4>
                            </div>
                            ${statusPill}
                        </div>
                        <p style="font-size: 0.83rem; color: #475569; margin: 0 0 8px; line-height: 1.45;">
                            <strong>Rencana Aksi:</strong> ${escapeHtml(item.rencana_tindakan || 'Sedang dirumuskan oleh Dekanat FSTI.')}
                        </p>
                        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 0.78rem; color: #64748b;">
                            <span>👤 <strong>PIC:</strong> ${escapeHtml(item.penanggung_jawab || 'Menunggu Penunjukan Dekanat')}</span>
                            ${item.target_selesai ? `<span>📅 <strong>Target:</strong> ${escapeHtml(item.target_selesai)}</span>` : ''}
                            <span>🗓️ <strong>Periode:</strong> ${escapeHtml(item.periode || 'Aktif')}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        window.addEventListener('DOMContentLoaded', async () => {
            await checkAuth();
            loadQuestions();
            loadTransparansiTindakLanjut();
        });
    </script>
</body>
</html>
