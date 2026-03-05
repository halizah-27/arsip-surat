<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengarsipan Surat - Polres Pangandaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: #1a5490 !important;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-brand .logo {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand .logo img {
            width: 35px;
            height: 35px;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 30px;
            border-radius: 25px;
            border: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 100px 0 50px 0;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 6s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: white;
            color: #667eea;
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            color: #667eea;
        }

        .btn-hero-secondary {
            background: transparent;
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            border: 2px solid white;
            transition: all 0.3s;
        }

        .btn-hero-secondary:hover {
            background: white;
            color: #667eea;
        }

        .hero-image {
            position: relative;
            z-index: 1;
        }

        .hero-image img {
            width: 100%;
            max-width: 550px;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.3));
            animation: floatImage 4s ease-in-out infinite;
        }

        @keyframes floatImage {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: #f8f9fa;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1a5490;
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #c3ab14ff 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        .feature-card h4 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1a5490;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #1a5490 0%, #0d3a6b 100%);
            padding: 80px 0;
            color: white;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-content {
            margin-bottom: 2rem;
        }

        .footer h5 {
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .footer p, .footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            line-height: 2;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
           <a class="navbar-brand" href="{{ route('landing') }}" style="color: #000;">

    <div class="logo">
        <img src="{{ asset('images/logo-polres.png') }}" alt="Logo Polres">
    </div>

    <span style="color: #000;">SDM Polres Pangandaran</span>
</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
    <a href="{{ route('login') }}" class="btn btn-login" 
       style="background: linear-gradient(135deg, #f4a300, #ffcc33); border: none; color: white;">
        <i class="bi bi-box-arrow-in-right me-2"></i>Login
    </a>
</li>
                </ul>
            </div>
        </div>
    </nav>

   <!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, #f4a300, #ffcc33); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1>Sistem Pengarsipan Surat Digital</h1>
                <p>Kelola arsip surat Polres Pangandaran dengan mudah, cepat, dan terorganisir. Sistem modern untuk manajemen dokumen yang efisien.</p>
            </div>
            <div class="col-lg-6 hero-image text-center mt-5 mt-lg-0">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400'%3E%3Crect x='50' y='80' width='300' height='240' rx='20' fill='white' opacity='0.9'/%3E%3Crect x='80' y='110' width='240' height='20' rx='5' fill='%23667eea'/%3E%3Crect x='80' y='150' width='180' height='15' rx='5' fill='%23999'/%3E%3Crect x='80' y='180' width='200' height='15' rx='5' fill='%23999'/%3E%3Crect x='80' y='210' width='150' height='15' rx='5' fill='%23999'/%3E%3Ccircle cx='100' cy='260' r='15' fill='%2364dd17'/%3E%3Ctext x='130' y='268' fill='%23333' font-size='16'>Terverifikasi</text>%3C/svg%3E" alt="Dashboard Preview">
            </div>
        </div>
    </div>
</section>


    <!-- About Section -->
    <section class="features-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4" style="color: #01060bff; font-weight: 800;">Tentang Sistem</h2>
                    <p class="mb-4" style="font-size: 1.1rem; line-height: 1.8; color: #666;">
                        Sistem Pengarsipan Surat Digital Polres Pangandaran adalah solusi modern untuk mengelola dokumen dan surat dengan lebih efisien. Dikembangkan khusus untuk memenuhi kebutuhan administrasi Polres Pangandaran dalam mengelola arsip surat SDM.
                    </p>
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Manajemen arsip surat yang terorganisir</span>
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Interface yang user-friendly dan mudah digunakan</span>
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Sistem keamanan berlapis untuk melindungi data</span>
                    </div>
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Support berbagai format dokumen (PDF, JPG, PNG)</span>
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-hero-primary" 
   style="background: linear-gradient(135deg, #fdd553ff 0%, #e37729ff 100%); color: #000;">
    <i class="bi bi-box-arrow-in-right me-2"></i>Akses Sistem
</a>
                </div>
                <div class="col-lg-6">
                    <div class="card" style="border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1); border-radius: 20px; overflow: hidden;">
                        <div class="card-body p-5">
                            <h5 class="mb-4" style="color: #2973e3ff ; font-weight: 700;">
                                <i class="bi bi-building me-2"></i>Polres Pangandaran
                            </h5>
                            <p style="color: #666; line-height: 1.8;">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <strong>Alamat:</strong><br>
                                Jl. Raya Cijulang No.69, Wonoharjo, Kec. Pangandaran, Kab. Pangandaran, Jawa Barat 46396
                            </p>
                            <hr>
                            <p style="color: #666; line-height: 1.8;">
                                <i class="bi bi-telephone-fill text-primary me-2"></i>
                                <strong>Kontak:</strong><br>
                                 0812 123456
                            </p>
                            <hr>
                            <p style="color: #666; line-height: 1.8;">
                                <i class="bi bi-envelope-fill text-success me-2"></i>
                                <strong>Email:</strong><br>
                                admin@polrespangandaran.id
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row footer-content">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5><i class="bi bi-shield-check me-2"></i>Polres Pangandaran</h5>
                    <p>Sistem Pengarsipan Surat Digital untuk memudahkan manajemen dokumen dan administrasi.</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5>Link Cepat</h5>
                    <p><a href="{{ route('login') }}">Login</a></p>
                    <p><a href="#about">Tentang</a></p>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <p>
                        <i class="bi bi-geo-alt me-2"></i>Pangandaran, Jawa Barat
                    </p>
                    <p>
                        <i class="bi bi-envelope me-2"></i>admin@polrespangandaran.id
                    </p>
                    <p>
                        <i class="bi bi-telephone me-2"></i> 0812 123456
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">&copy; {{ date('Y') }} Polres Pangandaran. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 1)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });
    </script>
</body>
</html>