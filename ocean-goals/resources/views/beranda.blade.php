<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Below Water - Beranda</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@1,500&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            width: 100%;
            font-family: 'Montserrat', sans-serif;
        }

        /* --- BACKGROUND SECTION --- */
        .hero-section {
            height: 100vh;
            width: 100%;
            /* GANTI NAMA FILE GAMBAR DI SINI */
            background-image: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.1)), url('/images/bg-beranda.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }

        .container {
            padding: 20px;
        }

        /* --- TEXT STYLES --- */
        .title {
            font-size: 72px; /* Ukuran besar sesuai gambar */
            font-weight: 700;
            letter-spacing: 10px;
            text-transform: uppercase;
            margin-bottom: 10px;
            /* Efek shadow agar teks terlihat di background terang */
            text-shadow: 2px 4px 10px rgba(0, 0, 0, 0.3);
            color: rgba(255, 255, 255, 0.95);
        }

        .subtitle {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 24px;
            margin-bottom: 40px;
            text-shadow: 1px 2px 5px rgba(0, 0, 0, 0.3);
            opacity: 0.9;
        }

        /* --- BUTTON STYLE --- */
        .btn-explore {
            display: inline-block;
            padding: 15px 45px;
            background-color: #559e99; /* Warna hijau toska sesuai gambar */
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            border-radius: 50px; /* Membuat tombol lonjong sempurna */
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: 2px solid transparent;
        }

        .btn-explore:hover {
            background-color: #43817d;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        /* Responsive untuk HP */
        @media (max-width: 768px) {
            .title {
                font-size: 40px;
                letter-spacing: 5px;
            }
            .subtitle {
                font-size: 18px;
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

    <section class="hero-section">
        <div class="container">
            <h1 class="title">Life Below Water</h1>
            <p class="subtitle">Napas Dunia dimulai dari Kedalaman Biru.</p>
            
            <a href="{{ route('dashboard') }}" class="btn-explore">Mulai Menjelajah</a>
        </div>
    </section>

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