<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends MY_Controller
{
    var $data;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('Mailing');
    }
    
    public function login(){
        //signin authentication
        $signindata = array(
            'username'      =>$this->input->post('username'),
            'password'      =>$this->input->post('password')
        );

        #Send login data to authenticate and get response
        $userdata = $this->Auth_model->can_login($signindata);

        if($userdata == 410) {
            #email not verified. verify email account
            $this->session->set_flashdata('alert', '<div class="alert alert-warning">Verify your email first. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/signin'));
        }
        elseif($userdata == 200) {
           #account suspended
           $this->session->set_flashdata('alert', '<div class="alert alert-danger">Your account is suspended. Contact admin for assistance. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
           redirect(site_url('pages/signin'));
       }
       elseif($userdata == 400) {
           #Wrong password
           $this->session->set_flashdata('alert', '<div class="alert alert-danger">Wrong username or password.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
           redirect(site_url('pages/signin'));
       }
       elseif($userdata == 300) {
            #User does not exist
            $this->session->set_flashdata('alert', '<div class="alert alert-warning">User does not exist.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/signin'));
       }
       else {
           #signin successfull
           $this->session->set_userdata($userdata);
           redirect(site_url('sys/index'));
       }

    }

    function getHashedPassword($pass)
    {
        $newhashed = password_hash($pass, PASSWORD_DEFAULT);
        return $newhashed;
    }
    function verifyPassword($inputPassword, $hashedPassword)
    {
        if (password_verify($inputPassword, $hashedPassword)) {
            return true;

        } else {
            return false;
        }

    }

    public function registration()
    {
        #personal_information
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if ($_POST) {
            $password = trim($this->input->post('password'));
            $cpassword = trim($this->input->post('cpassword'));
            if ($password != $cpassword) {
                #password does not match
                $resp = array('resp' => 0, 'message' => 'Password does not match');
                echo json_encode($resp);
                exit;
            }

            $final_password = password_hash($password, PASSWORD_DEFAULT);
            $email = trim($_POST['email']);
            #generate activation code
            $permitted_chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZJIPOSAAAAAABBBBBBDDDDDDDZZZZZZZZZYYYYYYYRRRRRRRSJJJJJJHDIUNDEUCGVSKHIUYKJGYSUGXSXYLSGYXSXJKHKYSBXSLGXJWPJINBWBXYUBXOIUHBWJJJSKSHGUGYUDWHOWHDYGDWBIUDWGWXUYGVXAYGXAXYXV';
            $user_code = substr(str_shuffle($permitted_chars), 0, 50);
            #encrypt code
            $code = password_hash($user_code, PASSWORD_DEFAULT);
            #site url
            $url_code = site_url('pages/email_verification/?e=' . $code);

            $form_data = array(
                "org_name" => trim($this->input->post('business_name')),
                "org_initial" => (trim($_POST['business_initial']) != '') ? trim($_POST['business_initial']) : 'INV',
                "address" => trim($this->input->post('business_address')),
                "box_number" => trim($this->input->post('box_number')),
                "email" => trim($this->input->post('business_email')),
                "phone" => trim($this->input->post('business_phone')),
                "country_id" => trim($this->input->post('country')),
                "active" => 1,
            );

            // find org
            $find_org = $this->db->where("phone = '$_POST[business_phone]' OR email = '$_POST[business_email]'")->get('orgs')->num_rows();
            if($find_org > 0) {
                $resp = array('resp' => 0, 'message' => 'Business with similar email or phone number already exist.');
                echo json_encode($resp);
                exit;
            }
            
            // find user
            $find_user = $this->db->where("phone = '$_POST[phone]' OR email = '$_POST[email]'")->get('entitys')->num_rows();
            if($find_user > 0) {
                $resp = array('resp' => 0, 'message' => 'User with similar email or phone number already exist.');
                echo json_encode($resp);
                exit;
            }

            $this->db->trans_start();

            if ($this->db->insert('orgs', $form_data)) {
                $org_id = $this->db->insert_id();
                $form_data2 = array(
                    "entity_name" => 'User',
                    "activation_code" => $code,
                    "firstname" => trim($this->input->post('first_name')),
                    "secondname" => trim($this->input->post('second_name')),
                    "lastname" => trim($this->input->post('last_name')),
                    "email" => trim($this->input->post('email')),
                    "phone" => trim($this->input->post('phone')),
                    "country_id" => trim($this->input->post('country')),
                    // "entity_address" => trim($this->input->post('physical_address')),
                    // "gender" => trim($this->input->post('gender')),
                    "status_id" => 0,
                    "system_role" => 1,
                    "password" => $final_password,
                    "org_id" => $org_id
                );
                // print_r($form_data2);
                $d = Date("Y-m-d h:i:sa");
                $expiry = date('Y-m-d h:i:sa', strtotime($d . ' + 7 days'));
                $plan = array(
                    "org_id" => $org_id,
                    "amount" => 0,
                    "start" => $d,
                    "expiry" => $expiry,
                    "status" => 1,
                    "paid" => true,
                );

                $this->db->insert('entitys', $form_data2);
                $userid = $this->db->insert_id();
                $this->db->insert('subscriptions', $plan);

                $this->verification_mail($url_code, $email, $password, $userid, 'entitys');
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === FALSE) {
                $resp = array('resp' => 400, 'message' => 'Failed! Contact admin for assistance');
                echo json_encode($resp);
                exit;
            } else {
                $resp = array('resp' => 1, 'message' => 'Account created. Check your email for credentials.');
                echo json_encode($resp);
                exit;
            }

        } else {
            #echo "Data Not Submitted";
            $resp = array('resp' => 0, 'message' => 'Data Not Submitted.');
            echo json_encode($resp);
            exit;
        }

        // echo json_encode($resp);
    }

    public function reset_password () {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');

        if(isset($_POST['username'])) {
            $find = $this->db->where('email', trim($_POST['username']))->get('entitys')->row();
            if($find) {
                $permitted_chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZJIPOSAAAAAABBBBBBDDDDDDDZZZZZZZZZYYYYYYYRRRRRRRSJJJJJJHDIUNDEUCGVSKHIUYKJGYSUGXSXYLSGYXSXJKHKYSBXSLGXJWPJINBWBXYUBXOIUHBWJJJSKSHGUGYUDWHOWHDYGDWBIUDWGWXUYGVXAYGXAXYXV';
                $code = substr(str_shuffle($permitted_chars), 0, 10);
                $password = password_hash($code, PASSWORD_DEFAULT);
                if($this->db->update('entitys', array('password' => $password), array('entity_id' => $find->entity_id))) {
                    $subject = "New password - Invoice";
                    $body  = "Dear " . $find->firstname . ", <br/><br/>
                                Your password has been successfully. Your new password is $code <br/><br/>
                                <b>Regards</b> <br/><br/>
                                <b>InvoiceSasa<sup>TM</sup></b>
                                ";
    
                    if ($this->Mailing->send_email($find->email, $subject, $body, null)) {
                        #insert data into database
                        $email_data = array(
                            "org_id"            => 0,
                            "sys_email_id"      => 1,
                            "table_id"          => $find->entity_id,
                            "table_name"        => 'entitys',
                            "emailed"           => true,
                            "email_recipient"   => $find->email,
                            "email_cc"          => null,
                            "email_subject"     => $subject,
                            "email_body"        => $body
                        );
                        $this->db->insert('sys_emailed', $email_data);
                    } else {
                        #insert data into database
                        $email_data = array(
                            "org_id"            => 0,
                            "sys_email_id"      => 1,
                            "table_id"          => $find->entity_id,
                            "table_name"        => 'entitys',
                            "emailed"           => false,
                            "email_recipient"   => $find->email,
                            "email_cc"          => null,
                            "email_subject"     => $subject,
                            "email_body"        => $body
                        );
                        $this->db->insert('sys_emailed', $email_data);
                    }

                    $resp = array('resp' => 1, 'message' => 'A new password has been sent to your email.');
                } else {
                    $resp = array('resp' => 0, 'message' => 'Failed! Try again later');//
                }
            } else {
                $resp = array('resp' => 0, 'message' => 'Account with provided email does not exist');
            }
        }

        echo json_encode($resp);
    }

    public function verification_mail($url_code, $email, $password, $userid, $table)
    {
        #send email verification for new registration
        $subject = "Account Details and Email Verification";
        $body = "You account has been successfully created with the JiInvoice.<br>
                 You have received this email because you have an account created with us. If you are not aware 
                of this, then please ignore this email. You can click or copy and paste, into your browser, the link below to activate your account.<br><br>";
        $body .= $url_code . '<br>';
        $body .= "<p><b>You account details include</b> </p>";
        $body .= "<p><b>Username: </b>" . $email . " </p> ";
        $body .= "<p><b>Password: </b>" . $password . " </p> ";
        $body .= "<h5>Thank you</h5>";
        $body .= "<small>For support, contact us via: invoice@iosoftsolutions.co.ke | +254-74-823-8288 | Hurlingham Park, Argwings Kodhek Road, P.O. Box:22136–00100, Nairobi, Kenya. </small>";

        if ($this->Mailing->send_email($email, $subject, $body, 'platform')) {
            #insert data into database
            $email_data = array(
                "org_id" => 0,
                "sys_email_id" => 1,
                "table_id" => $userid,
                "table_name" => $table,
                "emailed" => true,
                "email_recipient" => $email,
                "email_cc" => null,
                "email_subject" => $subject,
                "email_body" => $body
            );
            $this->db->insert('sys_emailed', $email_data);
            #echo Email Sent
            return true;
        } else {
            #insert data into database
            $email_data = array(
                "org_id" => 0,
                "sys_email_id" => 1,
                "table_id" => $userid,
                "table_name" => $table,
                "emailed" => false,
                "email_recipient" => $email,
                "email_cc" => null,
                "email_subject" => $subject,
                "email_body" => $body
            );
            $this->db->insert('sys_emailed', $email_data);
            #echo "Email NOT Sent";
            return false;
        }
    }

    public function email_verification_status () {
        $this->data['page'] = 'Email verification status';

        // $this->load->view('inc/header', $this->data);
        $this->load->view('email_verification_status', $this->data);
        // $this->load->view('inc/footer');
    }


}