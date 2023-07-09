<?php defined('BASEPATH') OR exit('No direct script access allowed');

$config['useragent'] = 'CI';
$config['protocol'] = 'smtp'; //mail
$config['smtp_host'] = 'mail.iosoftsolutions.co';
$config['smtp_user'] = 'noreply@iosoftsolutions.co';
$config['smtp_from_name'] = 'MYINVOICE';
$config['smtp_pass'] = 'password...###';
// $config['smtp_port'] = 465; //for ssl
$config['smtp_port'] = 587; // 25
$config['smtp_crypto'] = 'tls'; //ssl
$config['smtp_timeout'] = 60;
$config['wordwrap'] = TRUE;
$config['wrapchars'] = 76;
$config['mailtype'] = 'html';
$config['charset'] = 'utf-8';
$config['validate'] = FALSE;
$config['priority'] = 3;
$config['crlf'] = "\r\n";
$config['newline'] = "\r\n";
$config['bcc_batch_mode'] = FALSE;
$config['bcc_batch_size'] = 200;



