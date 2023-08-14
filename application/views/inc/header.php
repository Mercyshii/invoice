<!DOCTYPE html>
<html lang="en">
<?php
$CI = &get_instance();
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Invoice Sasa:Sales Management">
    <meta property="og:title" content="Invoice Sasa:Sales Management">
    <meta property="og:description" content="Invoice Sasa:Sales Management">
    <meta property="og:image" content="<?= base_url('assets/invoice_sasa_logo.png') ?>">
    <meta name="format-detection" content="telephone=no">

    <!-- PAGE TITLE HERE -->
    <title><?= $page ?> | Invoice Sasa</title>


    <!-- FAVICONS ICON -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/favicon.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
    <link href="<?= base_url() ?>assets/vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/select2/css/select2.min.css">
    <link href="<?= base_url() ?>assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <!-- Toastr -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/toastr/css/toastr.min.css">

    <link href="<?= base_url() ?>assets/vendor/swiper/css/swiper-bundle.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/vendor/swiper/css/swiper-bundle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.4/nouislider.min.css">

    <?php if (isset($table)) : ?>
        <?php if ($table) : ?>
            <!-- DataTables -->
            <link href="<?= base_url() ?>assets/vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
            <link href="https://cdn.datatables.net/buttons/1.6.4/css/buttons.dataTables.min.css" rel="stylesheet">
            <link href="<?= base_url() ?>assets/vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">

            <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
            <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($page == 'Invoice Templates') : ?>
        <!-- Clockpicker -->
        <link href="<?php echo base_url(); ?>assets/vendor/clockpicker/css/bootstrap-clockpicker.min.css" rel="stylesheet">
        <!-- asColorpicker -->
        <link href="<?php echo base_url(); ?>assets/vendor/jquery-asColorPicker/css/asColorPicker.min.css" rel="stylesheet">
        <!-- Material color picker -->
        <link href="<?php echo base_url(); ?>assets/vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <?php endif; ?>

    <link href="<?= base_url() ?>assets/vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <!-- tagify-css -->
    <link href="<?= base_url() ?>assets/vendor/tagify/dist/tagify.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/style.css" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>

    <script src="<?= base_url() ?>assets/vendor/ckeditor/ckeditor.js"></script>

    <style>
        .fa-rg {
            height: 100%;
            margin-right: 0.4125rem;
            margin-top: -0.0875rem;
        }

        readonly {
            background-color: #F3F0EC57;
            border-color: #fdefd4 !important;
        }

        .las {
            font-size: 15px !important;
        }

        .rgp {
            border: 1px solid #58bad7;
            border-radius: 5px;
            padding: 2px 3px;
        }

        .rgd {
            border: 1px solid orangered;
            border-radius: 5px;
            padding: 2px 3px;
        }

        .rgs {
            border: 1px solid green;
            border-radius: 5px;
            padding: 2px 3px;
        }

        .backbtn {
            font-size: 1rem;
            padding: 0px 5px;
            border-radius: 4px;
        }

        .card-header {
            display: block ruby !important;
        }
    </style>

</head>

