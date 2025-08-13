<!DOCTYPE html>
<html lang="en">
<head>
    <title>Preview Page <?= $page_data['theme'] ?></title>
    
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Responsive Resume Template">
    <meta name="author" content="Xiaoying Riley at 3rd Wave Media">    
    <link rel="shortcut icon" href="favicon.ico"> 
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    
    <!-- FontAwesome JS-->
    <script defer src="assets/fontawesome/js/all.min.js"></script>
       
    <!-- Theme CSS -->  
    <link id="theme-style" rel="stylesheet" href="assets/css/pillar-1.css">


</head> 

<body>  
    <div class="pt-4 text-center pb-0 row justify-content-between resume-wrapper-inner mx-auto align-items-center">
      <div style="width:200px; text-align: left;">
        <i class="fa fa-play"></i><b style="margin-left:5px;">Preview cv <?= $page_data['theme'] ?></b>
      </div>
      <div style="width:auto;">
        <button class="btn btn-primary" style="width: 160px;" onclick="download_('png')"><i class="fa fa-download"></i><b style="margin-left:10px;">Download Png</b></button>
        <button class="btn btn-primary" style="width: 160px;" onclick="download_('pdf')"><i class="fa fa-download"></i><b style="margin-left:10px;">Download Pdf</b></button>
      </div>
    </div>
    <article class="resume-wrapper text-center position-relative">
      <div class="resume-wrapper-inner mx-auto text-start bg-white shadow-lg" id="content">
        <header class="resume-header pt-4 pt-md-0">
          <div class="row">
            <div class="col-block col-md-auto resume-picture-holder text-center text-md-start">
                <script>
                  const load_profile = (param)=>{
                    if(param.loaded_profile)
                      return;
                    const profile = localStorage.getItem(btoa('cvitae-profile-picture'));
                    param.src = profile;
                    param.loaded_profile = true;
                  }
                </script>
                <img class="picture" src="assets/images/profile.jpg" alt="" onload="load_profile(this)" style="height:100%;object-fit: cover;">
            </div><!--//col-->
            <div class="col">
              <div class="row p-4 justify-content-center justify-content-md-between">
                <div class="primary-info col-auto">
                  <h1 class="name mt-0 mb-1 text-white text-uppercase text-uppercase"><?= $page_data['name'] ?></h1>
                  <div class="title mb-3"><?= $page_data['role'] ?></div>
                  <ul class="list-unstyled">
                    <li class="mb-2"><a class="text-link" href="#"><i class="far fa-envelope fa-fw me-2" data-fa-transform="grow-3"></i><?= $page_data['email'] ?></a></li>
                    <li><a class="text-link" href="#"><i class="fas fa-mobile-alt fa-fw me-2" data-fa-transform="grow-6"></i><?= $page_data['hp'] ?></a></li>
                  </ul>
                </div><!--//primary-info-->
                <div class="secondary-info col-auto mt-2">
                  <ul class="resume-social list-unstyled">
                          <li class="mb-3"><a class="text-link" href="#"><span class="fa-container text-center me-2"><i class="fab fa-twitter fa-fw"></i></span><?= $page_data['twitter'] ?></a></li>
                          <li class="mb-3"><a class="text-link" href="#"><span class="fa-container text-center me-2"><i class="fab fa-github-alt fa-fw"></i></span><?= $page_data['github'] ?></a></li>
                          <li><a class="text-link" href="#"><span class="fa-container text-center me-2"><i class="fas fa-globe"></i></span><?= $page_data['web'] ?></a></li>
                  </ul>
                </div><!--//secondary-info-->
              </div><!--//row-->
              
            </div><!--//col-->
          </div><!--//row-->
        </header>
        <div class="resume-body p-5">
          <section class="resume-section summary-section mb-5">
            <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Tentang Saya</h2>
            <div class="resume-section-content">
              <p class="mb-0"><?= $page_data['description'] ?></p>
            </div>
          </section><!--//summary-section-->
          <div class="row">
            <div class="col-lg-9">
              <section class="resume-section experience-section mb-5">
                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Pengalaman Kerja</h2>
                <div class="resume-section-content">
                  <div class="resume-timeline position-relative">
                    <?php foreach($page_data['experiences'] as $item): ?>
                    <article class="resume-timeline-item position-relative">
                      <div class="resume-timeline-item-header mb-2">
                        <div class="d-flex flex-column flex-md-row">
                            <h3 class="resume-position-title font-weight-bold mb-1"><?= $item['name'] ?></h3>
                            <div class="resume-company-name ms-auto"><?= $item['at'] ?></div>
                        </div><!--//row-->
                        <div class="resume-position-time"><?= $item['when'] ?></div>
                      </div><!--//resume-timeline-item-header-->
                      <div class="resume-timeline-item-desc">
                        <p><?= $item['what'] ?></p>
                      </div><!--//resume-timeline-item-desc-->
                    </article><!--//resume-timeline-item-->
                    <?php endforeach ?>
                  </div><!--//resume-timeline-->
                </div>
              </section><!--//experience-section-->
            </div>
            <div class="col-lg-3">
              <section class="resume-section skills-section mb-5">
                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Skil Dan Keterampilan</h2>
                <div class="resume-section-content">
                    <div class="resume-skill-item">
                      <ul class="list-unstyled mb-4">
                        <?php foreach($page_data['skills'] as $item): ?>
                        <li class="mb-2">
                            <div class="resume-skill-name"><?= $item['name'] ?></div>
                          <div class="progress resume-progress">
                          <div class="progress-bar theme-progress-bar-dark" role="progressbar" style="width: 98%" aria-valuenow="<?= $item['level'] ?>" aria-valuemin="0" aria-valuemax="100">
                        </li>
                        <?php endforeach ?>
                        
                      </ul>
                    </div><!--//resume-skill-item-->
                </div><!--resume-section-content-->
              </section><!--//skills-section-->
              <section class="resume-section education-section mb-5">
                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Riwayat Pendidikan</h2>
                <div class="resume-section-content">
                  <ul class="list-unstyled">
                    <?php foreach($page_data['educations'] as $item): ?>
                    <li class="mb-2">
                        <div class="resume-degree font-weight-bold"><?= $item['what'] ?></div>
                        <div class="resume-degree-org"><?= $item['at'] ?></div>
                        <div class="resume-degree-time"><?= $item['when'] ?></div>
                    </li>
                    <?php endforeach ?>
                  </ul>
                </div>
              </section><!--//education-section-->
              <section class="resume-section reference-section mb-5">
                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Projek - Projek</h2>
                <div class="resume-section-content">
                  <ul class="list-unstyled resume-awards-list">
                    <?php foreach($page_data['projects'] as $item): ?>
                    <li class="mb-2 ps-4 position-relative">
                        <i class="resume-award-icon fas fa-circle position-absolute" data-fa-transform="shrink-2"></i>
                        <div class="resume-award-name"><?= $item['name'] ?></div>
                        <div class="resume-award-desc"><?= $item['detail'] ?></div>
                    </li>
                    <?php endforeach ?>
                  </ul>
                </div>
              </section><!--//interests-section-->
              <section class="resume-section language-section mb-5">
                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Bahasa</h2>
                <div class="resume-section-content">
                  <ul class="list-unstyled resume-lang-list">
                    <?php foreach($page_data['languages'] as $item): ?>
                    <li class="mb-2"><span class="resume-lang-name font-weight-bold"><?= $item ?></span></li>
                    <?php endforeach ?>
                  </ul>
                </div>
              </section><!--//language-section-->
              <section class="resume-section interests-section mb-5">
                <h2 class="resume-section-title text-uppercase font-weight-bold pb-3 mb-3">Ketertarikan</h2>
                <div class="resume-section-content">
                  <ul class="list-unstyled">
                    <?php foreach($page_data['interest'] as $item): ?>
                    <li class="mb-1"><?= $item ?></li>
                    <?php endforeach ?>
                  </ul>
                </div>
              </section><!--//interests-section-->
              
            </div>
          </div><!--//row-->
        </div><!--//resume-body-->
        
        
      </div>
    </article> 

    
    <footer class="footer text-center pt-2 pb-5">
      <!--/* This template is free as long as you keep the footer attribution link. If you'd like to use the template without the attribution link, you can buy the commercial license via our website: themes.3rdwavemedia.com Thank you for your support. :) */-->
        <small class="copyright">Designed with <span class="sr-only">love</span><i class="fas fa-heart"></i> by <a href="<?= base_url() ?>" target="_blank"><?= $settings['copy'] ?></a></small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@latest/dist/html2canvas.min.js"></script>
    <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
    <script type="text/javascript">
      const cv_element = document.querySelector("#content");
      const download_ = (param)=>{
        cv_element.classList.remove('shadow-lg');
        const { jsPDF } = window.jspdf;
        html2canvas(cv_element).then(canvas => {
            cv_element.classList.add('shadow-lg');
            const imgData = canvas.toDataURL('image/png');
            if(param === 'png'){
              const link = document.createElement('a');
              link.download = 'capture.png';
              link.href = imgData;
              link.target = '_blank';
              link.click();
              return;
            }
            const pdf = new jsPDF('p', 'mm', 'a4');
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
            pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
            pdf.save("<?= $settings['web_title'] ?>-<?= $page_data['name'] ?>.pdf");
        });

      }
    </script>

</body>
</html> 

