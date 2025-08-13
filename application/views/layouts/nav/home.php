<!-- Topbar Start -->
<div class="container-fluid bg-light p-0">
  <div class="row gx-0 d-none d-lg-flex">
      <div class="col-lg-7 px-5 text-start">
          <div class="h-100 d-inline-flex align-items-center py-3 me-4">
              <small class="fa fa-map-marker-alt text-primary me-2"></small>
              <small><?= $settings['address'] ?></small>
          </div>
      </div>
      <div class="col-lg-5 px-5 text-end">
          <div class="h-100 d-inline-flex align-items-center py-3 me-4">
              <small class="fa fa-phone-alt text-primary me-2"></small>
              <small><?= $settings['telepon'] ?></small>
          </div>
          <div class="h-100 d-inline-flex align-items-center">
              <a class="btn btn-sm-square bg-white text-primary me-1" href="<?= $settings['facebook'] ?>"><i class="fab fa-facebook-f"></i></a>
              <a class="btn btn-sm-square bg-white text-primary me-1" href="<?= $settings['twitter'] ?>"><i class="fab fa-twitter"></i></a>
              <a class="btn btn-sm-square bg-white text-primary me-1" href="<?= $settings['linkedin'] ?>"><i class="fab fa-linkedin-in"></i></a>
              <a class="btn btn-sm-square bg-white text-primary me-0" href="<?= $settings['instagram'] ?>"><i class="fab fa-instagram"></i></a>
          </div>
      </div>
  </div>
</div>
<!-- Topbar End -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
  <a href="<?= base_url() ?>" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
    <h2 class="m-0 text-primary"><i class="fa <?= $settings['web_icon'] ?> me-3"></i><?= $settings['web_title'] ?></h2>
  </a>
  <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarCollapse">
    <div class="navbar-nav ms-auto p-4 p-lg-0">
        <a href="<?= base_url() ?>" class="nav-item nav-link <?= !isset($active) ? 'active' : '' ?>">Home</a>
        <a href="<?= base_url() ?>about" class="nav-item nav-link <?= $active === 'about' ? 'active' : '' ?>">About</a>
        <a href="<?= base_url() ?>services" class="nav-item nav-link <?= $active === 'services' ? 'active' : '' ?>">Services</a>
        <a href="<?= base_url() ?>contact" class="nav-item nav-link <?= $active === 'contact' ? 'active' : '' ?>">Contact</a>
        <?php if($this->user): ?>
        <a href="<?= base_url() ?>bookings" class="nav-item nav-link <?= $active === 'bookings' ? 'active' : '' ?>">Bookings</a>
        <a href="<?= base_url() ?>profile" class="nav-item nav-link <?= $active === 'profile' ? 'active' : '' ?>">Profile</a>
        <?php endif ?>
    </div>
    <?php if(!$this->user): ?>
    <a href="<?= base_url() ?>login" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Login<i class="fa fa-arrow-right ms-3"></i></a>
    <?php else: ?>
    <a href="<?= base_url() ?>logout" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Logout<i class="fa fa-arrow-right ms-3"></i></a>
    <?php endif ?>
  </div>
</nav>