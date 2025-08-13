<!DOCTYPE html>
<html lang="en">
<head>
    <title>Preview Page <?= $page_data['theme'] ?></title>
    
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Responsive HTML5 Resume/CV Template for Developers">
    <meta name="author" content="Xiaoying Riley at 3rd Wave Media">    
    <link rel="shortcut icon" href="favicon.ico">  
    <!-- Google Font -->
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,500,400italic,300italic,300,500italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
    <!-- FontAwesome JS-->
  <script defer src="assets/fontawesome/js/all.min.js"></script>
    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">   
    <!-- Theme CSS -->  
    <link id="theme-style" rel="stylesheet" href="assets/css/orbit-1.css">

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
    
    <div class="wrapper mt-lg-5 mb-5 shadow-lg" id="content">
        <div class="sidebar-wrapper">
            <div class="profile-container">
                <script>
                  const load_profile = (param)=>{
                    if(param.loaded_profile)
                      return;
                    const profile = localStorage.getItem(btoa('cvitae-profile-picture'));
                    param.src = profile;
                    param.loaded_profile = true;
                  }
                </script>
                <img class="picture" src="assets/images/profile.jpg" alt="" onload="load_profile(this)" style="width:100px;height:100px;object-fit: cover;border-radius: 50%;margin-bottom:10px;">
                <h1 class="name"><?= $page_data['name'] ?></h1>
                <h3 class="tagline"><?= $page_data['role'] ?></h3>
            </div><!--//profile-container-->
            
            <div class="contact-container container-block">
                <ul class="list-unstyled contact-list">
                    <li class="email"><i class="fa-solid fa-envelope"></i><a href="#"><?= $page_data['email'] ?></a></li>
                    <li class="phone"><i class="fa-solid fa-phone"></i><a href="#"><?= $page_data['hp'] ?></a></li>
                    <li class="website"><i class="fa-solid fa-globe"></i><a href="#" target="_blank"><?= $page_data['web'] ?></a></li>
                    <li class="github"><i class="fa-brands fa-github"></i><a href="#" target="_blank"><?= $page_data['github'] ?></a></li>
                    <li class="twitter"><i class="fa-brands fa-x-twitter"></i><a href="" target="_blank"><?= $page_data['twitter'] ?></a></li>
                </ul>
            </div><!--//contact-container-->
            <div class="education-container container-block">
                <h2 class="container-block-title">Riwayat Pendidikan</h2>
                <?php foreach($page_data['educations'] as $item): ?>
                <div class="item">
                    <h4 class="degree"><?= $item['what'] ?></h4>
                    <h5 class="meta"><?= $item['at'] ?></h5>
                      <div class="time"><?= $item['when'] ?></div>
                </div><!--//item-->
                <?php endforeach ?>
            </div><!--//education-container-->
            
            <div class="languages-container container-block">
                <h2 class="container-block-title">Bahasa</h2>
                <ul class="list-unstyled interests-list">
                    <?php foreach($page_data['languages'] as $item): ?>
                    <li><?= $item ?></li>
                    <?php endforeach ?>
                </ul>
            </div><!--//interests-->
            
            <div class="interests-container container-block">
                <h2 class="container-block-title">Ketertarikan</h2>
                <ul class="list-unstyled interests-list">
                    <?php foreach($page_data['interest'] as $item): ?>
                    <li><?= $item ?></li>
                    <?php endforeach ?>
                </ul>
            </div><!--//interests-->
            
        </div><!--//sidebar-wrapper-->
        
        <div class="main-wrapper">
            
            <section class="section summary-section">
                <h2 class="section-title"><span class="icon-holder"><i class="fa-solid fa-user"></i></span>Tentang Saya</h2>
                <div class="summary">
                    <p><?= $page_data['description'] ?></p>
                </div><!--//summary-->
            </section><!--//section-->
            
            <section class="section experiences-section">
                <h2 class="section-title"><span class="icon-holder"><i class="fa-solid fa-briefcase"></i></span>Pengalaman Kerja</h2>
                <?php foreach($page_data['experiences'] as $item): ?>
                <div class="item">
                    <div class="meta">
                        <div class="upper-row">
                            <h3 class="job-title"><?= $item['name'] ?></h3>
                            <div class="time"><?= $item['when'] ?></div>
                        </div><!--//upper-row-->
                        <div class="company"><?= $item['at'] ?></div>
                    </div><!--//meta-->
                    <div class="details">
                        <p><?= $item['what'] ?></p>
                    </div><!--//details-->
                </div><!--//item-->

                <?php endforeach ?>
                
            </section><!--//section-->
            
            <section class="section projects-section">
                <h2 class="section-title"><span class="icon-holder"><i class="fa-solid fa-archive"></i></span>Projek - Projek</h2>
                <?php foreach($page_data['projects'] as $item): ?>
                <div class="item">
                    <span class="project-title"><a href="#" target="_blank"><?= $item['name'] ?></a></span> - <span class="project-tagline"><?= $item['detail'] ?></span>
                </div><!--//item-->
                <?php endforeach ?>
            </section><!--//section-->
            
            <section class="skills-section section">
                <h2 class="section-title"><span class="icon-holder"><i class="fa-solid fa-rocket"></i></span>Skill Dan Keterampilan</h2>
                <div class="skillset">    
                    <?php foreach($page_data['skills'] as $item): ?>    
                    <div class="item">
                        <h3 class="level-title"><?= $item['name'] ?></h3>
                        <div class="progress level-bar">
                <div class="progress-bar theme-progress-bar" role="progressbar" style="width: 99%" aria-valuenow="<?= $item['level'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>                               
                    </div><!--//item-->
                    <?php endforeach ?>
                    
                </div>  
            </section><!--//skills-section-->
            
        </div><!--//main-body-->
    </div> 

    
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
            cv_element.classList.add('shadow-lg');
        });

      }
    </script>

</body>
</html> 

