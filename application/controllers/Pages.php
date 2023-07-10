<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pages extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->data['system'] = 'INVOICING';
        $this->load->model('Mailing');
        $this->load->model('Billing_Model', 'billing');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('pages/signin', 'refresh');
    }

    public function register()
    {
        $this->load->view('register');
    }

    public function signin()
    {
        #first destroy all sessions
        #var_dump($this->session->all_userdata()); exit();
        $this->session->sess_destroy();
        $this->data['page'] = 'Login';

        $this->load->view('signin', $this->data);
    }

    public function email_verification()
    {
        if (isset($_GET['e'])) {
            // verify
            $e = $_GET['e'];
            $confirm = $this->db->select('entity_id,firstname,phone,email,activation_code')->from('entitys')->where('activation_code', $e)->get();
            if ($confirm->num_rows() > 0) {
                $data = $confirm->row();
                $this->db->update('entitys', array('status_id' => 1), array('entity_id' => $data->entity_id));

                // $sms_body = "Hello " . $data->first_name . ". Happy to have you on Zuru Life Africa! You can now login to complete your profile. Cheers!";
                // $this->sms->send($data->phone, $sms_body); // sends the sms automatically

                $subject = "Email Verified - Invoice Sasa";
                $body  = "Well done " . $data->firstname . "! <br/><br/>
                            Your email is now verified and you can log in to complete your profile on Invoice Sasa. <br/><br/>
                            <b>Regards</b> <br/><br/>
                            <b>Invoice Sasa<sup>TM</sup></b>
                            ";

                if ($this->Mailing->send_email($data->email, $subject, $body, null)) {
                    #insert data into database
                    $email_data = array(
                        "org_id"            => 0,
                        "sys_email_id"      => 1,
                        "table_id"          => $data->entity_id,
                        "table_name"        => 'entitys',
                        "emailed"           => true,
                        "email_recipient"   => $data->email,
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
                        "table_id"          => $data->entity_id,
                        "table_name"        => 'entitys',
                        "emailed"           => false,
                        "email_recipient"   => $data->email,
                        "email_cc"          => null,
                        "email_subject"     => $subject,
                        "email_body"        => $body
                    );
                    $this->db->insert('sys_emailed', $email_data);
                }

                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Email successfully verified.</div>');
                redirect(site_url('user/email_verification_status'), 'refresh');
            } else {
                // details cannot be retrieved
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Details cannot be retrieved. Contact Admin for assistance.</div>');
                redirect(site_url('user/email_verification_status'), 'refresh');
            }
        } else {
            redirect(site_url(), 'refresh');
        }
    }

    public function test_email() {
        if ($this->Mailing->send_email('omondireaggan@gmail.com', 'TEST', 'Hello world')) {
            echo 'Success';
        } else {
            echo 'Failed!';
        }
    }

    public function daraja () {
        $phone = $_POST['phone'];
        $amount = $_POST['amount'];
        $reference = $_POST['reference'];
        $subscription_id = $_POST['subscription_id'];
        echo $this->billing->daraja($phone, $amount, $reference, $subscription_id);
    }
}
