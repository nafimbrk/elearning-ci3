<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Deafult Meta Tag -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- OG Meta Tag -->
    <meta name="robots" content="index, follow">
    <meta name="og:title" content="10+ Bootstrap FAQ Section for Your Website - Free Download">
    <meta name="og:description" content="The best FAQ section kit template for your next website! Make your own customizable FAQ  section and give your visitors the right FAQs.">
    <meta property="og:image" content="https://designtocodes.com/wp-content/uploads/2024/03/10Bootstrap-FAQ-Section-for-Your-Website-Free-Download.jpg">
    <!-- Title -->
    <title><?= $page_data['settings']['web_title'] ?></title>
    <!-- Favicon -->
    <link rel="icon" id="favicon" href="assets/loading-logo.png" type="image/gif" sizes="16x16">
    <!-- Google Font Link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:slnt,wght@-10..0,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <!-- Font Awesome 5 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap 5 CSS Link -->
    <link rel="stylesheet" href="assets/lib/bootstrap-5/css/bootstrap.min.css">
    <!-- Main CSS Link -->
    <!-- <link rel="stylesheet" href="assets/assets/css/style.css"> -->
    <!-- Responsive CSS Link -->
    <link rel="stylesheet" href="assets/assets/css/responsive.css">

    <link href="https://fonts.googleapis.com/css2?family=Nerko+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">

    <style type="text/css">
      .poppins-thin {
        font-family: "Poppins", sans-serif;
        font-weight: 100;
        font-style: normal;
      }

      .poppins-extralight {
        font-family: "Poppins", sans-serif;
        font-weight: 200;
        font-style: normal;
      }

      .poppins-light {
        font-family: "Poppins", sans-serif;
        font-weight: 300;
        font-style: normal;
      }

      .poppins-regular {
        font-family: "Poppins", sans-serif;
        font-weight: 400;
        font-style: normal;
      }

      .poppins-medium {
        font-family: "Poppins", sans-serif;
        font-weight: 500;
        font-style: normal;
      }

      .poppins-semibold {
        font-family: "Poppins", sans-serif;
        font-weight: 600;
        font-style: normal;
      }

      .poppins-bold {
        font-family: "Poppins", sans-serif;
        font-weight: 700;
        font-style: normal;
      }

      .poppins-extrabold {
        font-family: "Poppins", sans-serif;
        font-weight: 800;
        font-style: normal;
      }

      .poppins-black {
        font-family: "Poppins", sans-serif;
        font-weight: 900;
        font-style: normal;
      }

      .poppins-thin-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 100;
        font-style: italic;
      }

      .poppins-extralight-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 200;
        font-style: italic;
      }

      .poppins-light-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 300;
        font-style: italic;
      }

      .poppins-regular-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 400;
        font-style: italic;
      }

      .poppins-medium-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 500;
        font-style: italic;
      }

      .poppins-semibold-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 600;
        font-style: italic;
      }

      .poppins-bold-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 700;
        font-style: italic;
      }

      .poppins-extrabold-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 800;
        font-style: italic;
      }

      .poppins-black-italic {
        font-family: "Poppins", sans-serif;
        font-weight: 900;
        font-style: italic;
      }
      .accordion-item{
        margin-bottom:5px;
      }
      .gradient-background {
          background: linear-gradient(90deg, #4c8479, #2b5f56);
      }

      :root {
          /* Font */
          --primary_font: "Open Sans", sans-serif;
          --secondary_font: 'Inter', sans-serif;
          /* Color */
          --primary_color: #1E2D58;
          --secondary_color: #FBFCFF;
          --accent_color: #37474F;
          --default_color: #FFFFFF;
      }

      /* FAQ Section Start */
      .d2c_faq_wrapper {
          height: 100vh;
          display: flex;
          flex-direction: column;
          justify-content: space-between;
          padding: 100px 0px;
          background-repeat: no-repeat;
          background-size: contain;
          background-position: top left;
          background: #4c8479e6;
          overflow:auto;
      }
      h2, h1 {
          color: white;
          font-family: var(--primary_font);
          text-transform: capitalize;
          font-size: 24px;
          font-weight: 600;
          margin-bottom: 50px;
          text-transform: uppercase;
          font-style: italic;;
      }
      h1{
        font-size: 48px;
        margin-bottom: 0;
        font-style: unset;
        z-index: 1;
        position: relative;
      }
      h2 span, h1 span{
        background: linear-gradient(90deg, #4c8479, #2b5f56);
        padding:10px 15px;
        color: white;
        border-radius: 10px 30px 30px 10px;
      }
      h1 span{
        padding-bottom: 40px;
        padding-bottom: 0;
        padding-top: 0;
      }
      .accordion-item {
          background-color: var(--secondary_color);
          border: 0px;
          border-radius: 16px !important;
          box-shadow: 2px 0px 24px rgba(0, 0, 0, 0.07);
      }
      .accordion-button:not(.collapsed) {
          background-color: var(--secondary_color);
          box-shadow: none;
          border-radius: 16px 16px 0px 0px !important;
          color: var(--primary_color);
      }
      .accordion-button:focus {
          box-shadow: none;
          color: var(--primary_color);
      }
      .accordion-button {
          color: var(--primary_color);
          font-size: 22px;
          font-weight: 700;
          text-transform: capitalize;
          background-color: var(--secondary_color);
          border-radius: 8px !important;
          position: relative;
          padding-right: 60px;
      }
      .accordion-button:not(.collapsed):focus {
          color: var(--primary_color);
      }
      .accordion-body {
          color: var(--accent_color);
          font-family: var(--secondary_font);
          font-size: 16px;
          font-weight: 400;
          background-color: var(--secondary_color);
          border-radius: 0px 0px 16px 16px;
          padding: 4px 70px 20px 20px;
      }
      .accordion-button:after {
          display: none;
      }
      .accordion-button i {
          width: 28px;
          height: 28px;
          background: var(--primary_color);
          color: var(--secondary_color);
          font-size: 17px;
          border-radius: 100px;
          position: absolute;
          right: 30px;
          background-image: none;
          display: flex;
          justify-content: center;
          align-items: center;
          transition: 0.4s all ease;
      }
      .accordion-button:not(.collapsed) i {
          transform: rotate(90deg);
          background-image: none;
          color: var(--secondary_color);
          transition: 0.4s all ease;
      }
    </style>
    <style>
      #bottom_layer_loading{
        position: fixed;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: linear-gradient(90deg, #4c8479, #2b5f56);
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
        font-weight: bold;
        color: white;
        text-transform: uppercase;
        top: 0;
      }
      #top_layer_loading{
        position: fixed;
        width: 100%;
        height: 100%;
        z-index: 10;
        background: linear-gradient(90deg, #4c8479, #2b5f56);
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
        font-weight: bold;
        color: white;
        text-transform: uppercase;
        font-family: var(--secondary_font);
      }
      .accordion-flush .accordion-collapse{
        transition: .2s ease-out;
      }
    </style>
</head>
<body class="gradient-background poppins-regular">
    <!-- creating the loading -->
    <div id="top_layer_loading">
      <img src="assets/loading-logo.png" style="width:128px;height:128px;object-fit:cover;">
      <div>Mohon Tunggu...</div>
    </div>
    <div id="bottom_layer_loading">
      <img src="assets/images/bg-sihajar.jpeg" style="width:100%;height:100%;object-fit:cover;">
    </div>
    <!-- FAQ Section Start -->
    <div class="d2c_faq_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div>
                      <a style="text-decoration: unset;" href="<?= base_url() ?>">
                        <h1>
                          <span><?= $page_data['settings']['web_title'] ?></span>
                          <img src="assets/loading-logo.png" style="width:74px;height:64px;object-fit:cover;">
                        </h1>
                      </a>
                      <h2>
                        <span><?= $page_data['settings']['web_icon'] ?></span>
                      </h2>
                    </div>
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        <?php foreach($page_data['announces'] as $index => $item): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse<?= $index + 1 ?>" aria-expanded="true" aria-controls="flush-collapse<?= $index + 1 ?>">
                                    <?= $index + 1 ?>. <?= $item['title'] ?>
                                    <i class="fas fa-angle-right"></i>
                                </button>
                            </h2>
                            <div id="flush-collapse<?= $index + 1 ?>" class="accordion-collapse collapse" aria-labelledby="flush-heading<?= $index + 1 ?>" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <?= $item['description'] ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach ?>
                        <!-- <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                    What's the importance of rest days in a workout routine?
                                    <i class="fas fa-angle-right"></i>
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Yes, it's possible, but it's often more efficient to focus on one goal at a time. Achieving both simultaneously, known as "body recomposition," requires a well in balanced diet and structured exercise program. Plateaus are common, increasing intensity, in adjusting your diet, getting more sleep, or consulting a fitness professional for guidance.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                    How can I stay motivated to exercise regularly?
                                    <i class="fas fa-angle-right"></i>
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Yes, it's possible, but it's often more efficient to focus on one goal at a time. Achieving both simultaneously, known as "body recomposition," requires a well in balanced diet and structured exercise program. Plateaus are common, increasing intensity, in adjusting your diet, getting more sleep, or consulting a fitness professional for guidance.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                    Can I exercise during pregnancy?
                                    <i class="fas fa-angle-right"></i>
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Yes, it's possible, but it's often more efficient to focus on one goal at a time. Achieving both simultaneously, known as "body recomposition," requires a well in balanced diet and structured exercise program. Plateaus are common, increasing intensity, in adjusting your diet, getting more sleep, or consulting a fitness professional for guidance.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                    What's the role of nutrition in achieving fitness goals?
                                    <i class="fas fa-angle-right"></i>
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    Yes, it's possible, but it's often more efficient to focus on one goal at a time. Achieving both simultaneously, known as "body recomposition," requires a well in balanced diet and structured exercise program. Plateaus are common, increasing intensity, in adjusting your diet, getting more sleep, or consulting a fitness professional for guidance.
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FAQ Section End -->


    <!-- Bootstrap 5 JS Link -->
    <script src="assets/lib/bootstrap-5/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/anime.min.js"></script>
    <script>
      onload = ()=>{
        setTimeout(()=>{
          anime({
            targets: '#top_layer_loading',
            translateX: innerWidth,
            duration:1000,
            easing: 'easeInOutQuad'
          });
        },1000)
      }
    </script>
</body>
</html>




<!-- 
    Template Name: {{10+ Bootstrap FAQ Section for Your Website - Free Download}}
    Template URL: {{https://designtocodes.com/product/10-bootstrap-faq-section-v3}}
    Description: {{The best FAQ section kit template for your next website! Make your own customizable FAQ  section and give your visitors the right FAQs.}}
    Author: DesignToCodes
    Author URL: https://www.designtocodes.com
    Text Domain: {{FAQ Section UI Kits}}
 -->