<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Login</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ==================== CSS UTAMA ==================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #121212; /* Latar belakang luar */
            overflow: hidden;
        }

        .desktop-label {
            position: absolute;
            top: 20px;
            left: 20px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 14px;
        }

        .login-container {
            display: flex;
            width: 100vw;
            height: 100vh;
            background-color: #fff;
            overflow: hidden;
        }

        /* --- Bagian Kiri: Form & Gradasi --- */
        .login-form-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Gradasi sesuai gambar: Biru Tua ke Biru Laut Terang */
            background: linear-gradient(135deg, #102a43 0%, #1982c4 50%, #63b3ed 100%);
            position: relative;
            padding: 40px;
        }

        /* Efek Frosted Glass (Glassmorphism) */
        .login-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            width: 100%;
            max-width: 420px;
            padding: 40px;
            color: #fff;
            text-align: center;
            z-index: 2;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        /* Placeholder Lingkaran Logo */
        .logo-placeholder {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, #48bb78, #38b2ac); 
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .logo-img {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .logo-text {
            font-weight: 800;
            font-size: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .welcome-title {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .welcome-subtitle {
            font-size: 14px;
            opacity: 0.85;
            margin-bottom: 35px;
        }

        /* --- Gaya Input --- */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 14px 45px;
            background: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            color: #333;
            outline: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .input-group input::placeholder {
            color: #a0aec0;
        }

        .input-group .icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #4a5568;
            font-size: 16px;
        }

        .input-group .icon-right {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            cursor: pointer;
            font-size: 16px;
        }

        .forgot-password {
            text-align: right;
            margin-top: -10px;
            margin-bottom: 25px;
        }

        .forgot-password a {
            color: #90cdf4;
            font-size: 13px;
            text-decoration: none;
            font-weight: 500;
        }

        /* --- Tombol Masuk --- */
        .btn-masuk {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #102a43, #1982c4);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .btn-masuk:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* --- Pembatas --- */
        .separator {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .separator::before,
        .separator::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        }

        .separator span {
            padding: 0 15px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
        }

        .register-link {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
        }

        .register-link a {
            color: #38b2ac;
            text-decoration: none;
            font-weight: bold;
        }

        /* --- Bagian Kanan: Gambar Pusaran Ikan --- */
        .login-image-section {
            flex: 1.1;
            /* Ganti 'pusaran-ikan.jpg' dengan nama file gambar lautmu */
            background-image: url('{{ asset('images/logo.png') }}');
            background-size: cover;
            background-position: center;
            
        }

        /* Responsif untuk HP / Layar Kecil */
        @media (max-width: 768px) {
            .login-image-section {
                display: none; /* Sembunyikan gambar di HP */
            }
        }

        /* Page transition */
        html {
            overflow-x: hidden;
        }

        body {
            opacity: 0;
            transform: translateY(12px);
            transition: opacity 0.35s ease, transform 0.35s ease;
        }

        body.page-transition-ready {
            opacity: 1;
            transform: translateY(0);
        }

        body.page-transition-exit {
            opacity: 0;
            transform: translateY(-8px);
        }
    </style>
</head>
<body>

    <div class="desktop-label">Desktop - 1</div>
    
    <div class="login-container">
        
        <div class="login-form-section">
            <div class="login-card">
                
                <div class="logo-container">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-img">
                    <span class="logo-text">Life Below Water</span>
                </div>
                
                <h1 class="welcome-title">Selamat Datang kembali</h1>
                <p class="welcome-subtitle">silahkan masuk untuk melanjutkan</p>
                
                <form action="/login" method="POST">
                    @csrf
                    
                    <div class="input-group">
                        <span class="icon-left"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" placeholder="Masukkan email anda" required>
                    </div>
                    
                    <div class="input-group">
                        <span class="icon-left"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password-input" placeholder="Masukkan password anda" required>
                        <span class="icon-right toggle-password" style="cursor: pointer;"><i class="fas fa-eye"></i></span>
                    </div>
                    
                    <div class="forgot-password">
                        <a href="#">Lupa Kata Sandi?</a>
                    </div>
                    
                    <button type="submit" class="btn-masuk">Masuk</button>
                </form>
                
                <div class="separator">
                    <span>atau</span>
                </div>
                
                <div class="register-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
                
            </div>
        </div>
        
        <div class="login-image-section" style="background-image: url('{{ asset('images/bg-login.jpeg') }}');"></div>

    </div>

    <script>
        // Toggle Password Visibility
        const togglePasswordBtn = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('#password-input');

        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle icon antara mata dan mata tertutup
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            requestAnimationFrame(function () {
                document.body.classList.add('page-transition-ready');
            });
            document.querySelectorAll('a[href]').forEach(function (link) {
                var href = link.getAttribute('href');
                if (!href || href === '#' || href.startsWith('mailto:') || href.startsWith('tel:') || link.target === '_blank') {
                    return;
                }
                if (href.startsWith('http://') || href.startsWith('https://')) {
                    if (link.origin !== window.location.origin) {
                        return;
                    }
                }
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    var destination = link.href;
                    if (!destination) {
                        return;
                    }
                    document.body.classList.add('page-transition-exit');
                    setTimeout(function () {
                        window.location.href = destination;
                    }, 220);
                });
            });
        });
    </script>

</body>
</html>