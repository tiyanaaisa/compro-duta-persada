<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. DUTA PERSADA INDORAYA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-building"></i> PT. DUTA PERSADA INDORAYA
            </a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#services">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#projects">Proyek</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="#contact">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
   <section class="hero-section" id="home">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-4">Mitra Terpercaya dalam Mewujudkan Pembangunan Berkualitas</h1>
        <p class="lead mb-5">Menghadirkan Kualitas dan Kepuasan dalam Setiap Pembangunan</p>
        <a href="#contact" class="btn btn-danger btn-lg px-4">Hubungi Kami</a>
    </div>
</section>


    <!-- About Section -->
    <section class="py-5" id="about">
        <div class="container py-5">
            <h2 class="section-title">Tentang Perusahaan</h2>
            <div class="row">
                <div class="col-lg-6">
                    <p class="lead">PT. Duta Persada Indoraya merupakan perusahaan konstruksi yang telah beroperasi sejak tahun 2018. Kami berfokus pada pembangunan gedung dan telah dipercaya menangani berbagai proyek dari instansi pemerintah maupun sektor swasta.</p>
                    <p>Dengan dukungan tim yang kompeten serta pemanfaatan teknologi modern, kami senantiasa memberikan layanan terbaik yang disesuaikan dengan kebutuhan klien. Komitmen terhadap kualitas, ketepatan, dan kepuasan pelanggan adalah prioritas utama dalam setiap layanan yang kami berikan.</p>
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle p-3 text-white me-3">
                                    <i class="fas fa-medal fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">7+ Tahun</h5>
                                    <small>Pengalaman</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger rounded-circle p-3 text-white me-3">
                                    <i class="fas fa-project-diagram fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">50+ Proyek</h5>
                                    <small>Terselesaikan</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="images/pipa.png" alt="Tim konstruksi profesional sedang merencanakan proyek di kantor modern" class="img-fluid rounded shadow">
                </div>
            </div>
            
            <!-- Visi Misi -->
            <div class="row mt-5">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="fas fa-eye fa-3x text-danger mb-3"></i>
                            </div>
                            <h4 class="card-title text-center">Visi</h4>
                            <p class="card-text text-center">Menjadi perusahaan konstruksi terkemuka, yang selalu berinovasi dan mengutamakan kepuasan klien melalui kualitas konstruksi bangunan serta pelayanan publik.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="fas fa-bullseye fa-3x text-danger mb-3"></i>
                            </div>
                            <h4 class="card-title text-center">Misi</h4>
                            <ul>
                                <li> Memenuhi kebutuhan masyarakat dan institusi akan perumahan dan jasa pembangunan lainnya</li><li>Selalu melakukan perubahan sesuai nilai-nilai perkembangan pembangunan di dunia modern</li><li>Memberikan kepuasan kepada klien dengan standar kualitas tinggi</li><li> Menjadi mitra pembangunan Nasional dan sekaligus meningkatkan kesejahteraan masyarakat melaluipenyediaan lapangan kerja</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5 bg-light" id="services">
        <div class="container py-5">
            <h2 class="section-title">Layanan Kami</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body text-center">
                            <i class="fas fa-building fa-3x text-danger mb-4"></i>
                            <h4 class="card-title">Konstruksi Gedung</h4>
                            <p class="card-text">Pelaksanaan pembangunan konstruksi dari awal hingga akhir dengan mengedepankan kualitas terbaik.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body text-center">
                            <i class="fas fa-home fa-3x text-danger mb-4"></i>
                            <h4 class="card-title">Renovasi</h4>
                            <p class="card-text">Solusi renovasi bangunan untuk meningkatkan fungsionalitas dan nilai properti Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body text-center">
                            <i class="fas fa-drafting-compass fa-3x text-danger mb-4"></i>
                            <h4 class="card-title">Real Estate</h4>
                            <p class="card-text">Jasa desain bangunan profesional dengan sentuhan kreatif dan fungsional.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body text-center">
                            <i class="fas fa-tools fa-3x text-danger mb-4"></i>
                            <h4 class="card-title">Konstruksi Bangunan Sipil</h4>
                            <p class="card-text">Pelaksanaan konstruksi sipil dengan standar kualitas tertinggi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 services-card">
                        <div class="card-body text-center">
                            <i class="fas fa-project-diagram fa-3x text-danger mb-4"></i>
                            <h4 class="card-title">Perdagangan</h4>
                            <p class="card-text">Kami menyediakan berbagai macam bahan dan material berkualitas tinggi untuk kebutuhan konstruksi, industri, dan otomotif.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="py-5" id="projects">
        <div class="container py-5">
            <h2 class="section-title">Proyek Kami</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="project-card">
                        <img src="images/pipa.png" alt="pemasangan pipa pt big" class="img-fluid w-100">
                        <div class="project-overlay">
                            <h4>Pemasangan Pipa PT. BIG</h4>
                            <p>Diselesaikan: 2024</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="project-card">
                        <img src="images/gereja.png" alt="Proyek perumahan mewah dengan landscape taman tropis di Bandung" class="img-fluid w-100">
                        <div class="project-overlay">
                            <h4>Pembangunan Gereja GKPS Denpasar</h4>
                            <p>Diselesaikan: 2024</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="project-card">
                        <img src="images/perkayuan.png" alt="Service TPK" class="img-fluid d-block w-100">

                        <div class="project-overlay">
                            <h4>Service Peralatan TPK</h4>
                            <p>Diselesaikan: 2021</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="project-card">
                        <img src="images/PPATK.png" alt="Pembangunan kantor PPATK" class="img-fluid w-100">
                        <div class="project-overlay">
                            <h4>Pembangunan Kantor PPATK</h4>
                            <p>Diselesaikan: 2022</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="project-card">
                        <img src="images/sipil.png" alt="Pembangunan Rumah Dinas Lurah" class="img-fluid w-100">
                        <div class="project-overlay">
                            <h4>Pembangunan Rumah Dinas Lurah</h4>
                            <p>Diselesaikan: 2022</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="project-card">
                        <img src="images/cor.png" alt="Pengecoran Jalan Kabupaten Bekasi" class="img-fluid w-100">
                        <div class="project-overlay">
                            <h4>Pengecoran Jalan Kabupaten Bekasi</h4>
                            <p>Diselesaikan: 2022</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5 bg-light" id="contact">
        <div class="container py-5">
            <h2 class="section-title">Hubungi Kami</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Informasi Kontak</h4>
                            <div class="contact-info mb-4">
                                <p><i class="fas fa-map-marker-alt"></i> Villa Mutiara Gading 2 Blok C.02 No. 12, Kelapa Gading</p>

                            <p>
                            <i class="fas fa-phone"></i>
                            <a href="https://wa.me/6285692819408?text=Halo%2C%20saya%20tertarik%20dengan%20layanan%20dari%20PT.%20Duta%20Persada%20Indoraya.%20Mohon%20informasinya%20lebih%20lanjut."
                                target="_blank"
                                class="text-black underline hover:text-blue-800 transition">
                                Hemat Silaban
                            </a>
                            </p>

                                <p><i class="fas fa-envelope"></i> cv.dutapersadaindoguna@yahoo.com</p>
                            </div>
                            <div class="social-media">
                                <a href="https://wa.me/6285819151497" class="btn btn-outline-info me-2"><i class="fab fa-whatsapp"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-md-start mb-4">
                <img src="images/logo_putih.png" alt="logo" style="height:40px; margin-right:20px">
                <strong>PT. DUTA PERSADA INDORAYA</strong>
                <p style="margin-top: 4px;">Perusahaan konstruksi terpercaya dengan pengalaman lebih dari 7 tahun di bidang pembangunan dan renovasi berbagai jenis properti.</p>
            </div>
            <div class="col-md-6 text-md-4 mb-4">
                <h5>Layanan</h5>
                <ul class="list-unstyled">
                    <li>Konstruksi Gedung</li>
                    <li>Renovasi</li>
                    <li>Real Estate</li>
                    <li>Konstruksi Bangunan Sipil</li>
                    <li>Perdagangan</li>
                </ul>
            </div>
            
        </div>
        <hr class="my-4 bg-light">
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="mb-0">&copy; 2025 PT. Duta Persada Indoraya. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Sticky navbar on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-shrink');
            } else {
                navbar.classList.remove('navbar-shrink');
            }
        });
    </script>
</body>
</html>
