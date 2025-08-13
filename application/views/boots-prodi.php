<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title><?= $settings['web_title'] ?></title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="AdminLTE v4 | Dashboard">
    <meta name="author" content="ColorlibHQ">
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS.">
    <meta name="keywords" content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"><!--end::Primary Meta Tags--><!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="<?= base_url() ?>css/adminlte.css"><!--end::Required Plugin(AdminLTE)--><!-- apexcharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous"><!-- jsvectormap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <style>
        .bg-body-redme{
            background: linear-gradient(90deg, #4c8479, #2b5f56);
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Nerko+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <style>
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
        .card-body{
            overflow:auto;
        }
        .btn{
            white-space: nowrap;
        }
        .foot-email-box .form-control{
          border: 1px solid #ccc;
          box-shadow: none;
        }
        .foot-email-box .form-control:hover{
          box-shadow: none;
        }
    </style>

    <style type="text/css">
      *{
        font-family: "Poppins", sans-serif !important;
        font-weight: 400;
        font-style: normal;
      }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css" rel="stylesheet"
            type="text/css" />
    <script type="text/javascript"
    src="https://cdn.jsdelivr.net/npm/froala-editor@latest/js/froala_editor.pkgd.min.js"></script>
</head> <!--end::Head--> <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->
    <div class="app-wrapper"> <!--begin::Header-->
        <nav class="app-header navbar navbar-expand bg-body"> <!--begin::Container-->
            <div class="container-fluid"> <!--begin::Start Navbar Links-->
                <ul class="navbar-nav">
                    <li class="nav-item"> <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"> <i class="bi bi-list"></i> </a> </li>
                </ul> <!--end::Start Navbar Links--> <!--begin::End Navbar Links-->
                <ul class="navbar-nav ms-auto"> <!--begin::Navbar Search-->
                    <li class="nav-item"> <a class="nav-link" href="#" data-lte-toggle="fullscreen"> <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i> <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none;"></i> </a> </li> <!--end::Fullscreen Toggle--> <!--begin::User Menu Dropdown-->
                    <li class="nav-item dropdown user-menu"> <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"> <img src="<?= base_url() ?>assets/<?= $this->user['role'] === 'prodi' || $this->user['foto'] === '-' || !$this->user['foto'] ? 'img/user2-160x160.jpg' : 'uploads/'.$this->user['foto'] ?>" style="object-fit: cover;" class="user-image rounded-circle shadow" alt="User Image"></a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end"> <!--begin::User Image-->
                            <li class="user-header text-bg-primary"> <img src="<?= base_url() ?>assets/<?= $this->user['role'] === 'prodi' || $this->user['foto'] === '-' || !$this->user['foto'] ? 'img/user2-160x160.jpg' : 'uploads/'.$this->user['foto'] ?>" class="rounded-circle shadow" alt="User Image" style="object-fit: cover;">
                                <p>
                                    <?= isset($this->user['full_name']) ? $this->user['full_name'] : $this->user['username'] ?> - <?= $this->user['role'] ?>
                                </p>
                            </li> <!--end::User Image--><!--begin::Menu Footer-->
                            <li class="user-footer"> <a href="<?= base_url() ?><?= $nav_ ?>/profile" class="btn btn-default btn-flat">Profile</a> <a href="<?= base_url() ?>logout" class="btn btn-default btn-flat float-end">Log out</a> </li> <!--end::Menu Footer-->
                        </ul>
                    </li> <!--end::User Menu Dropdown-->
                </ul> <!--end::End Navbar Links-->
            </div> <!--end::Container-->
        </nav> <!--end::Header--> <!--begin::Sidebar-->
        <aside class="app-sidebar bg-body-redme shadow" data-bs-theme="dark"> <!--begin::Sidebar Brand-->
            <style type="text/css">
                .icon{
                  width: 154px;
                }
                .icon a{
                  color: white !important;
                  text-decoration: none;
                  display: flex;
                  gap: 10px;
                  font-size: 24px;
                  align-items: center;
                }
            </style>
            <div class="sidebar-brand" style="border-bottom:1px solid #40776d;background: linear-gradient(90deg, #4c8479, #2b5f56);"> <!--begin::Brand Link--> 

                <div class="icon">
                  <a href="<?= base_url() ?>" class="navbar-brand d-flex align-items-center justify-content-center" style="font-weight: bold;">
                    <img src="<?= base_url('assets/uploads/').$settings['web_icon'] ?>" style="width: 40px;height: auto;object-fit: cover;">
                    <?= $settings['web_title'] ?>
                  </a>
                </div>
             <!--end::Brand Link--> </div> <!--end::Sidebar Brand--> <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <?php $this->load->view('layouts/nav/'.$nav_,['active'=>$active]); ?>
            </div> <!--end::Sidebar Wrapper-->
        </aside> <!--end::Sidebar--> <!--begin::App Main-->
        <main class="app-main"> <!--begin::App Content Header-->
            <?php $this->load->view('pages/'.$pages,$pages_data); ?>
        </main> <!--end::App Main--> <!--begin::Footer-->
        <footer class="app-footer"> <!--begin::To the end-->
            <!--begin::Copyright--> <strong>
                Copyright &copy; 2024 - Present&nbsp;
                <a href="<?= base_url() ?>" class="text-decoration-none"><?= $settings['copy'] ?></a>.
            </strong>
            All rights reserved.
            <!--end::Copyright-->
        </footer> <!--end::Footer-->
    </div> <!--end::App Wrapper--> <!--begin::Script--> <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js" integrity="sha256-H2VM7BKda+v2Z4+DRy69uknwxjyDRhszjXFhsL4gD3w=" crossorigin="anonymous"></script> <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha256-whL0tQWoY1Ku1iskqPFvmZ+CHsvmRWx/PIoEvIeWh4I=" crossorigin="anonymous"></script> <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha256-YMa+wAM6QkVyz999odX7lPRxkoYAan8suedu4k2Zur8=" crossorigin="anonymous"></script> <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="<?= base_url() ?>js/adminlte.js"></script> <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <?php if($this->session->flashdata('success')): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        Swal.fire({title:'Success',text:'<?= $this->session->flashdata('success') ?>',icon:'success'});
    </script>
    <?php endif ?>
    <?php if($this->session->flashdata('error')): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        Swal.fire({title:'Error',text:'<?= $this->session->flashdata('error') ?>',icon:'error'});
    </script>
    <?php endif ?>
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = ".sidebar-wrapper";
        const Default = {
            scrollbarTheme: "os-theme-light",
            scrollbarAutoHide: "leave",
            scrollbarClickScroll: true,
        };
        document.addEventListener("DOMContentLoaded", function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (
                sidebarWrapper &&
                typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== "undefined"
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script> <!--end::OverlayScrollbars Configure--> <!-- OPTIONAL SCRIPTS --> <!-- sortablejs -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script> <!-- sortablejs -->
    <script>
        const connectedSortables =
            document.querySelectorAll(".connectedSortable");
        connectedSortables.forEach((connectedSortable) => {
            let sortable = new Sortable(connectedSortable, {
                group: "shared",
                handle: ".card-header",
            });
        });

        const cardHeaders = document.querySelectorAll(
            ".connectedSortable .card-header",
        );
        cardHeaders.forEach((cardHeader) => {
            cardHeader.style.cursor = "move";
        });
    </script> <!-- apexcharts -->
</body><!--end::Body-->

</html>
