<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Daftar Akun</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100vh;
            width: 100vw;
            font-family: 'Montserrat', sans-serif;
            overflow: hidden;
            background-color: #051923;
        }

        /* --- SPLIT LAYOUT (50% KIRI, 50% KANAN) --- */
        .auth-wrapper {
            display: flex;
            width: 100%;
            height: 100%;
        }

        /* --- SISI KIRI (FORM DENGAN BG GRADASI BIRU LAUT) --- */
        .auth-left {
            width: 50%;
            height: 100%;
            background: linear-gradient(180deg, #0a4f8f 0%, #4facfe 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        /* --- KOTAK KACA (GLASSMORPHISM) SAMA PERSIS --- */
        .glass-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 40px 35px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            color: white;
            text-align: center;
        }

        /* Logo Area */
        .logo-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .logo-img {
            height: 45px;
            width: auto;
            object-fit: contain;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Judul Selamat Datang */
        .welcome-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .welcome-subtitle {
            font-size: 13px;
            opacity: 0.8;
            margin-bottom: 30px;
        }

        /* --- STYLING INPUT FIELD DENGAN IKON --- */
        .input-group {
            position: relative;
            margin-bottom: 18px;
            width: 100%;
        }

        .input-group i.input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #0c3c60;
            font-size: 18px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 50px 15px 55px; /* Spasi buat ikon kiri & kanan */
            border-radius: 30px;
            border: none;
            background-color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            color: #333;
            font-weight: 500;
            outline: none;
        }

        /* Ikon Status Validasi di Kanan */
        .input-group i.status-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
        }

        .status-icon.toggle-pwd {
            color: #666; /* Ikon Mata */
            cursor: pointer;
        }

        /* --- BUTTON DAFTAR --- */
        .btn-auth {
            width: 100%;
            padding: 15px;
            border-radius: 30px;
            border: none;
            background: linear-gradient(90deg, #0d3875 0%, #4fa3e3 100%);
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(13, 56, 117, 0.3);
            transition: 0.3s;
        }

        .btn-auth:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Pembatas 'Atau' */
        .divider {
            position: relative;
            margin-bottom: 20px;
            font-size: 12px;
            opacity: 0.7;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.3);
        }

        /* Link Bawah */
        .footer-link {
            font-size: 12px;
            opacity: 0.9;
        }

        .footer-link a {
            color: white;
            text-decoration: none;
            font-weight: 700;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        /* --- SISI KANAN (GAMBAR FULL SCREEN) --- */
        .auth-right {
            width: 50%;
            height: 100%;
            background-image: url('/images/bg-dashboard.jpeg'); /* Ganti dengan gambar lumba-lumba kamu */
            background-size: cover;
            background-position: center;
        }

        /* Responsif untuk layar HP */
        @media (max-width: 768px) {
            .auth-right { display: none; }
            .auth-left { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        
        <div class="auth-left">
            <div class="glass-card">
                
                <div class="logo-area">
                    <img src="/images/logo.png" alt="Logo" class="logo-img">
                    <h2 class="logo-text">LIFE BELOW<br>WATER</h2>
                </div>

                <h3 class="welcome-title">Daftar Akun</h3>
                <p class="welcome-subtitle">silahkan isi data untuk bergabung</p>

                <form action="#" method="POST" onsubmit="event.preventDefault(); window.location.href='/login';">
                    
                    <div class="input-group">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input type="text" placeholder="Masukkan nama lengkap anda" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email" placeholder="Masukkan email anda" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="password" placeholder="Buat password anda" required>
                        <i class="fa-solid fa-eye status-icon toggle-pwd" onclick="togglePasswordVisibility()"></i>
                    </div>

                    <button type="submit" class="btn-auth">Daftar</button>

                    <div class="divider">atau</div>

                    <p class="footer-link">Sudah punya akun? <a href="/login">Masuk sekarang</a></p>

                </form>

            </div>
        </div>

        <div class="auth-right"></div>

    </div>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const icon = document.querySelector('.toggle-pwd');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pwdInput.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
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