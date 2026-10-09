<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Portal — Survei Kepuasan FSTI ITK</title>
    <!-- Google Fonts: Plus Jakarta Sans (TailwindAdmin default) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
</head>
<body class="auth-page">

    <!-- Header -->
    <header class="topbar-login">
        <a href="/" class="brand-link">
            <div class="brand-logo-icon">F</div>
            <div class="brand-title-box">
                <h1>FSTI ITK Survei</h1>
                <p>Sistem Informasi Penjaminan Mutu</p>
            </div>
        </a>
        <a href="/" class="back-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span>Kembali ke Portal</span>
        </a>
    </header>

    <!-- Main Card Box (TailwindAdmin Style) -->
    <div class="login-wrapper">
        <div class="login-header">
            <h2>Masuk ke Akun</h2>
            <p id="subheadingText">Gunakan NIM (Mahasiswa) atau NIP (Dosen) untuk memulai pengisian kuesioner.</p>
        </div>

        <!-- Role Tabs -->
        <div class="role-tabs">
            <button type="button" class="role-tab-btn active" id="tabMhs" onclick="selectRole('mhs')">
                🎓 Mahasiswa & Dosen
            </button>
            <button type="button" class="role-tab-btn" id="tabPengelola" onclick="selectRole('pengelola')">
                🛡️ Pengelola (Admin & GJM)
            </button>
        </div>

        <div class="login-body">
            <!-- Alert Error -->
            <div class="alert-error" id="loginAlert">
                NIM / NIP atau password salah.
            </div>

            <form id="formLogin" onsubmit="handleLoginSubmit(event)">
                <div class="form-group">
                    <label class="form-label" id="labelIdentifier">Nomor Induk Mahasiswa / NIP</label>
                    <input 
                        type="text" 
                        id="inputIdentifier" 
                        class="form-input" 
                        placeholder="Masukkan NIM Anda (contoh: 10211003)" 
                        required 
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        id="inputPassword" 
                        class="form-input" 
                        placeholder="Masukkan password Anda" 
                        required
                    >
                    <div class="helper-text" id="passwordHelper">
                        <span>💡</span>
                        <span><strong>Petunjuk:</strong> Untuk mahasiswa & dosen, password default sama dengan NIM / NIP Anda.</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit-login" id="btnSubmit">
                    <span>Masuk Sekarang</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </form>

            <!-- 1-Click Demo Shortcut Box -->
            <div class="demo-box">
                <div class="demo-title">
                    <span>⚡ Akses Uji Coba Cepat</span>
                    <span style="font-weight: 500;">(Klik untuk isi)</span>
                </div>
                <div class="demo-chips">
                    <button type="button" class="demo-btn" onclick="fillDemo('10211003', '10211003', 'mhs')">
                        <span>🎓 <strong>Ahmad Daffa</strong> (Mahasiswa SI)</span>
                        <span class="badge">NIM: 10211003</span>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('admin_fsti', 'admin_fsti', 'pengelola')">
                        <span>🏛️ <strong>Admin FSTI</strong> (Pimpinan Fakultas)</span>
                        <span class="badge">User: admin_fsti</span>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('gjm_fsti', 'gjm_fsti', 'pengelola')">
                        <span>🛡️ <strong>Admin GJM</strong> (Penjaminan Mutu)</span>
                        <span class="badge">User: gjm_fsti</span>
                    </button>
                    <button type="button" class="demo-btn" onclick="fillDemo('199002152019031005', '199002152019031005', 'mhs')">
                        <span>👨‍🏫 <strong>Dosen FSTI</strong> (Informatika)</span>
                        <span class="badge">NIP: 19900215...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="login-footer">
        Fakultas Sains dan Teknologi Informasi &bull; Institut Teknologi Kalimantan
    </div>

    <script>
        let currentTab = 'mhs';

        function selectRole(tab) {
            currentTab = tab;
            document.getElementById('tabMhs').classList.toggle('active', tab === 'mhs');
            document.getElementById('tabPengelola').classList.toggle('active', tab === 'pengelola');

            const labelId = document.getElementById('labelIdentifier');
            const inputId = document.getElementById('inputIdentifier');
            const passHelper = document.getElementById('passwordHelper');
            const subheading = document.getElementById('subheadingText');

            if (tab === 'mhs') {
                labelId.innerText = 'Nomor Induk Mahasiswa (NIM) / NIP';
                inputId.placeholder = 'Masukkan NIM atau NIP (contoh: 10211003)';
                passHelper.style.display = 'flex';
                subheading.innerText = 'Gunakan NIM (Mahasiswa) atau NIP (Dosen) untuk memulai pengisian kuesioner.';
            } else {
                labelId.innerText = 'Username Pengelola';
                inputId.placeholder = 'contoh: admin_fsti atau gjm_fsti';
                passHelper.style.display = 'none';
                subheading.innerText = 'Portal khusus manajemen Dekanat FSTI dan Gugus Jaminan Mutu.';
            }

            document.getElementById('loginAlert').style.display = 'none';
        }

        function fillDemo(identifier, password, tab) {
            selectRole(tab);
            document.getElementById('inputIdentifier').value = identifier;
            document.getElementById('inputPassword').value = password;
            document.getElementById('loginAlert').style.display = 'none';
        }

        async function handleLoginSubmit(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmit');
            const alertBox = document.getElementById('loginAlert');
            const identifier = document.getElementById('inputIdentifier').value.trim();
            const password = document.getElementById('inputPassword').value.trim();

            btn.disabled = true;
            btn.innerHTML = '<span>Memverifikasi akun...</span>';
            alertBox.style.display = 'none';

            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ identifier, password })
                });

                const data = await res.json();

                if (res.ok) {
                    btn.innerHTML = '<span>Login berhasil! Mengalihkan...</span>';
                    btn.style.background = '#13deb9';
                    
                    localStorage.setItem('fsti_user', JSON.stringify(data.data.user));

                    setTimeout(() => {
                        window.location.href = data.redirect_url || '/responden';
                    }, 500);
                } else {
                    alertBox.innerText = data.message || 'Login gagal. Periksa kembali data Anda.';
                    alertBox.style.display = 'block';
                    btn.disabled = false;
                    btn.innerHTML = `<span>Masuk Sekarang</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>`;
                }
            } catch (err) {
                alertBox.innerText = 'Terjadi gangguan koneksi ke server. Pastikan server Laravel aktif.';
                alertBox.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = `<span>Masuk Sekarang</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>`;
            }
        }
    </script>
</body>
</html>
