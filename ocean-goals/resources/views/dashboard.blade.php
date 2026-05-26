<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Dashboard Presisi</title>
    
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
            background-color: #0f376b; /* Warna abu-abu terang sesuai gambar */
        }

        /* --- BACKGROUND UTAMA --- */
        .dashboard-wrapper {
            display: flex;
            width: 100%;
            height: 100%;
            /* BISA KAMU KASI BG SENDIRI DI SINI */
            background-image: url('/images/bg-dashboard.jpeg');
            background-size: cover;
            background-position: center;
            position: relative;
        }

        /* --- SIDEBAR MENU (KIRI) --- */
        .sidebar {
            width: 300px;
            padding: 50px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 60px;
        }

        .logo-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.2;
            color: #1568a8; /* Biru tua sesuai gambar */
            text-transform: uppercase;
        }

        .nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .nav-list li a {
            text-decoration: none;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.8;
            transition: color 0.3s, opacity 0.3s, transform 0.3s;
            display: inline-block;
        }

        .nav-list li.active a {
            color: #0c3c60;
            opacity: 1;
        }

        .nav-list li a:hover {
            color: #0c3c60;
            opacity: 1;
            border-bottom: 2px solid #005691;
            padding-bottom: 2px;
            width: fit-content;
            transform: translateX(8px);
        }

        /* --- AREA UTAMA KONTEN & GEOMETRI --- */
        .content-body {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding-right: 10%; /* Biar posisi agak ke kanan sesuai gambar */
        }

        /* --- GRID GEOMETRI DIAGONAL UTAMA --- */
        .diagonal-matrix {
            display: grid;
            /* Kolom 1-2 kecil, Kolom 3 BESAR, Kolom 4-5 kecil */
            grid-template-columns: 90px 90px 320px 90px 90px;
            /* Baris menyesuaikan ukuran kolom agar tetap persegi */
            grid-template-rows: 320px; 
            align-items: center;
            transform: rotate(-45deg); /* Diputar miring diagonal */
            gap: 0;
            z-index: 2;
        }

        /* Base style untuk semua kotak */
        .geo-box {
            border: 1.5px solid #ffffff; /* Warna garis biru tua tipis */
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            background-color: transparent;
        }

        /* KOTAK KECIL (Kiri-Bawah & Kanan-Atas) */
        .box-small {
            height: 90px; /* Di-force biar jadi persegi kecil */
            width: 90px;
            align-self: center; /* Menjaga posisi tetap di tengah garis */
        }

        /* KOTAK TENGAH YANG BESAR */
        .box-main {
            height: 320px;
            width: 320px;
            padding: 40px;
            text-align: center;
        }

        /* --- KONTEN DI DALAM KOTAK (Diputar balik agar lurus) --- */
        .headline-text {
            transform: rotate(45deg); /* Diputar balik +45 agar teks horizontal */
            font-size: 26px;
            font-weight: 700;
            color: #0c3c60;
            line-height: 1.5;
            letter-spacing: 1px;
            text-transform: uppercase;
            width: 340px; /* Memaksa teks memanjang horizontal keluar kotak sedikit */
        }

        .label-ksdkn {
            transform: rotate(45deg);
            font-size: 12px;
            font-weight: 600;
            color: #0c3c60;
            letter-spacing: 1px;
        }


    </style>
</head>
<body>

    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="logo-box">
                <img src="/images/logo.png" alt="Logo" class="logo-img" onerror="this.onerror=null; this.src='/images/logo.jpg';">
                <h2 class="logo-text">LIFE BELOW<br>WATER</h2>
            </div>
            
            <ul class="nav-list">
                <li class="active"><a href="#">Home</a></li>
                <li><a href="{{ route('visimisi') }}">Visi Misi Note</a></li>
                <li><a href="{{ route('tentang') }}">Tentang</a></li>
                <li><a href="{{ route('realisasi') }}">Realisasi</a></li>
                <li><a href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
        </aside>

        <main class="content-body">

            <div class="diagonal-matrix">
                
                <div class="geo-box box-small">
                    <div class="turtle-icon">
                        <i class="fas fa-turtle"></i>
                    </div>
                </div>

                <div class="geo-box box-small">
                    <span class="label-ksdkn">KSDKN</span>
                </div>

                <div class="geo-box box-main">
                    <div class="headline-text">
                        EKSPLORASI SAMUDRA<br>DAN EKOSISTEM LAUT
                    </div>
                </div>

                <div class="geo-box box-small">
                    <span class="label-ksdkn">KSDKN</span>
                </div>

                <div class="geo-box box-small"></div>

            <div class="star-decoration">
                <i class="fa-solid fa-sparkles"></i>
            </div>

        </main>

    </div>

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