<body>

    <?php
    $org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
    $user = $this->db->where('entity_id', $_SESSION['userid'])->get('entitys')->row();
    ?>

    <!--*******************
        Preloader start
    ********************-->
    <!-- <div id="preloader">
        <div>
            <img src="<?= base_url() ?>assets/images/pre.gif" alt="">
        </div>
    </div> -->
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="<?= site_url('sys/index') ?>" class="brand-logo">
                <img class="logo-abbr" width="32" height="30" viewBox="0 0 32 30" fill="none" src="<?= base_url('assets/images/favicon_light.png') ?>" />
                <img class="brand-title" width="111" height="24" viewBox="0 0 111 24" fill="none" src="<?= base_url('assets/invoice_sasa_logo_light.png') ?>" />
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line">
                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.7468 5.58925C11.0722 5.26381 11.0722 4.73617 10.7468 4.41073C10.4213 4.0853 9.89369 4.0853 9.56826 4.41073L4.56826 9.41073C4.25277 9.72622 4.24174 10.2342 4.54322 10.5631L9.12655 15.5631C9.43754 15.9024 9.96468 15.9253 10.3039 15.6143C10.6432 15.3033 10.6661 14.7762 10.3551 14.4369L6.31096 10.0251L10.7468 5.58925Z" fill="#452B90" />
                            <path opacity="0.3" d="M16.5801 5.58924C16.9056 5.26381 16.9056 4.73617 16.5801 4.41073C16.2547 4.0853 15.727 4.0853 15.4016 4.41073L10.4016 9.41073C10.0861 9.72622 10.0751 10.2342 10.3766 10.5631L14.9599 15.5631C15.2709 15.9024 15.798 15.9253 16.1373 15.6143C16.4766 15.3033 16.4995 14.7762 16.1885 14.4369L12.1443 10.0251L16.5801 5.58924Z" fill="#452B90" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <?php //include('chat.php')
        ?>

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">

                        </div>
                        <div class="header-right d-flex align-items-center">
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown notification_dropdown">
                                    <a class="nav-link bell dz-theme-mode" href="javascript:void(0);">
                                        <svg id="icon-light" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" fill-rule="nonzero" />
                                                <path d="M19.5,10.5 L21,10.5 C21.8284271,10.5 22.5,11.1715729 22.5,12 C22.5,12.8284271 21.8284271,13.5 21,13.5 L19.5,13.5 C18.6715729,13.5 18,12.8284271 18,12 C18,11.1715729 18.6715729,10.5 19.5,10.5 Z M16.0606602,5.87132034 L17.1213203,4.81066017 C17.7071068,4.22487373 18.6568542,4.22487373 19.2426407,4.81066017 C19.8284271,5.39644661 19.8284271,6.34619408 19.2426407,6.93198052 L18.1819805,7.99264069 C17.5961941,8.57842712 16.6464466,8.57842712 16.0606602,7.99264069 C15.4748737,7.40685425 15.4748737,6.45710678 16.0606602,5.87132034 Z M16.0606602,18.1819805 C15.4748737,17.5961941 15.4748737,16.6464466 16.0606602,16.0606602 C16.6464466,15.4748737 17.5961941,15.4748737 18.1819805,16.0606602 L19.2426407,17.1213203 C19.8284271,17.7071068 19.8284271,18.6568542 19.2426407,19.2426407 C18.6568542,19.8284271 17.7071068,19.8284271 17.1213203,19.2426407 L16.0606602,18.1819805 Z M3,10.5 L4.5,10.5 C5.32842712,10.5 6,11.1715729 6,12 C6,12.8284271 5.32842712,13.5 4.5,13.5 L3,13.5 C2.17157288,13.5 1.5,12.8284271 1.5,12 C1.5,11.1715729 2.17157288,10.5 3,10.5 Z M12,1.5 C12.8284271,1.5 13.5,2.17157288 13.5,3 L13.5,4.5 C13.5,5.32842712 12.8284271,6 12,6 C11.1715729,6 10.5,5.32842712 10.5,4.5 L10.5,3 C10.5,2.17157288 11.1715729,1.5 12,1.5 Z M12,18 C12.8284271,18 13.5,18.6715729 13.5,19.5 L13.5,21 C13.5,21.8284271 12.8284271,22.5 12,22.5 C11.1715729,22.5 10.5,21.8284271 10.5,21 L10.5,19.5 C10.5,18.6715729 11.1715729,18 12,18 Z M4.81066017,4.81066017 C5.39644661,4.22487373 6.34619408,4.22487373 6.93198052,4.81066017 L7.99264069,5.87132034 C8.57842712,6.45710678 8.57842712,7.40685425 7.99264069,7.99264069 C7.40685425,8.57842712 6.45710678,8.57842712 5.87132034,7.99264069 L4.81066017,6.93198052 C4.22487373,6.34619408 4.22487373,5.39644661 4.81066017,4.81066017 Z M4.81066017,19.2426407 C4.22487373,18.6568542 4.22487373,17.7071068 4.81066017,17.1213203 L5.87132034,16.0606602 C6.45710678,15.4748737 7.40685425,15.4748737 7.99264069,16.0606602 C8.57842712,16.6464466 8.57842712,17.5961941 7.99264069,18.1819805 L6.93198052,19.2426407 C6.34619408,19.8284271 5.39644661,19.8284271 4.81066017,19.2426407 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                            </g>
                                        </svg>
                                        <svg id="icon-dark" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path d="M12.0700837,4.0003006 C11.3895108,5.17692613 11,6.54297551 11,8 C11,12.3948932 14.5439081,15.9620623 18.9299163,15.9996994 C17.5467214,18.3910707 14.9612535,20 12,20 C7.581722,20 4,16.418278 4,12 C4,7.581722 7.581722,4 12,4 C12.0233848,4 12.0467462,4.00010034 12.0700837,4.0003006 Z" fill="#000000" />
                                            </g>
                                        </svg>
                                    </a>
                                </li>
                                <li class="nav-item dropdown notification_dropdown">
                                    <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                                        <span width="25" height="24" viewBox="0 0 25 24" fill="none" class="fa-solid fa-headphones"></span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <div id="DZ_W_Notification1" class="widget-media dz-scroll p-2" style="height:300px;">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h3>Contact us now!</h3>
                                                </div>
                                                <form role="form" action="<?= site_url('sys/contact_us') ?>" method="post">
                                                    <div class="col-12">
                                                        <label>Subject <i class="text-danger">*</i></label>
                                                        <input type="text" maxlength="200" required class="form-control" name="subject" />
                                                    </div>
                                                    <div class="col-12">
                                                        <label>Description <i class="text-danger">*</i></label>
                                                        <textarea class="form-control" rows="4" required name="description" maxlength="700" placeholder="Write something here..."> </textarea>
                                                    </div>
                                                    <div class="col-12">
                                                        <br />
                                                        <button class="btn btn-primary btn-block">Send <i class="las la-paper-plane"></i></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <a class="all-notification" href="tel:+254748238288"> Phone: +254 748 238 288 <i class="ti-arrow-end"></i></a>
                                        <a class="all-notification" href="mailto:info@invoicesasa.com"> Email: info@invoicesasa.com <i class="ti-arrow-end"></i></a>
                                    </div>
                                </li>

                                <li class="nav-item dropdown notification_dropdown" hidden>
                                    <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5 12H19C19.8284 12 20.5 12.6716 20.5 13.5C20.5 14.3284 19.8284 15 19 15H6C5.17157 15 4.5 14.3284 4.5 13.5C4.5 12.6716 5.17157 12 6 12H7.5L8.05827 6.97553C8.30975 4.71226 10.2228 3 12.5 3C14.7772 3 16.6903 4.71226 16.9417 6.97553L17.5 12Z" fill="#222B40" />
                                            <path opacity="0.3" d="M14.5 18C14.5 16.8954 13.6046 16 12.5 16C11.3954 16 10.5 16.8954 10.5 18C10.5 19.1046 11.3954 20 12.5 20C13.6046 20 14.5 19.1046 14.5 18Z" fill="#222B40" />
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <div id="DZ_W_Notification1" class="widget-media dz-scroll p-2" style="height:380px;">
                                            <ul class="timeline">
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2">
                                                            <img alt="image" width="50" src="<?= base_url() ?>assets/images/avatar/1.jpg">
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Dr sultads Send you Photo</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-info">
                                                            KG
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Resport created successfully</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-success">
                                                            <i class="fa fa-home"></i>
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Reminder : Treatment Time!</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2">
                                                            <img alt="image" width="50" src="<?= base_url() ?>assets/images/avatar/1.jpg">
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Dr sultads Send you Photo</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-danger">
                                                            KG
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Resport created successfully</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-primary">
                                                            <i class="fa fa-home"></i>
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Reminder : Treatment Time!</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2">
                                                            <img alt="image" width="50" src="<?= base_url() ?>assets/images/avatar/1.jpg">
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Dr sultads Send you Photo</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-info">
                                                            KG
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Resport created successfully</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-success">
                                                            <i class="fa fa-home"></i>
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Reminder : Treatment Time!</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2">
                                                            <img alt="image" width="50" src="<?= base_url() ?>assets/images/avatar/1.jpg">
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Dr sultads Send you Photo</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-danger">
                                                            KG
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Resport created successfully</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="timeline-panel">
                                                        <div class="media me-2 media-primary">
                                                            <i class="fa fa-home"></i>
                                                        </div>
                                                        <div class="media-body">
                                                            <h6 class="mb-1">Reminder : Treatment Time!</h6>
                                                            <small class="d-block">29 July 2020 - 02:26 PM</small>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <a class="all-notification" href="javascript:void(0);">See all notifications <i class="ti-arrow-end"></i></a>
                                    </div>
                                </li>

                                <li class="nav-item ps-3">
                                    <div class="dropdown header-profile2">
                                        <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="header-info2 d-flex align-items-center">
                                                <div class="header-media">
                                                    <img src="<?= base_url() ?>assets/images/<?= $user->profile_picture ?>" alt="<?= $_SESSION['firstname'] ?>">
                                                </div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <div class="card border-0 mb-0">
                                                <div class="card-header py-2">
                                                    <div class="products">
                                                        <img src="<?= base_url() ?>assets/images/<?= $user->profile_picture ?>" class="avatar avatar-md" alt="">
                                                        <div>
                                                            <h6><?= $_SESSION['fullname'] ?></h6>
                                                            <span><?= $user->occupation ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body px-0 py-2">
                                                    <a href="<?= site_url('users/profile') ?>" class="dropdown-item ai-icon ">
                                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9848 15.3462C8.11714 15.3462 4.81429 15.931 4.81429 18.2729C4.81429 20.6148 8.09619 21.2205 11.9848 21.2205C15.8524 21.2205 19.1543 20.6348 19.1543 18.2938C19.1543 15.9529 15.8733 15.3462 11.9848 15.3462Z" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9848 12.0059C14.5229 12.0059 16.58 9.94779 16.58 7.40969C16.58 4.8716 14.5229 2.81445 11.9848 2.81445C9.44667 2.81445 7.38857 4.8716 7.38857 7.40969C7.38 9.93922 9.42381 11.9973 11.9524 12.0059H11.9848Z" stroke="var(--primary)" stroke-width="1.42857" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>

                                                        <span class="ms-2">Profile </span>
                                                    </a>
                                                    <a href="email-inbox.html" class="dropdown-item ai-icon ">
                                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 17.8476C17.6392 17.8476 20.2481 17.1242 20.5 14.2205C20.5 11.3188 18.6812 11.5054 18.6812 7.94511C18.6812 5.16414 16.0452 2 12 2C7.95477 2 5.31885 5.16414 5.31885 7.94511C5.31885 11.5054 3.5 11.3188 3.5 14.2205C3.75295 17.1352 6.36177 17.8476 12 17.8476Z" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M14.3888 20.8572C13.0247 22.372 10.8967 22.3899 9.51947 20.8572" stroke="var(--primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>

                                                        <span class="ms-2">Notification </span>
                                                    </a>
                                                </div>
                                                <div class="card-footer px-0 py-2">
                                                    <a href="<?= site_url('sys/logout') ?>" class="dropdown-item ai-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                                            <polyline points="16 17 21 12 16 7"></polyline>
                                                            <line x1="21" y1="12" x2="9" y2="12"></line>
                                                        </svg>
                                                        <span class="ms-2">Logout </span>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="deznav">
            <div class="deznav-scroll">
                <ul class="metismenu" id="menu">
                    <li>
                        <a href="<?= site_url('sys/index') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-home fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('settings/products') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-coffee fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('receipts/new') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-shopping-cart fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">MAKE A SALE</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('receipts/list') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-newspaper fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Receipts</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('invoice/list') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-globe fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Invoices</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('quotation/list') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-quote-right fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Quotations</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('purchase/list') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-external-link fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Purchase Order</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('clients/list') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-users fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Clients</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= site_url('billing/dashboard') ?>" class="" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-coins fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Billing & Subscriptions</span>
                        </a>
                    </li>

                    <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-list fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Reports</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= site_url('reports/activity_summary') ?>">Activity summary</a></li>
                            <li><a href="<?= site_url('reports/sales_summary') ?>">Sales summary</a></li>
                            <li><a href="<?= site_url('reports/stock_balances') ?>">Stock balances</a></li>
                            <li><a href="<?= site_url('reports/purchase_summary') ?>">Purchase summary</a></li>
                            <li><a href="<?= site_url('reports/supplier_balances') ?>">Supplier balances</a></li>
                        </ul>
                    </li>

                    <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-cogs fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">Settings</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= site_url('settings/invoice_templates') ?>">Invoice templates</a></li>
                            <li><a href="<?= site_url('settings/email_reminders') ?>">Email reminders <span class="badge badge-danger badge-xs ms-1">NEW</span></a></li>
                            <li><a href="<?= site_url('settings/tax_types') ?>">Tax Types</a></li>
                            <li><a href="<?= site_url('settings/product_categories') ?>">Product categories</a></li>
                            <li><a href="<?= site_url('settings/product_units') ?>">Product units</a></li>
                            <li><a href="<?= site_url('settings/payment_modes') ?>">Payment modes</a></li>
                        </ul>
                    </li>

                    <?php if ($_SESSION['orgid'] <= 2) : ?>
                        <li><a class="has-arrow " href="javascript:void(0);" aria-expanded="false">
                                <div class="menu-icon">
                                    <span class="fa-solid fa-cog fa-rg" fill="none"></span>
                                </div>
                                <span class="nav-text"><u>ADMINISTRATION</u></span>
                            </a>
                            <ul aria-expanded="false">
                                <!-- <li><a href="#!">Roles</a></li> -->
                                <li><a href="<?= site_url('portal/admin/subscribers') ?>">Subscribers</a></li>
                                <li><a class="has-arrow" href="javascript:void(0);" aria-expanded="false">Payments</a>
                                    <ul aria-expanded="false">
                                        <li><a href="<?= site_url('portal/admin/mpesa_payments');?>">MPesa payments</a></li>
                                        <li><a href="<?= site_url('portal/admin/subscriptions');?>">All subscriptions</a></li>
                                    </ul>
                                </li>

                            </ul>
                        </li>
                    <?php endif; ?>

                    <li>
                        <a href="<?= site_url('sys/logout') ?>" class="text-warning" aria-expanded="false">
                            <div class="menu-icon">
                                <span class="fa-solid fa-sign-out fa-rg" fill="none"></span>
                            </div>
                            <span class="nav-text">LOGOUT </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->