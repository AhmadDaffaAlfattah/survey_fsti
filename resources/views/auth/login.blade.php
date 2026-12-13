<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $activeRole = $role ?? request('role', 'responden');
        $isFakultas = ($activeRole === 'fakultas' || $activeRole === 'admin');
        $isGjm = ($activeRole === 'gjm');
        $isResponden = (!$isFakultas && !$isGjm);

        $roleTitle = $isFakultas ? 'Admin FSTI' : ($isGjm ? 'Gugus Jaminan Mutu (GJM)' : 'Responden (Mahasiswa, Dosen, Tendik & Mitra)');
        $badgeClass = $isFakultas ? 'fakultas' : ($isGjm ? 'gjm' : 'responden');
        $placeholderText = $isFakultas ? 'Masukkan username Admin FSTI' : ($isGjm ? 'Masukkan username Admin GJM' : 'Masukkan NIM / NIP / ID Mitra (cth: mitra_fsti)');
    @endphp
    <title>Masuk sebagai {{ $roleTitle }} — Survei FSTI ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- TailwindAdmin UI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/tailwindadmin.css') }}">
    <!-- Auth Login Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/auth-login.css') }}">
</head>
<body class="auth-page">

    <div class="ambient-glow-login"></div>

    <!-- Top Navigation Header (Menyatu dengan warna background, tombol Keluar di kiri) -->
    <header class="topbar-login">
        <div class="topbar-left-group">
            <a href="{{ route('login') }}" class="btn-topbar-exit" title="Keluar dan kembali ke pemilihan jenis login">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Keluar</span>
            </a>
            <div class="topbar-divider"></div>
            <a href="{{ route('login') }}" class="brand-link">
                <div class="brand-logo-icon" style="overflow: hidden; padding: 0; background: #1d4ed8;">
                    <img src="{{ asset('images/logo-fsti.jpg') }}" alt="Logo FSTI ITK" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
                <div class="brand-title-box">
                    <h1>FSTI ITK Survei</h1>
                    <p>Sistem Informasi Penjaminan Mutu</p>
                </div>
            </a>
        </div>
        <!-- <div class="topbar-right-group">
            <div class="campus-badge-top">
                <span></span>
                <span>Institut Teknologi Kalimantan</span>
            </div>
        </div> -->
    </header>

    <!-- Main Card Box -->
    <div class="login-wrapper">
        <div class="login-header">
            @if($isFakultas)
                <div class="role-badge-header fakultas">
                    <span>🏛️</span>
                    <span>Pimpinan Fakultas & Dekanat</span>
                </div>
                <h2>Masuk Admin FSTI</h2>
                <p id="subheadingText">Portal Business Intelligence (BI) dan tindak lanjut evaluasi mutu FSTI.</p>
            @elseif($isGjm)
                <div class="role-badge-header gjm">
                    <span>🛡️</span>
                    <span>Gugus Jaminan Mutu (GJM)</span>
                </div>
                <h2>Masuk Admin GJM</h2>
                <p id="subheadingText">Portal pengelolaan kuesioner, periode survei, dan perumusan rekomendasi mutu.</p>
            @else
                <div class="role-badge-header responden">
                    <span>🎓</span>
                    <span>Akses Responden</span>
                </div>
                <h2>Masuk Responden Survei</h2>
                <p id="subheadingText">Masuk menggunakan NIM (Mahasiswa), NIP (Dosen/Tendik), atau ID Mitra untuk mengisi kuesioner sesuai peran Anda.</p>
            @endif
        </div>

        <div class="login-body">
            <!-- Alert Error -->
            <div class="alert-error" id="loginAlert">
                {{ $isResponden ? 'NIM / NIP / ID Mitra atau password salah.' : 'Username atau password salah.' }}
            </div>

            <form id="formLogin" onsubmit="handleLoginSubmit(event)">
                <div class="form-group">
                    <label class="form-label" id="labelIdentifier">
                        @if($isFakultas)
                            Username Admin FSTI
                        @elseif($isGjm)
                            Username Admin GJM
                        @else
                            NIM / NIP / ID Mitra
                        @endif
                    </label>
                    <input 
                        type="text" 
                        id="inputIdentifier" 
                        class="form-input" 
                        placeholder="{{ $placeholderText }}" 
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
                    @if($isResponden)
                        <div class="helper-text" id="passwordHelper">
                            <span>💡</span>
                            <span><strong>Petunjuk:</strong> Mahasiswa/Dosen/Tendik gunakan NIM/NIP sebagai password. Akun Mitra gunakan ID Mitra (mis. <code>mitra_fsti</code>).</span>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn-submit-login" id="btnSubmit">
                    <span>Masuk Sekarang</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="login-footer">
        Fakultas Sains dan Teknologi Informasi &bull; Institut Teknologi Kalimantan
    </div>

    <script>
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
                alertBox.innerText = 'Terjadi gangguan koneksi ke server. Pastikan server aktif.';
                alertBox.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = `<span>Masuk Sekarang</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>`;
            }
        }
    </script>
</body>
</html>
