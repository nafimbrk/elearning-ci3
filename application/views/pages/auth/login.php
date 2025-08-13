<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Page</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nerko+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: 'Poppins', sans-serif;
    }

    .slideshow-bg {
      position: fixed;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      z-index: -1;
    }

    .slideshow-bg img {
      position: absolute;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      animation: slideFade 10s infinite;
    }

    .slideshow-bg img:nth-child(1) { animation-delay: 0s; }
    .slideshow-bg img:nth-child(2) { animation-delay: 3s; }
    .slideshow-bg img:nth-child(3) { animation-delay: 6s; }

    @keyframes slideFade {
      0% { opacity: 0; }
      10% { opacity: 1; }
      30% { opacity: 1; }
      40% { opacity: 0; }
      100% { opacity: 0; }
    }

    .app {
      position: relative;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
    }

    .card {
      padding: 20px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      width: 30%;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      z-index: 1;
    }

    .card-header {
      padding: 20px 10px;
      text-align: center;
      font-weight: bold;
      font-size: 28px;
      color: #333;
      margin-bottom: 30px;
    }

    .input {
      padding: 5px 20px;
      display: flex;
      align-items: center;
      border: 1px solid gainsboro;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    input {
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 10px;
      outline: none;
      width: 100%;
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #5cb85c;
    }

    button {
      padding: 10px 15px;
      width: 100%;
      background: #5cb85c;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #4cae4c;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      margin-top: 20px;
    }

    .social-icons a {
      margin: 0 10px;
      color: #5cb85c;
      font-size: 24px;
      transition: color 0.3s;
    }

    .social-icons a:hover {
      color: #4cae4c;
    }

    @media screen and (max-width: 600px) {
      .card {
        width: 90%;
      }
    }
  </style>
</head>
<body>

  <!-- Slideshow Background -->
  <div class="slideshow-bg">
  <img src="https://i.ytimg.com/vi/ylNI1jz6GM4/maxresdefault.jpg" alt="slide1">
    <img src="https://www.sttpyk.ac.id/wp-content/uploads/2023/10/Perdana-4.jpg" alt="slide2">
    <img src="https://www.sttpyk.ac.id/wp-content/uploads/2025/04/WhatsApp-Image-2025-04-10-at-10.27.44.jpeg" alt="slide3">
  </div>
  <div class="app">
    <div class="icon">
      <a href="<?= base_url() ?>" class="navbar-brand d-flex align-items-center flex-column">
        <img src="<?= base_url('assets/uploads/').$setting_data['web_icon'] ?>" style="width: 120px;height: auto;object-fit: cover;"><br>
      </a>
    </div>
    <form class="card" method="post">
      <div class="card-header">E-Learning</div>
      <div class="input">
        <i class="fas fa-user"></i>
        <input name="username" id="username" placeholder="Masukan username...">
      </div>
      <div class="input">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" id="password" placeholder="Masukan password...">
      </div>
      <div class="submit">
        <button>Login</button>
      </div>
      <div class="mt-3 text-center">
        <a href="<?= base_url() ?>" class="btn btn-outline-secondary" style="width: 100%; border-radius: 10px;">
          <i class="bi bi-arrow-left"></i> Kembali ke Landing Page
        </a>
      </div>
      <div class="social-icons">
        <a href="https://www.bing.com/ck/a?!&&p=d9b63a1c34dd6a3b9259ae46f2b30a28cb2a24eaa04fc136e9e289109f64b0f6JmltdHM9MTc0OTk0NTYwMA&ptn=3&ver=2&hsh=4&fclid=33634fb5-f92b-63b9-0766-5ba1f81e62cb&psq=facebook+stt+payakumbuh&u=a1aHR0cHM6Ly93d3cuZmFjZWJvb2suY29tL3Nla29sYWh0aW5nZ2l0ZWtub2xvZ2lwYXlha3VtYnVoLw&ntb=1" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.bing.com/ck/a?!&&p=375a1b963356a9c360db6711d4c63ae13df603049990838c420136e8bdee6090JmltdHM9MTc0OTk0NTYwMA&ptn=3&ver=2&hsh=4&fclid=33634fb5-f92b-63b9-0766-5ba1f81e62cb&psq=instagram+stt+payakumbuh&u=a1aHR0cHM6Ly93d3cuaW5zdGFncmFtLmNvbS9zdHRfcGF5YWt1bWJ1aF9vZmZpY2lhbC8&ntb=1" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>

      </div>
    </form>
  </div>
</body>
<?php if($this->session->flashdata('success')): ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript">
    Swal.fire({title:'Success',text:'Pendaftaran berhasil, silahkan login!',icon:'success'});
  </script>
  <?php endif ?>
  <?php if($this->session->flashdata('error')): ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript">
    Swal.fire({title:'Error',text:'<?= $this->session->flashdata('error') ?>',icon:'error'});
  </script>
  <?php endif ?>
</body>
</html>