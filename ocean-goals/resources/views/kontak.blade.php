<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Kontak</title>
    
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
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            background-color: #f4f7f9; /* Kombinasi warna latar abu-abu kebiruan lembut */
            color: #333;
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR ATAS --- */
        .navbar-top {
            width: 100%;
            height: 90px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 60px;
            z-index: 20;
            background: #ffffff;
            border-bottom: 1px solid #edf2f7;
            position: fixed;
            top: 0;
            left: 0;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-text {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            color: #0c3c60;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
            align-items: center;
        }

        .nav-links li a {
            text-decoration: none;
            color: #0c3c60;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            opacity: 0.8;
            transition: color 0.3s, opacity 0.3s, transform 0.3s;
            display: inline-block;
            padding: 8px 0;
        }

        .nav-links li.active a {
            color: #0c3c60;
            opacity: 1;
        }

        .nav-links li a:hover {
            color: #0c3c60;
            opacity: 1;
            border-bottom: 2px solid #005691;
            padding-bottom: 2px;
            width: fit-content;
            /* Effect: slightly move inward (down) and scale down */
            transform: translateY(2px) scale(0.96);
        }

        /* --- MAIN CONTENT WRAPPER --- */
        .main-content {
            margin-top: 90px;
            flex: 1;
            width: 100%;
            padding: 60px 10% 80px 10%;
        }

        .page-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .page-title h1 {
            font-size: 36px;
            color: #0c3c60;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-title .bar {
            width: 60px;
            height: 4px;
            background: #0c3c60;
            margin: 0 auto;
        }

        /* --- LAYOUT GRID KONTAK --- */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr; /* Info kiri agak kecil, Form kanan besar */
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* --- BOX INFO SEBELAH KIRI (Deep Navy) --- */
        .contact-info-card {
            background: linear-gradient(135deg, #0c3c60 0%, #002b49 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .info-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .info-header p {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.6;
        }

        .info-details {
            margin: 40px 0;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .info-item i {
            font-size: 20px;
            color: #4fd1c5; /* Aksen warna cyan terang */
            width: 25px;
            text-align: center;
        }

        .info-item span {
            font-size: 14px;
            line-height: 1.5;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            color: white;
            width: 40px;
            height: 40px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            transition: 0.3s;
        }

        .social-links a:hover {
            background: #4fd1c5;
            color: #0c3c60;
            border-color: #4fd1c5;
        }

        /* --- BOX FORMULIR SEBELAH KANAN --- */
        .contact-form-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 700;
            color: #0c3c60;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input, .form-group textarea {
            padding: 14px;
            border: 1px solid #cbd5e0;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            color: #333;
            background-color: #f8fafc;
            transition: 0.3s;
        }

        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #0c3c60;
            background-color: #ffffff;
        }

        .btn-submit {
            background-color: #0c3c60;
            color: white;
            border: none;
            padding: 15px 35px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            width: fit-content;
        }

        .btn-submit:hover {
            background-color: #005691;
            box-shadow: 0 5px 15px rgba(0, 86, 145, 0.3);
        }

        /* --- FOOTER ELEGAN (Deep Navy) --- */
        .footer-dark {
            background-color: #08253c;
            color: white;
            padding: 40px 10% 20px 10%;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-logo-text {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .footer-copyright {
            text-align: center;
            font-size: 12px;
            color: rgba(255,255,255,0.5);
            margin-top: 20px;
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

    <nav class="navbar-top">
        <div class="logo-box">
            <img src="/images/logo.png" alt="Logo" style="height: 45px;">
            <h2 class="logo-text">LIFE BELOW<br>WATER</h2>
        </div>
        <ul class="nav-links">
            <li><a href="{{ route('dashboard') }}">Home</a></li>
            <li><a href="{{ route('visimisi') }}">Visi Misi Note</a></li>
            <li><a href="{{ route('tentang') }}">Tentang</a></li>
            <li><a href="{{ route('realisasi') }}">Realisasi</a></li>
            <li class="active"><a href="#">Kontak</a></li>
        </ul>
    </nav>

    <main class="main-content">
        
        <div class="page-title">
            <h1>Hubungi Kami</h1>
            <div class="bar"></div>
        </div>

        <div class="contact-grid">
            
            <div class="contact-info-card">
                <div class="info-header">
                    <h2>Mari Berdiskusi</h2>
                    <p>Punya pertanyaan atau ingin berkolaborasi dalam menjaga aksi konservasi laut? Hubungi tim kami kapan saja.</p>
                </div>

                <div class="info-details">
                    <div class="info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Jl. Siwalan Panji, Sidoarjo, Indonesia</span>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>info@lifebelowwater.org</span>
                    </div>
                    <div class="info-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>+62 12 3456 7890</span>
                    </div>
                </div>

                <div class="social-links">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="contact-form-card">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Pesan berhasil terkirim! (Demo)');">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama_depan">Nama Depan</label>
                            <input type="text" id="nama_depan" required placeholder="Nama Depan">
                        </div>
                        <div class="form-group">
                            <label for="nama_belakang">Nama Belakang</label>
                            <input type="text" id="nama_belakang" required placeholder="Nama Belakang">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" required placeholder="Nama@email.com">
                    </div>

                    <div class="form-group">
                        <label for="subjek">Subjek Pesan</label>
                        <input type="text" id="subjek" required placeholder="Kolaborasi / Pertanyaan Umum">
                    </div>

                    <div class="form-group textarea-group">
                        <label for="pesan">Isi Pesan</label>
                        <textarea id="pesan" rows="5" required placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                </form>
            </div>

        </div>

    </main>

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

    <footer class="footer-dark">
        <div class="footer-content">
            <div class="footer-logo">
                <img src="/images/logo.png" alt="Logo Footer" style="height: 40px;">
                <h2 class="footer-logo-text">LIFE BELOW<br>WATER</h2>
            </div>
            <div class="social-links">
                <p style="font-size: 13px; color: rgba(255,255,255,0.7); margin-right: 15px; align-self: center;">Mari jaga samudra kita bersama.</p>
            </div>
        </div>
        <div class="footer-copyright">
            &copy; 2026 Life Below Water Project. Seluruh Hak Cipta Dilindungi.
        </div>
    </footer>

</body>
</html>