<?php
$CI = &get_instance();
?>
<?php
$name = null;
$email = null;
$phone = null;
$pic = null;
foreach ($active_user as $user) {
    $name = $user->firstname . ' ' . $user->lastname;
    $email = $user->email;
    $phone = $user->phone;
    $pic = $user->profile_picture;
}
$org = $this->db->select('a.*, b.currency_code, b.exchange_rate')->from('orgs as a')->join('currencies as b', 'a.currency_id = b.currency_id')->where('a.org_id', $_SESSION['orgid'])->get()->row();
$_SESSION['orgname'] = $org->org_name;
// $page = str_replace('_', ' ', $page);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title><?= $page; ?> | Portal </title>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/css/all.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- daterange picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.css">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">

    <!-- Custom style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/custom.css">

    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- CDN Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Google Charts -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/POS-JiPOS-icon.png'); ?>" />

    <!-- Others Start -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- Others End -->

    <!-- Toaster alert -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/toastr/toastr.css">
    <script src="<?= base_url() ?>assets/toastr/toastr.js"></script>
    <script src="<?= base_url() ?>assets/toastr/toastr_custom.js"></script>

    <!-- Sweet alert -->
    <script src="<?php echo base_url(); ?>assets/dist/js/sweetalert/sweetalert.min.js"></script>

    <style>
        form {
            padding: 10px !important;
        }

        .custom_nav_theme {
            color: black !important;
            border-bottom: 1px grey solid;
        }

        .backbtn {
            border-radius: 10rem;
            border: 1px solid #b10000;
            font-size: 1.2rem;
            margin: 5px;
            padding-right: 1.3rem;
            color: #00817a;
            background-color: transparent;
        }

        .backbtn:hover {
            background-color: #b10000 !important;
            color: white !important;
        }

        .btn-rgp {
            border: 1px solid #1177BB;
            color: #000;
        }

        .btn-rgp:hover {
            background-color: #569CD6;
        }

        .btn-rgs {
            border: 1px solid green;
            color: green;
        }

        .btn-rgs:hover {
            background-color: #AEDAE4;
        }

        .btn-rgd {
            border: 1px solid red;
            color: red;
        }

        .tb_title {
            height: 30px;
            background: #2A3F54;
            position: relative;
            color: #fff;
            font-weight: bold;
            border: none;
            width: 200px;
            text-align: left;
        }

        .tb_title:hover,
        .tb_title:active {
            color: #A6A6A6;
        }

        .tb_title:before {
            content: '';
            position: absolute;
            right: 0;
            border-top: 30px solid white;
            border-left: 30px solid #2A3F54;
            width: 0;
            top: 0;
        }

        .fa-ian {
            color: #393B3D !important;
        }

        .select2 {
            width: 100% !important;
        }

        .blur {
            color: transparent;
            text-shadow: 0 0 3px #000;
        }

        li a {
            padding-left: 10px !important;
        }
    </style>

</head>

