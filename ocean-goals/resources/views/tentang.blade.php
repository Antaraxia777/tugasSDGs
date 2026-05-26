<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Tentang</title>
    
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
            background-color: #ffffff;
            color: #333;
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR ATAS (HORIZONTAL) --- */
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
            gap: 15px;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.2;
            color: #0c3c60;
            text-transform: uppercase;
            letter-spacing: 1px;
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
            letter-spacing: 1px;
            opacity: 0.8;
            transition: color 0.3s, opacity 0.3s, transform 0.3s;
            display: inline-block;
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

        /* --- WRAPPER KONTEN --- */
        .main-content {
            flex: 1;
            margin-top: 90px; 
            position: relative;
            width: 100%;
        }

        /* --- BANNER ATAS (HERO DENGAN MASKING GELOMBANG) --- */
        .hero-banner {
            height: 380px;
            width: 100%;
            background-image: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.1)), url('/images/bg-tentang.jpeg');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            padding-left: 8%;
        }

        .hero-banner h1 {
            color: white;
            font-size: 64px;
            font-weight: 700;
            line-height: 1.1;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }

        /* --- BAGIAN PENGANTAR TENGAH --- */
        .intro-section {
            text-align: center;
            padding: 40px 10% 20px 10%;
            max-width: 900px;
            margin: 0 auto;
        }

        /* Style untuk container logo baru */
        .wave-icon-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px; /* Jarak pas antara logo dan judul */
        }

        /* Style untuk gambar logo */
        .logo-mid-img {
            height: 80px; /* Ukuran icon logo yang ideal */
            width: auto;
            object-fit: contain;
        }

        .intro-section h2 {
            font-size: 32px;
            color: #1a202c;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .intro-section p {
            font-size: 15px;
            color: #4a5568;
            line-height: 1.6;
        }

        /* --- GRID KARTU (BAWAH) --- */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            padding: 20px 5% 60px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .info-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #edf2f7;
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .card-icon-wrapper {
            width: 60px;
            height: 60px;
            background-color: #ebf8ff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px auto;
        }

        .card-icon-wrapper i {
            color: #3182ce;
            font-size: 24px;
        }

        .info-card h3 {
            font-size: 16px;
            color: #1a202c;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .info-card p {
            font-size: 13px;
            color: #718096;
            line-height: 1.5;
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
            <h2 class="logo-text">LIFE BELOW<br>WATER</h2>
        </div>
        
        <ul class="nav-links">
            <li><a href="{{ route('dashboard') }}">Home</a></li>
            <li><a href="{{ route('visimisi') }}">Visi Misi Note</a></li>
            <li class="active"><a href="#">Tentang</a></li>
            <li><a href="{{ route('realisasi') }}">Realisasi</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>
    </nav>

    <main class="main-content">
        
        <div class="hero-banner">
            <h1>Life Below<br>Water</h1>
        </div>

        <div class="intro-section">
            <div class="wave-icon-container">
                <img src="/images/logo.png" alt="Logo Life Below Water" class="logo-mid-img">
            </div>
            <h2>Mengapa ini penting?</h2>
            <p>Laut merupakan sumber kehidupan bagi manusia dan planet kita.<br>
            Laut menghasilkan oksigen, mengatur iklim, menjadi sumber pangan, mata pencaharian, dan keanekaragaman hayati.</p>
        </div>

        <div class="cards-grid">
            
            <div class="info-card">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-cloud-sun-rain"></i>
                </div>
                <h3>Penghasil Oksigen</h3>
                <p>Laut menghasilkan lebih dari 50% oksigen yang kita hirup.</p>
            </div>

            <div class="info-card">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-fish-fins"></i>
                </div>
                <h3>Sumber Kehidupan</h3>
                <p>Lebih dari 3 miliar orang bergantung pada laut sebagai sumber protein.</p>
            </div>

            <div class="info-card">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>Pengatur Iklim</h3>
                <p>Laut menyerap 30% karbon dioksida dan 90% panas berlebih dari aktivitas manusia.</p>
            </div>

            <div class="info-card">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-shrimp"></i>
                </div>
                <h3>Keanekaragaman Hayati</h3>
                <p>Laut adalah rumah bagi jutaan spesies dan ekosistem yang menakjubkan.</p>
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
</body>
</html>