<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Visi Misi</title>
    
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
            gap: 12px;
        }

        .logo-text {
            font-size: 16px;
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

        /* --- CONTAINER UTAMA --- */
        .main-content {
            flex: 1;
            margin-top: 90px;
            width: 100%;
            padding: 60px 10%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- LOGO TENGAH ATAS --- */
        .logo-center-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
        }

        .logo-center-img {
            height: 65px;
            width: auto;
            object-fit: contain;
        }

        /* --- SECTION VISI --- */
        .visi-section {
            text-align: center;
            max-width: 800px;
            margin-bottom: 60px;
        }

        .visi-section h2 {
            font-size: 14px;
            color: #005691;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .visi-section p {
            font-size: 24px;
            color: #0c3c60;
            font-weight: 600;
            line-height: 1.5;
        }

        /* --- SECTION MISI (GRID 3 KOLOM) --- */
        .misi-container {
            width: 100%;
            max-width: 1200px;
        }

        .misi-header {
            text-align: center;
            font-size: 14px;
            color: #005691;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .misi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .misi-card {
            background: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 16px;
            padding: 40px 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
        }

        .misi-card:hover {
            transform: translateY(-5px);
        }

        /* Angka Transparan Besar di Pojok Kanan Atas Kartu */
        .misi-number {
            position: absolute;
            top: 15px;
            right: 25px;
            font-size: 48px;
            font-weight: 700;
            color: rgba(12, 60, 96, 0.05);
        }

        .misi-card h3 {
            font-size: 18px;
            color: #0c3c60;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .misi-card p {
            font-size: 14px;
            color: #555;
            line-height: 1.6;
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
            <img src="/images/logo.png" alt="Logo" style="height: 45px; width: auto; object-fit: contain;">
            <h2 class="logo-text">LIFE BELOW<br>WATER</h2>
        </div>
        
        <ul class="nav-links">
            <li><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="active"><a href="#">Visi Misi Note</a></li>
            <li><a href="{{ route('tentang') }}">Tentang</a></li>
            <li><a href="{{ route('realisasi') }}">Realisasi</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>
    </nav>

    <main class="main-content">
        
        <div class="logo-center-container">
            <img src="/images/logo.png" alt="Logo Center" class="logo-center-img">
        </div>

        <section class="visi-section">
            <h2>Visi Utama</h2>
            <p>"Menjadi pelopor utama dalam pelestarian ekosistem laut yang berkelanjutan demi menjamin kehidupan generasi mendatang."</p>
        </section>

        <section class="misi-container">
            <h2 class="misi-header">Misi Kami</h2>
            
            <div class="misi-grid">
                
                <div class="misi-card">
                    <div class="misi-number">01</div>
                    <h3>Konservasi Habitat</h3>
                    <p>Melindungi dan memulihkan wilayah perairan laut, terumbu karang, serta hutan bakau dari kerusakan akibat aktivitas manusia.</p>
                </div>

                <div class="misi-card">
                    <div class="misi-number">02</div>
                    <h3>Edukasi Masyarakat</h3>
                    <p>Meningkatkan kesadaran masyarakat global akan pentingnya menjaga kebersihan laut dan mengurangi pencemaran limbah plastik.</p>
                </div>

                <div class="misi-card">
                    <div class="misi-number">03</div>
                    <h3>Pemanfaatan Lestari</h3>
                    <p>Mendorong regulasi penangkapan ikan yang bertanggung jawab guna menjaga keseimbangan populasi biota bawah laut.</p>
                </div>

            </div>
        </section>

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