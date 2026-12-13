<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Login — Survei Kepuasan FSTI ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Auth Gateway Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/auth-gateway.css') }}">
</head>
<body>

    <div class="ambient-glow"></div>
    <div class="ambient-glow-bottom"></div>

    <!-- Header Identitas Kampus & Sistem (Background Area) -->
    <header class="gateway-header-top">
        <div style="margin-bottom: 1rem;">
            <img src="{{ asset('images/logo-fsti.jpg') }}" alt="Logo FSTI ITK" style="width: 78px; height: 78px; border-radius: 18px; object-fit: cover; border: 2px solid rgba(255, 255, 255, 0.45); box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);">
        </div>
        <div class="brand-badge-pill">
            <img src="{{ asset('images/logo-fsti.jpg') }}" alt="FSTI" style="width: 20px; height: 20px; border-radius: 5px; object-fit: cover;">
            <span>FSTI ITK</span>
        </div>
        <h1 class="top-title">Sistem Survei Kepuasan</h1>
        <p class="top-subtitle">Fakultas Sains dan Teknologi Informasi &bull; Institut Teknologi Kalimantan</p>
    </header>

    <!-- Kotak Tengah Full: 3 Jenis Login -->
    <div class="gateway-card">
        <div class="card-intro">
            <h2 class="card-intro-title">Pilih Jenis Login</h2>
            <p class="card-intro-subtitle">Silakan pilih peran akun Anda untuk melanjutkan ke portal survei kepuasan</p>
        </div>

        <div class="roles-grid">
            <!-- 1. Admin FSTI -->
            <a href="{{ route('login.fakultas') }}" class="role-card" id="cardAdminFsti">
                <div class="role-icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18"></path>
                        <path d="M3 10h18"></path>
                        <path d="M5 10v11"></path>
                        <path d="M9 10v11"></path>
                        <path d="M15 10v11"></path>
                        <path d="M19 10v11"></path>
                        <path d="M12 2l10 5H2l10-5z"></path>
                    </svg>
                </div>
                <h2>Admin FSTI</h2>
                <p>Pimpinan fakultas & dekanat FSTI</p>
                <!-- <span class="role-badge">Pimpinan Fakultas</span> -->
            </a>

            <!-- 2. GJM -->
            <a href="{{ route('login.gjm') }}" class="role-card" id="cardGJM">
                <div class="role-icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                </div>
                <h2>GJM</h2>
                <p>Gugus Jaminan Mutu FSTI ITK</p>
                <!-- <span class="role-badge">Pengendali Mutu</span> -->
            </a>

            <!-- 3. Responden (Mahasiswa, Dosen, Tendik & Mitra) -->
            <a href="{{ route('login.responden') }}" class="role-card" id="cardResponden">
                <div class="role-icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                    </svg>
                </div>
                <h2>Responden Survei</h2>
                <p>Mahasiswa, Dosen, Tendik &amp; Mitra FSTI</p>
                <!-- <span class="role-badge">Responden</span> -->
            </a>
        </div>

        <!-- Footer Card -->
        <div class="gateway-footer">
            <span class="copyright">&copy; 2025 FSTI ITK &bull; Institut Teknologi Kalimantan</span>
        </div>
    </div>

</body>
</html>
