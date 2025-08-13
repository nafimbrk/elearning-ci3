<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>E-Learning STT Payakumbuh</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #e9f5ef;
      color: #2d3e50;
    }

    .navbar {
      background-color: #198754;
    }

    .navbar-brand, .nav-link, .nav-link:hover {
      color: #fff !important;
    }

    .hero {
      background: linear-gradient(rgba(0,100,80,0.7), rgba(0,100,80,0.7)), url('https://www.sttpyk.ac.id/wp-content/uploads/2023/10/Perdana-4.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 100px 20px;
    }

    .btn-login {
      margin-top: 30px;
      padding: 12px 30px;
      font-weight: 500;
      background-color: #198754;
      border: none;
      border-radius: 50px;
      color: white;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background-color: #157347;
    }

    .features .card {
      border: none;
      border-radius: 16px;
      background-color: #f1fff6;
      transition: transform 0.3s ease;
    }

    .features .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    footer {
      background-color: #198754;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 0.9rem;
    }

    .section-title {
      font-weight: 600;
      margin-bottom: 40px;
      text-align: center;
    }

    .animate-on-scroll {
      opacity: 0;
    }

    .nav-link.active {
      font-weight: 600;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
    <img src="<?= base_url('assets/uploads/').$setting_data['web_icon'] ?>" style="width: 60px;height: auto;object-fit: cover;">
      <a class="navbar-brand fw-bold" href="#">STT Payakumbuh</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="#hero">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
          <li class="nav-item"><a class="nav-link btn btn-light btn-sm text-success ms-3" href="<?= base_url('login') ?>">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section id="hero" class="hero animate__animated animate__fadeIn">
    <div class="container">
      <h1 class="animate__animated animate__fadeInDown">Selamat Datang di Aplikasi E-Learning Program Studi D3-Teknik Komputer STT Payakumbuh</h1>
      <p class="animate__animated animate__fadeInUp">Platform digital untuk mahasiswa dan dosen dalam pembelajaran daring</p>
    </div>
  </section>

  <!-- FITUR -->
  <section id="fitur" class="py-5 features">
    <div class="container">
      <h2 class="section-title animate-on-scroll" data-animate="animate__fadeInUp">Fitur Unggulan</h2>
      <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-3 animate-on-scroll" data-animate="animate__fadeInLeft">
          <div class="card text-center p-4 h-100">
            <i class="fas fa-chalkboard-teacher fa-2x mb-3 text-success"></i>
            <h5>Pembelajaran Online</h5>
            <p>Kuliah daring fleksibel dan efisien langsung dari platform ini</p>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 animate-on-scroll" data-animate="animate__fadeInUp">
          <div class="card text-center p-4 h-100">
            <i class="fas fa-folder-open fa-2x mb-3 text-success"></i>
            <h5>Materi Tersusun</h5>
            <p>Materi kuliah tersedia lengkap dan dapat diakses kapan saja</p>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 animate-on-scroll" data-animate="animate__fadeInDown">
          <div class="card text-center p-4 h-100">
            <i class="fas fa-tasks fa-2x mb-3 text-success"></i>
            <h5>Manajemen Tugas</h5>
            <p>Tugas diberikan dan dikumpulkan secara online melalui sistem</p>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3 animate-on-scroll" data-animate="animate__fadeInRight">
          <div class="card text-center p-4 h-100">
            <i class="fas fa-check-circle fa-2x mb-3 text-success"></i>
            <h5>Penilaian</h5>
            <p>Nilai diberikan langsung dari dosen melalui sistem</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TENTANG -->
  <section id="tentang" class="py-5 bg-white animate-on-scroll" data-animate="animate__fadeInUp">
    <div class="container text-center">
      <h2 class="section-title">Tentang Aplikasi</h2>
      <p class="lead">Aplikasi ini dirancang untuk membantu mahasiswa dan dosen dalam proses pembelajaran berbasis digital secara interaktif, efisien, dan terstruktur. Mendukung transformasi kampus STT Payakumbuh menuju era digital</p>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="py-5 bg-light">
    <div class="container">
      <h2 class="section-title animate-on-scroll" data-animate="animate__fadeInUp">Pertanyaan Umum</h2>
      <div class="row">
        <div class="col-md-4 animate-on-scroll" data-animate="animate__fadeInLeft">
          <h5>Bagaimana dengan login?</h5>
          <p>Gunakan username dan password yang telah dibuat oleh admin, lalu klik tombol login</p>
        </div>
        <div class="col-md-4 animate-on-scroll" data-animate="animate__fadeInUp">
          <h5>Bagaimana akses materi?</h5>
          <p>Masuk ke kelas yang diikuti, lalu klik menu materi di dalamnya</p>
        </div>
        <div class="col-md-4 animate-on-scroll" data-animate="animate__fadeInRight">
          <h5>Apakah bisa kirim tugas?</h5>
          <p>Mahasiswa bisa mengunggah tugas langsung dari akun masing-masing</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="mt-5">
    <div class="container py-4">
      <div class="row">
        <div class="col-md-6 mb-3">
          <h5 class="fw-bold">Alamat Kampus</h5>
          <p class="mb-1">Sekolah Tinggi Teknologi Payakumbuh</p>
          <p class="mb-1">Jln. Khatib Sulaiman, Sawah Padang</p>
          <p class="mb-1">Payakumbuh Selatan, Sumatera Barat</p>
        </div>
        <div class="col-md-6 mb-3">
          <h5 class="fw-bold">Kontak Kami</h5>
          <p class="mb-1"><i class="fas fa-envelope me-2"></i>stt.payakumbuh@yahoo.com</p>
          <p class="mb-1"><i class="fas fa-phone me-2"></i>(0752) 796063</p>
          <p class="mb-1"><i class="fab fa-facebook me-2"></i>STT Payakumbuh</p>
        </div>
      </div>
      <hr class="border-top border-light" />
      <div class="text-center">
        &copy; <?= date('Y') ?> STT Payakumbuh - E-Learning. All rights reserved
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const anim = el.getAttribute('data-animate');
          el.classList.add('animate__animated', anim);
          el.style.opacity = 1;
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
      el.style.opacity = 0;
      observer.observe(el);
    });
  </script>
</body>
</html>
