<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Realisasi</title>
    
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
            background-color: #f4f7f9; /* Abu-abu kebiruan sangat muda */
            color: #333;
        }

        /* --- NAVBAR ATAS --- */
        .navbar-top {
            width: 100%;
            height: 80px;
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

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-top: 0;
            width: 100%;
        }

        /* --- HERO REALISASI (Dark Navy) --- */
        .realisasi-hero {
            background: linear-gradient(135deg, #0c3c60 0%, #002b49 100%);
            padding: 120px 10% 80px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .realisasi-hero h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }

        .realisasi-hero p {
            font-size: 16px;
            opacity: 0.8;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* --- STATISTIK (HIGHLIGHT NUMBERS) --- */
        .stats-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px; /* Turunkan sedikit dari hero */
            padding: 0 10%;
            position: relative;
            z-index: 5;
            transition: margin-top 0.3s ease;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 280px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-card i {
            font-size: 30px;
            color: #4fd1c5;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            font-size: 36px;
            color: #0c3c60;
            margin-bottom: 5px;
        }

        .stat-card span {
            font-size: 13px;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* --- PROJECTS SECTION (Combine Warna) --- */
        .projects-section {
            padding: 100px 10% 60px 10%;
            background-color: #f4f7f9;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h3 {
            font-size: 28px;
            color: #0c3c60;
            margin-bottom: 10px;
        }

        .section-title .bar {
            width: 60px;
            height: 4px;
            background: #0c3c60;
            margin: 0 auto;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .project-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            transition: transform 0.28s ease, box-shadow 0.28s ease;
            cursor: pointer;
        }

        /* Hover: lift, subtle scale and stronger shadow; image zoom */
        .project-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 18px 40px rgba(3,37,72,0.12);
        }

        .project-card .project-img {
            transition: transform 0.6s ease;
        }

        .project-card:hover .project-img {
            transform: scale(1.06);
        }

        .project-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .project-info {
            padding: 30px;
            background: #ffffff;
        }

        /* Mix Warna: Kartu Genap menggunakan warna Soft Blue */
        .project-card:nth-child(even) .project-info {
            background-color: #eef6fb; 
        }

        .project-info h4 {
            font-size: 18px;
            color: #0c3c60;
            margin-bottom: 10px;
        }

        .project-info p {
            font-size: 14px;
            color: #555;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .project-tag {
            font-size: 11px;
            font-weight: 700;
            background: #4fd1c5;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            width: fit-content;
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
            <li class="active"><a href="#">Realisasi</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
        </ul>
    </nav>

    <main class="main-content">
        
        <section class="realisasi-hero">
            <h1>Realisasi & Aksi Nyata</h1>
            <p>Kami tidak hanya berencana, kami bergerak. Inilah bukti nyata kontribusi kami dalam menjaga keberlangsungan ekosistem laut dunia.</p>
        </section>

        <section class="stats-container">
            <div class="stat-card">
                <i class="fa-solid fa-trash-can"></i>
                <h2>12.5T</h2>
                <span>Sampah Plastik Terangkat</span>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-leaf"></i>
                <h2>450+</h2>
                <span>Hektar Terumbu Karang</span>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-fish"></i>
                <h2>85%</h2>
                <span>Spesies Terlindungi</span>
            </div>
        </section>

        <section class="projects-section">
            <div class="section-title">
                <h3>Program Unggulan</h3>
                <div class="bar"></div>
            </div>

            <div class="project-grid">
                <div class="project-card">
                    <div class="project-img" style="background-image: url('https://images.unsplash.com/photo-1583212292454-1fe6229603b7?q=80&w=1000&auto=format&fit=crop');"></div>
                    <div class="project-info">
                        <div class="project-tag">KONSERVASI</div>
                        <h4>Restorasi Coral Triangle</h4>
                        <p>Penanaman kembali ribuan bibit terumbu karang di wilayah segitiga terumbu karang untuk mengembalikan habitat ikan.</p>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-img" style="background-image: url('https://images.unsplash.com/photo-1621451537084-482c73073a0f?q=80&w=1000&auto=format&fit=crop');"></div>
                    <div class="project-info">
                        <div class="project-tag">KEBERSIHAN</div>
                        <h4>Ocean Cleanup 2023</h4>
                        <p>Aksi pembersihan massal di pesisir pantai dan dasar laut yang melibatkan lebih dari 5.000 sukarelawan internasional.</p>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-img" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=1000&auto=format&fit=crop');"></div>
                    <div class="project-info">
                        <div class="project-tag">EDUKASI</div>
                        <h4>Marine Scholars</h4>
                        <p>Pemberian beasiswa penelitian bagi mahasiswa kelautan untuk menemukan inovasi teknologi ramah lingkungan di laut.</p>
                    </div>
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