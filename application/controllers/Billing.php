<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Billing extends MY_Controller
{

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        $this->role = $_SESSION['userrole'];
        $this->username = $this->session->userdata('username');
        if (!isset($_SESSION['username'])) {
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        } else {
            #echo "Success";
            $this->load->model('Majorselects');
            $this->load->model('Mailing');
            $this->load->model('Billing_Model', 'billing');

            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }

    public function dashboard()
    {
        #user profile
        $this->data['page'] = 'Billing';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['tax_types'] = $this->db->order_by('tax_type_name asc')->get('tax_types')->result();

        $this->load->view('inc/header', $this->data);
        $this->load->view('billing/dashboard', $this->data);
        $this->load->view('inc/footer');
    }

    public function update_payment_mode()
    {
        if (isset($_POST)) {
            $from_data = array(
                "payment_phone" => $_POST['phone_number'],
                "card_number" => $_POST['card_number'],
                "card_expiry" => $_POST['card_expiry'],
                "card_cvv" => $_POST['card_cvv'],
                "default_payment_mode" => $_POST['default_paymentmode'],
            );
            if ($this->db->update('entitys', $from_data, array('entity_id' => $_SESSION['userid']))) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! Payment options updated successfully.</div>');
                redirect(site_url('billing/dashboard'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('billing/dashboard'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Action prohibited.</div>');
            redirect(site_url('billing/dashboard'));
        }
    }

    public function pay_sasa()
    {
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if (isset($_POST['plan'])) {
            $last_expiry = date("Y-m-d H:i:s");
            $user = $this->db->where('entity_id', $_SESSION['userid'])->get('entitys')->row();
            if($user->default_payment_mode == 'MPesa' && ($user->payment_phone == '' || $user->payment_phone == null)) {
                $resp = array('resp' => 0, 'message' => 'Payment Mode Not Set');
                echo json_encode($resp);
                exit();
            }
            if($user->default_payment_mode == 'Card' && ($user->card_number == '' || $user->card_expiry == '' || $user->card_cvv == '')) {
                $resp = array('resp' => 0, 'message' => 'Card Payment Details Not Set Correctly');
                echo json_encode($resp);
                exit();
            }

            $last_subscription = $this->db->select('*')->from('subscriptions')->where('org_id', $_SESSION['orgid'])->where("status IN (0,1)")->order_by('id desc')->limit(1)->get()->row();
            if ($last_subscription) {
                $last_expiry = $last_subscription->expiry;
            }
            $subscription_fee = $this->db->where('id', 1)->get('company')->row('subscription_fee');
            $plan = $_POST['plan'];
            $amount = $subscription_fee;
            if ($plan == 60) {
                $amount = $subscription_fee * 2;
            } elseif ($plan == 90) {
                $amount = $subscription_fee * 3;
            }

            $permitted_chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZJIPOSAAAAAABBBBBBDDDDDDDZZZZZZZZZYYYYYYYRRRRRRRSJJJJJJHDIUNDEUCGVSKHIUYKJGYSUGXSXYLSGYXSXJKHKYSBXSLGXJWPJINBWBXYUBXOIUHBWJJJSKSHGUGYUDWHOWHDYGDWBIUDWGWXUYGVXAYGXAXYXV';
            $reference = substr(str_shuffle($permitted_chars), 0, 10);

            // $expiry_date = date_create($last_expiry);
            // date_add($expiry_date, date_interval_create_from_date_string($plan . " days"));
            // $new_date = date_format($expiry_date,"Y-m-d");

            // $expiry_date = date("Y-m-d H:i:sa", strtotime($new_date));

            $expiry_date = date('Y-m-d H:i:s', strtotime($last_expiry . ' + ' . $plan . ' days'));

            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'amount' => $amount,
                'start' => $last_expiry,
                'expiry' => $expiry_date,
                'plan' => $plan,
                'reference' => $reference,
                'status' => 3, //unpaid
            );
            $this->db->insert('subscriptions', $form_data);
            $resp = $this->billing->daraja($user->payment_phone, $amount, $reference, $this->db->insert_id());
        }

        echo json_encode($resp);
    }
}
