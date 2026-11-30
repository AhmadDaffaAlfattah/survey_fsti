<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0; url={{ route('login') }}">
    <title>Mengalihkan ke Halaman Login — Survei FSTI ITK</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-fsti.jpg') }}">
    <script>
        window.location.replace("{{ route('login') }}");
    </script>
</head>
<body style="font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; background: #f8fafc; color: #475569;">
    <p>Mengalihkan ke halaman login... <a href="{{ route('login') }}" style="color: #2563eb; font-weight: 600;">Klik di sini jika tidak otomatis dialihkan</a>.</p>
</body>
</html>
