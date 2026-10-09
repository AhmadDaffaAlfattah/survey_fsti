<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Survei Kepuasan — FSTI ITK</title>
    <!-- Google Fonts: Plus Jakarta Sans (TailwindAdmin default) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
</head>
<body>

    <!-- ================= TOPBAR (TAILWINDADMIN STYLE) ================= -->
    <header class="topbar">
        <div class="topbar-left">
            <button type="button" class="btn-back-link" onclick="handleBack()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span>Kembali</span>
            </button>
            <a href="/" class="brand-snippet">
                <div class="brand-logo-icon">F</div>
                <div class="brand-title-box">
                    <h1>Portal Kuesioner FSTI</h1>
                    <p>Survei Kepuasan Sivitas Akademika</p>
                </div>
            </a>
        </div>
        <div class="topbar-right">
            <div class="user-profile-badge">
                <div class="avatar-circle">M</div>
                <div class="user-text-box">
                    <div class="user-text-name" id="displayNama">Memuat pengguna...</div>
                    <div class="user-text-role" id="displayRole">Responden</div>
                </div>
            </div>
            <button type="button" class="btn-topbar-logout" onclick="openLogoutModal()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>Keluar</span>
            </button>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">
        
        <!-- Info Banner Card -->
        <div class="banner-card">
            <h2>Kuesioner Kepuasan Layanan & Sarpras FSTI</h2>
            <p>
                Terima kasih atas kesediaan Anda meluangkan waktu demi penjaminan mutu FSTI ITK. 
                Sistem otomatis mendeteksi program studi dari akun Anda, sehingga Anda 
                <strong>tidak perlu memilih prodi manual</strong>. Jawaban disimpan secara blind / anonim demi kebebasan berpendapat.
            </p>
            <div class="tag-pills-row">
                <span class="pill-badge pill-success">🔒 Anonimitas Terjamin</span>
                <span class="pill-badge pill-primary" id="tagProdiAuto">🎓 Prodi: Mendeteksi...</span>
                <span class="pill-badge pill-secondary">⏱️ Waktu: ~3 Menit</span>
            </div>
        </div>

        <!-- Form Kuesioner -->
        <form id="formKuesioner" onsubmit="submitJawaban(event)">
            <div id="pertanyaanList">
                <div class="question-card" style="text-align: center; color: var(--bodytext); padding: 3rem;">
                    Memuat daftar instrumen butir pertanyaan survei...
                </div>
            </div>

            <div style="margin-top: 1.5rem;" id="submitContainer">
                <button type="submit" class="btn-submit-action" id="btnKirim">
                    <span>Kirim Jawaban Survei</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                </button>
            </div>
        </form>

    </main>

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
                <p style="font-size: 0.82rem; color: var(--bodytext);">Pastikan lembar kuesioner Anda telah terkirim sebelum meninggalkan sesi.</p>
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
            document.getElementById('displayRole').innerText = userData.role ? userData.role.nama_role : 'Responden';
            
            const prodiName = userData.program_studi ? userData.program_studi.nama_prodi : 'FSTI ITK';
            document.getElementById('tagProdiAuto').innerText = `🎓 Prodi: ${prodiName} (Otomatis)`;
        }

        async function loadQuestions() {
            try {
                const uId = userData ? `?user_id=${userData.id}` : '';
                const res = await fetch(`/api/survei/aktif${uId}`);
                const data = await res.json();

                if (data.data && data.data.length > 0) {
                    const kuisioner = data.data[0];
                    currentKuisionerId = kuisioner.id;

                    const detailRes = await fetch(`/api/survei/detail/${kuisioner.slug}${uId}`);
                    const detail = await detailRes.json();

                    if (detail.data) {
                        if (detail.data.sudah_mengisi) {
                            document.getElementById('pertanyaanList').innerHTML = `
                                <div class="question-card" style="text-align: center; padding: 3rem 1.5rem;">
                                    <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--success-light); color: var(--success); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </div>
                                    <h3 style="font-size: 1.2rem; color: var(--dark); margin-bottom: 0.5rem; font-weight: 700;">Terima Kasih! Anda Sudah Mengisi Kuesioner Ini</h3>
                                    <p style="color: var(--bodytext); font-size: 0.88rem; max-width: 500px; margin: 0 auto;">
                                        Partisipasi Anda pada periode aktif ini telah berhasil tersimpan dalam sistem evaluasi penjaminan mutu FSTI ITK.
                                    </p>
                                </div>
                            `;
                            document.getElementById('submitContainer').style.display = 'none';
                            return;
                        }

                        if (detail.data.kategori_pertanyaan && detail.data.kategori_pertanyaan.length > 0) {
                            renderQuestions(detail.data.kategori_pertanyaan);
                            return;
                        }
                    }
                }

                // Fallback GJM
                const fallbackRes = await fetch('/api/gjm/pertanyaan');
                const fallbackJson = await fallbackRes.json();
                if (fallbackJson.data && fallbackJson.data.pertanyaan && fallbackJson.data.pertanyaan.length > 0) {
                    const grouped = {};
                    fallbackJson.data.pertanyaan.forEach(p => {
                        const katName = p.kategori_indikator ? p.kategori_indikator.nama_indikator : 'Indikator Mutu Pelayanan';
                        if (!grouped[katName]) grouped[katName] = { nama_kategori: katName, items: [] };
                        grouped[katName].items.push(p);
                    });
                    renderQuestions(Object.values(grouped));
                } else {
                    document.getElementById('pertanyaanList').innerHTML = '<div class="question-card" style="text-align:center; color:#94a3b8; padding:2rem;">Belum ada pertanyaan aktif dari GJM.</div>';
                }
            } catch (e) {
                console.error(e);
                document.getElementById('pertanyaanList').innerHTML = '<div class="question-card" style="text-align:center; color:#ef4444; padding:2rem;">Gagal memuat pertanyaan. Silakan refresh halaman.</div>';
            }
        }

        function renderQuestions(kategoris) {
            const container = document.getElementById('pertanyaanList');
            let html = '';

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
                            <span>Dimensi Mutu: ${escapeHtml(kat.nama_kategori)}</span>
                        </div>
                `;

                kat.items.forEach((p) => {
                    if (p.tipe_jawaban === 'teks_esai') {
                        html += `
                            <div class="question-card">
                                <div class="question-header">
                                    <div class="q-number-pill">${p.urutan}</div>
                                    <div class="q-text-label">${escapeHtml(p.teks_pertanyaan)}</div>
                                </div>
                                <textarea name="jawaban_${p.id}" class="q-textarea" rows="3" placeholder="Tuliskan saran, kritik konstruktif, atau aspirasi Anda di sini..."></textarea>
                            </div>
                        `;
                    } else {
                        let likertHtml = '';
                        likertLabels.forEach(opt => {
                            likertHtml += `
                                <div class="likert-option-box">
                                    <input type="radio" id="p_${p.id}_${opt.val}" name="jawaban_${p.id}" value="${opt.val}" required>
                                    <label for="p_${p.id}_${opt.val}" class="likert-btn-label">
                                        <div class="likert-score-number">${opt.val}</div>
                                        <div class="likert-score-text">${opt.text}</div>
                                    </label>
                                </div>
                            `;
                        });

                        html += `
                            <div class="question-card">
                                <div class="question-header">
                                    <div class="q-number-pill">${p.urutan}</div>
                                    <div class="q-text-label">${escapeHtml(p.teks_pertanyaan)}</div>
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

            container.innerHTML = html;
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

        window.addEventListener('DOMContentLoaded', async () => {
            await checkAuth();
            loadQuestions();
        });
    </script>
</body>
</html>
