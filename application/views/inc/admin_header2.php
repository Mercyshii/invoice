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


    
    <!-- Google Charts -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/POS-JiPOS-icon.png'); ?>" />

    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- Others End -->
    <script src="<?= base_url() ?>assets/toastr/toastr.js"></script>
    <script src="<?= base_url() ?>assets/toastr/toastr_custom.js"></script>

    <!-- Sweet alert -->
    <script src="<?php echo base_url(); ?>assets/dist/js/sweetalert/sweetalert.min.js"></script>


</head>

<body id="body" >
