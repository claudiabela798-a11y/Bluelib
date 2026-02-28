<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BlueLib</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> <!-- Untuk ikon -->
    <style>
        /* Logo */
.logo {
    text-align: center;
    margin-bottom: 20px;
}

.logo img {
    max-height: 50px;
    width: auto;
    filter: drop-shadow(0 6px 10px rgba(0,0,0,0.2)); /* Tambah shadow biar lebih menonjol */
    transition: transform 0.3s ease;
}

.logo img:hover {
    transform: scale(1.05); /* Efek zoom kecil saat hover */
}

/* Responsif untuk logo */
@media (max-width: 480px) {
    .logo img {
        max-height: 60px;
    }
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 50%, #0d33ad 100%);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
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

        .login-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            width: 380px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            animation: pop 0.6s ease;
            position: relative;
            z-index: 2;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        @keyframes pop {
            from { transform: scale(0.8) translateY(20px); opacity: 0; }
            to { transform: scale(1) translateY(0); opacity: 1; }
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #1e3a5f;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #374151;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 14px 45px 14px 14px; /* Ruang untuk ikon */
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            outline: none;
            transition: all 0.3s ease;
            font-size: 16px;
            background: #f9fafb;
        }

        /* Wrapper khusus agar ikon selalu terpusat terhadap input */
        .input-wrap { position: relative; }
        .input-wrap input { display: block; }
        .input-wrap .input-icon { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); display:flex; align-items:center; justify-content:center; }

        .form-group input:focus {
            border-color: #1e3a5f;
            box-shadow: 0 0 0 4px rgba(30, 58, 95, 0.2);
            background: white;
        }

        .form-group input.is-invalid {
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

        .btn-login {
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
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30, 58, 95, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login.loading {
            pointer-events: none;
        }

        .btn-login.loading::after {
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

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
            font-size: 14px;
        }

        .form-options label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .form-options input[type="checkbox"] {
            accent-color: #1e3a5f;
        }

        .forgot-password {
            color: #1e3a5f;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #6b7280;
        }

        .register-text a {
            color: #1e3a5f;
            text-decoration: none;
            font-weight: 600;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* Responsif */
        @media (max-width: 480px) {
            .login-box {
                width: 90%;
                padding: 30px 20px;
            }
            .login-box h2 {
                font-size: 24px;
            }
        }
    </style>
    <style>
        /* Attempt to hide browser-native password reveal/clear icons where supported */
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

    <div class="login-box">
    <div class="logo">
        <img src="{{ asset('asset/logo.png') }}" alt="BlueLib Logo">
    </div>
    <h2>Login BlueLib</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" id="loginForm">
            @csrf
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
                    <i class="fas fa-eye input-icon" id="togglePassword" onclick="togglePassword()"></i>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>


            <button class="btn-login" type="submit" id="loginBtn">
                <span id="btnText">Login</span>
            </button>
        </form>

        <div class="register-text">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </div>
    </div>

    <script>
        // Toggle show/hide password
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePassword');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Animasi loading button saat submit
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');

        loginForm.addEventListener('submit', function(e) {
            loginBtn.classList.add('loading');
            btnText.textContent = 'Logging in...';
            // Form akan submit normal, animasi loading tampil sebentar
            setTimeout(() => {
                loginBtn.classList.remove('loading');
                btnText.textContent = 'Login';
            }, 2000); // Reset setelah 2 detik (sesuaikan dengan response server)
        });
    </script>
</body>
</html>