<body id="body" class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="<?php echo site_url('') ?>" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link" data-toggle="modal" data-target="#contact">Contact</a>
                </li>
            </ul>
    <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">

                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <img src="<?php echo base_url('assets/images/profile/' . $pic); ?>" class="img-dot-circle-o elevation-2" style="width: 30px;" alt="User Image">
                        <?= $name ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <div class="dropdown-divider"></div>
                        <a href="<?= site_url('sys/my_profile'); ?>" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i> My Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo site_url('pages/logout'); ?>" class="dropdown-item text-orange">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button"><i class="fas fa-th-large"></i></a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="<?php echo site_url('') ?>" class="brand-link">
                <?php if ($org->show_logo == 1) : ?>
                    <img src="<?php echo base_url('assets/' . $org->logo); ?>" alt="jtlSales Logo" class="brand-image img-dot-circle-o elevation-3" style="opacity: .8; background-color: #fff; max-width: 200px;">
                <?php endif; ?>
                <span class="brand-text font-weight-light"> <?= ($org->show_name == 1) ? $org->org_name : null ?> </span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                        <?php if ($CI->permissions('dashboard_view')) { ?>
                            <li class="nav-item">
                                <a href="<?php echo site_url(); ?>" class="nav-link <?php if ($page == 'Dashboard') echo 'active'; ?> ">
                                    <i class="nav-icon fas fa-tachometer-alt"></i>
                                    <p> Dashboard </p>
                                </a>
                            </li>
                        <?php } ?>



                        <?php if ($CI->permissions('general_product_view')) { ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link ">
                                    <i class="nav-icon fas fa-shopping-basket"></i>
                                    <p>Products <i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">

                                    <?php if ($CI->permissions('item_add') || $CI->permissions('item_view') || $CI->permissions('item_delete') || $CI->permissions('item_breakdown')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('sys/items'); ?>" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Products List</p>
                                            </a>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </li>
                        <?php } ?>
                        <?php if ($CI->permissions('users_view') || $CI->permissions('users_add')) : ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-user"></i>
                                    <p>Clients <i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">

                                <?php if ($CI->permissions('customer_view') || $CI->permissions('customer_add')) : ?>
                                            <li class="nav-item">
                                                <a href="<?php echo site_url('users/customers'); ?>" class="nav-link ">
                                                    <i class="far fa-dot-circle-o nav-icon"></i>
                                                    <p>Clients List</p>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                </ul>
                            </li>
                            <?php endif; ?>

                
                        <?php if ($CI->permissions('salesgeneral_view')) { ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link <?php if ($page == 'Document Types') echo 'active'; ?>">
                                    <i class="nav-icon fas fa-file-pdf"></i>
                                    <p>Invoices<i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">

                                    <?php if ($CI->permissions('sale_add')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('order/add_order'); ?>" target="_blank" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>New Invoice</p>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    
                                    <?php if ($CI->permissions('sale_view') || $CI->permissions('sale_edit') || $CI->permissions('sale_delete')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('business/sales'); ?>" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Invoice List </p>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    <?php if ($CI->permissions('sale_view') || $CI->permissions('sale_edit') || $CI->permissions('sale_delete')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('Planner/index'); ?>" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Invoices Calendar </p>
                                            </a>
                                        </li>
                                    <?php } ?>
                                   
                                   <!-- <?php if ($CI->permissions('sale_view')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('order/generate_invoice'); ?>" target="_blank" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Invoice Generator </p>
                                            </a>
                                        </li>
                                    <?php } ?> -->

                                </ul>
                            </li>
                        <?php } ?>
                 
                        <?php if ($CI->permissions('salesgeneral_view')) { ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link <?php if ($page == 'Document Types') echo 'active'; ?>">
                                    <i class="nav-icon fas fa-calendar-plus"></i>
                                    <p>Quotes<i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">

                                    <?php if ($CI->permissions('sale_add')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('order/add_quote'); ?>" target="_blank" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>New Quote</p>
                                            </a>
                                        </li>
                                    <?php } ?>
                                    
                                    <?php if ($CI->permissions('sale_view') || $CI->permissions('sale_edit') || $CI->permissions('sale_delete')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('business/quotes'); ?>" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Quotes List </p>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <?php if ($CI->permissions('sale_view') || $CI->permissions('sale_edit') || $CI->permissions('sale_delete')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('Planner/quotes'); ?>" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Quotes Calendar </p>
                                            </a>
                                        </li>
                                    <?php } ?>
                                   <!-- <?php if ($CI->permissions('sale_view')) { ?>
                                        <li class="nav-item">
                                            <a href="<?php echo site_url('order/generate_invoice'); ?>" target="_blank" class="nav-link">
                                                <i class="nav-icon far fa-dot-circle-o"></i>
                                                <p>Invoice Generator </p>
                                            </a>
                                        </li>
                                    <?php } ?> -->

                                </ul>
                            </li>
                        <?php } ?>
 
                       
                       

                        <?php if ($CI->permissions('reports_view')) : ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link <?php if ($page == 'Reports') echo 'active'; ?>">
                                    <i class="nav-icon fas fa-server"></i>
                                    <p>Reports <i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">

                                   


                                    
                                    <li class="nav-item">
                                        <a href="<?php echo site_url('sys/sales_report'); ?>" class="nav-link ">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> General Invoices </p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="<?php echo site_url('reports/customers'); ?>" class="nav-link ">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> Clients List </p>
                                        </a>
                                    </li>

                                    

                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($CI->permissions('general_view') || $CI->permissions('users_view') || $CI->permissions('users_add')) : ?>
                            <li class="nav-header">Settings</li>

                            <?php if ($_SESSION['superuser'] == 1 || $CI->permissions('backup_view')) : ?>
                                <li class="nav-item">
                                    <a href="<?php echo site_url('backups/index') ?>" class="nav-link <?php if ($page == 'Backups') echo 'active'; ?>"">
                                        <i class=" fa fa-database nav-icon"></i>
                                        <p>Backups</p>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item has-treeview">

                                <?php if ($CI->permissions('users_view') || $CI->permissions('users_add')) : ?>
                                    <a href="#" class="nav-link <?php if ($page == 'Users' || $page == 'System Roles') echo 'active'; ?>">
                                        <i class="nav-icon fas fa-users"></i>
                                        <p>System Users <i class="fas fa-angle-left right"></i></p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <?php if ($CI->permissions('users_view') || $CI->permissions('users_add')) : ?>
                                            <li class="nav-item">
                                                <a href="<?php echo site_url('users/index'); ?>" class="nav-link <?php if ($page == 'Users') echo 'active'; ?>">
                                                    <i class="far fa-dot-circle-o nav-icon"></i>
                                                    <p>System Users</p>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                      

                                 

                                       

                                        <!-- <?php if ($CI->permissions('roles_view')) : ?>
                                            <li class="nav-item">
                                                <a href="<?php echo site_url('systemroles/index') ?>" class="nav-link <?php if ($page == 'System Roles') echo 'active'; ?>">
                                                    <i class="far fa-dot-circle-o nav-icon"></i>
                                                    <p>Role Management</p>
                                                </a>
                                            </li>
                                        <?php endif; ?> -->

                                        <?php if ($_SESSION['superuser'] == 1 && $_SESSION['userid'] < 3) : ?>
                                            <li class="nav-item">
                                                <a href="<?php echo site_url('sys/general_audit') ?>" class="nav-link">
                                                    <i class="fa fa-cogs nav-icon"></i>
                                                    <p>Audit Trails</p>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                    </ul>
                                <?php endif; ?>

                            </li>
                        <?php endif; ?>

                        <?php if ($CI->permissions('general_add')) : ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link <?php if ($page == 'Configurations') echo 'active'; ?>">
                                    <i class="nav-icon fas fa-cog"></i>
                                    <p>Configurations <i class="fas fa-angle-left right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">

                                    

                                    <li class="nav-item">
                                        <a href="<?php echo site_url('sys/categories'); ?>" class="nav-link">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> Categories </p>
                                        </a>
                                    </li>




                                   
                                    <li class="nav-item">
                                        <a href="<?php echo site_url('sys/countries'); ?>" class="nav-link">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> Countries </p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="<?php echo site_url('sys/currencies'); ?>" class="nav-link">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> Currencies </p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="<?php echo site_url('sys/tax_types'); ?>" class="nav-link">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> Tax Types </p>
                                        </a>
                                    </li>


                                

                                    <li class="nav-item">
                                        <a href="<?php echo site_url('sys/fiscal_years'); ?>" class="nav-link">
                                            <i class="nav-icon far fa-dot-circle-o"></i>
                                            <p> Fiscal Years </p>
                                        </a>
                                    </li>


                                </ul>
                            </li>
                        <?php endif; ?>




                        <li class="nav-item">
                            <a href="<?php echo site_url('pages/logout'); ?>" class="nav-link text-orange">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p><b>Logout</b></p>
                            </a>
                        </li>

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>