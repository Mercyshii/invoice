<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title> Password reset | JiProperty </title>

    <!-- Bootstrap core CSS -->

    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">

    <link href="<?php echo base_url(); ?>assets/fonts/css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/css/animate.min.css" rel="stylesheet">

    <!-- Custom styling plus plugins -->
    <link href="<?php echo base_url(); ?>assets/css/custom.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/css/icheck/flat/green.css" rel="stylesheet">


    <script src="<?php echo base_url(); ?>js/jquery.min.js"></script>

    <?php
        $backgroundImage = base_url('assets/images/bak2.jpg');
    ?>
    <style>
        body {
            color: #28293B;
        }
        .bg-image{
            position: absolute;
            left: 0;
            top: 0;
            background-image: url('<?php echo $backgroundImage;?>');
            width: 100%;
            height: 100%;
            /* -webkit-filter: blur(7px);
            -moz-filter: blur(7px);
            -o-filter: blur(7px);
            -ms-filter: blur(7px);
            filter: blur(7px); */
        }
        .animate{
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px !important;
        }
        .login_content{
            padding-top: 20px;
            padding-left: 10px;
            padding-right: 10px;
        }
        .footer {
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
            background-color: #2a3f54;
            color: white;
            text-align: center;
            height: 30px;
            font-size: 12px;
        }
    </style>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/icon.png');?>" />

</head>

<body>
<div class="bg-image"></div>

    <div class="">
        <a class="hiddenanchor" id="toregister"></a>
        <a class="hiddenanchor" id="tologin"></a>

        <div id="wrapper">
            <div id="login" class="animate form">
                <section class="login_content">
                    <img src="<?php echo base_url('assets/logo.png');?>" style="max-width: 120px;" />
                    <form method="post" action="<?php echo site_url('user/reset_password');?>" >
                        <h1 style="font-size: 20px">RESET PASSWORD</h1>
                        <?php
                            if(isset($_SESSION['alert'])) {
                                echo $_SESSION['alert'];
                                unset($_SESSION['alert']);
                            }
                        ?>
                        <div>
                            <span>Enter your email/phone and click reset to retrieve your password. You will receive an email with your new password.</span>
                            
                            <input type="text" class="form-control" name="username" placeholder="Enter your phone/email" required="" />
                        </div>
                        <div>
                            <input type="submit" class="btn btn-default pull-left" name="Submit" value="Reset" style="color: #000; border: 1px solid #218785" />
                            <a class="reset_pass" href="<?php echo site_url('pages/logout');?>" style="color: #93A2B2; margin-right: 0px;">Back to Login</a>
                        </div>
                    </form>
                    <!-- form -->
                </section>
                <!-- content -->
            </div>
        </div>
    </div>

    <div class="footer">
        <p>©<?php echo date('Y'); ?>, JiProperty. All Rights Reserved. Privacy and Terms</p>
    </div>
    
</body>

</html>