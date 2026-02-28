<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — BlueLib</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> <!-- Untuk ikon -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
    min-height: 100vh;
    background: linear-gradient(135deg, #6c90be 0%, #526981 50%, #0030cc 100%);
    background-size: 400% 400%;
    animation: gradientShift 8s ease infinite;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: auto; /* Pastikan bisa scroll */
    padding: 20px; /* Tambah padding biar card gak dekat edge layar */
}

        /* Animasi gradien background */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Partikel background (titik samar) */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%),
                              radial-gradient(circle at 40% 40%, rgba(255,255,255,0.05) 0%, transparent 50%);
            animation: particleFloat 10s ease-in-out infinite alternate;
        }

        @keyframes particleFloat {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-20px) rotate(5deg); }
        }

        .card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    width: 400px; /* Dikurangi dari 400px biar gak terlalu lebar */
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    animation: pop 0.6s ease;
    position: relative;
    z-index: 2;
    border: 1px solid rgba(255, 255, 255, 0.2);
    margin: 20px auto; /* Tambah margin atas/bawah 20px biar bisa scroll sedikit */
}

        @keyframes pop {
            from { transform: scale(0.8) translateY(20px); opacity: 0; }
            to { transform: scale(1) translateY(0); opacity: 1; }
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-height: 60px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
            transition: transform 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.05);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #1e3a5f;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #374151;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 14px 45px 14px 14px; /* Ruang untuk ikon */
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            outline: none;
            transition: all 0.3s ease;
            font-size: 16px;
            background: #f9fafb;
        }

        input:focus {
            border-color: #1e3a5f;
            box-shadow: 0 0 0 4px rgba(30, 58, 95, 0.2);
            background: white;
        }

        input.is-invalid {
            border-color: #dc2626;
            background-color: #fef2f2;
        }
        /* Ikon di input (center vertically using flexbox for consistent alignment) */
        .form-group .input-icon {
            position: absolute;
            right: 14px;
            top: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            cursor: pointer;
            transition: color 0.3s ease;
            font-size: 18px;
            line-height: 1;
        }

        /* Wrapper agar ikon selalu di tengah input */
        .input-wrap { position: relative; }
        .input-wrap input { display:block; }
        .input-wrap .input-icon { position:absolute; right:14px; top:50%; transform:translateY(-50%); display:flex; align-items:center; justify-content:center; }

        .form-group .input-icon:hover {
            color: #1e3a5f;
        }

        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .alert-danger::before {
            content: '⚠️';
            font-size: 18px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            font-size: 16px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(30, 58, 95, 0.3);
        }

        .btn:hover {
            background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30, 58, 95, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn.loading {
            pointer-events: none;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #6b7280;
        }

        .footer-text a {
            color: #1e3a5f;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        /* Responsif */
        @media (max-width: 480px) {
            .card {
                width: 90%;
                padding: 30px 20px;
            }
            h2 {
                font-size: 24px;
            }
            .logo img {
                max-height: 50px;
            }
        }
    </style>
    <style>
        /* Hide native reveal/clear icons for password fields where supported */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        input[type="password"]::-webkit-textfield-decoration-container,
        input[type="password"]::-webkit-textfield-decoration {
            display: none !important;
        }
    </style>
    <style>
        /* Ensure input icons are vertically centered regardless of previous rules */
        .input-wrap .input-icon,
        .form-group .input-icon {
            top: 50% !important;
            bottom: auto !important;
            transform: translateY(-50%) !important;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="logo">
            <img src="{{ asset('asset/logo.png') }}" alt="BlueLib">
        </div>

        <h2>Daftar Akun</h2>
        <div class="subtitle">Buat akun baru untuk mulai menggunakan BlueLib</div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" id="registerForm">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <input type="text" id="username" name="username" placeholder="Username" value="{{ old('username') }}" 
                        class="@error('username') is-invalid @enderror" required>
                    <i class="fas fa-user input-icon"></i>
                </div>
                @error('username')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <input type="email" id="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" 
                        class="@error('email') is-invalid @enderror" required>
                    <i class="fas fa-envelope input-icon"></i>
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" 
                        class="@error('password') is-invalid @enderror" required>
                    <i class="fas fa-eye input-icon" id="togglePassword" onclick="togglePassword('password')"></i>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="input-wrap">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" 
                        class="@error('password_confirmation') is-invalid @enderror" required>
                    <i class="fas fa-eye input-icon" id="togglePasswordConfirm" onclick="togglePassword('password_confirmation')"></i>
                </div>
                @error('password_confirmation')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn" id="registerBtn">
                <span id="btnText">Daftar</span>
            </button>
        </form>

        <div class="footer-text">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

    <script>
        // Toggle show/hide password untuk password dan confirmation
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId === 'password' ? 'togglePassword' : 'togglePasswordConfirm');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Animasi loading button saat submit
        const registerForm = document.getElementById('registerForm');
        const registerBtn = document.getElementById('registerBtn');
        const btnText = document.getElementById('btnText');

        registerForm.addEventListener('submit', function(e) {
            registerBtn.classList.add('loading');
            btnText.textContent = 'Mendaftarkan...';
            // Form akan submit normal, animasi loading tampil sebentar
            setTimeout(() => {
                registerBtn.classList.remove('loading');
                btnText.textContent = 'Daftar';
            }, 2000); // Reset setelah 2 detik (sesuaikan dengan response server)
        });
    </script>
</body>
</html>