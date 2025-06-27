<?php
class MY_Controller extends CI_Controller
{
  public $CI = NULL;
  public $source_version = "1.3.9";
  public function __construct()
  {
    parent::__construct();
    $this->CI = &get_instance();
  }
  public function load_info()
  {
    //CHECK LANGUAGE IN SESSION ELSE FROM DB
    if (!$this->session->has_userdata('language')) {
      $this->load->model('language_model');
      $this->language_model->set();
    }
    $this->lang->load($this->session->userdata('language'), $this->session->userdata('language'));
    //End

  }

  //Overal permissions
  public function permissions($permission = '')
  {
    #If he the Admin
    if ($this->session->userdata('superuser') == 1) {
      return true;
    }

    //get the permissions
    $tot = $this->db->select("permission")->from('roles')->where('role_id', $_SESSION['userrole'])->get()->row('permission');
    if ($tot == null) {
      return false;
    } else {
      if (in_array($permission, json_decode($tot))) {
        return true;
      } else return false;
    }
  }

  public function check()
  {
    $code = `wmic bios get serialnumber 2>&1`;
    $get = $this->db->select('*')->from('tlj')->where('id', 1)->get()->row();
    $today = date('Y-m-d');
    if (password_verify($code, $get->column_one) && password_verify(0, $get->column_three) && $get->column_six >= $today) {  //active
      return true;
    } else {  //inactive
      return false;
    }
  }
  public function check_days()
  {
    //check expiry date
    $get = $this->db->select('*')->from('tlj')->where('id', 1)->get()->row();
    return $get->column_six;
  }


  public function eighteen()
  {
    return date('Y-m-d', strtotime('18 years ago'));
    // return date('Y-m-d');
  }

  public function permission_check($value = '')
  {
    if (!$this->permissions($value)) {
      show_error("Access Denied", 403, $heading = "You Don't Have Enough Permission!!");
    }
    return true;
  }

  public function get_current_version_of_db()
  {
    return $this->db->select('version')->from('db_sitesettings')->get()->row()->version;
  }

  public function encryptStringArray($data, $key = null)
  {
    $key = 'bRuD5WYw5wd0rdHR9yLlM6wt2vteuiniQBqE70nAuhU=';
    // Remove the base64 encoding from our key
    $encryption_key = base64_decode($key);
    // Generate an initialization vector
    $secret_iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    // Encrypt the data using AES 256 encryption in CBC mode using our encryption key and initialization vector.

    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $encryption_key, 0, $iv);
    // The $iv is just as important as the key for decrypting, so save it with our encrypted data using a unique separator (::)
    return base64_encode($encrypted . '::' . $iv);
  }

  public function decryptStringArray($data, $key = null)
  {
    $key = 'bRuD5WYw5wd0rdHR9yLlM6wt2vteuiniQBqE70nAuhU=';
    // Remove the base64 encoding from our key
    $encryption_key = base64_decode($key);
    //Base64decode the data
    $decoded_data = base64_decode($data);
    // To decrypt, split the encrypted data from our IV - our unique separator used was "::"
    list($encrypted_data, $iv) = explode('::', $decoded_data, 2);
    return openssl_decrypt($encrypted_data, 'aes-256-cbc', $encryption_key, 0, $iv);
  }

  public function order_reference()
  {
    $org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
    $initial = $org->org_initial;
    $y = date('y');
    $m = str_pad(date('m'), 2, '0', STR_PAD_LEFT);
    $max_attempts = 10;
    $attempt = 0;
    do {
        $new_id = str_pad(($org->orders_autoincrement + rand(1, 999)), 3, '0', STR_PAD_LEFT);
        $reference = $initial . $y . $m . $new_id;
        $exists = $this->db->where('org_id', $_SESSION['orgid'])
                          ->where('bill_no', $reference)
                          ->get('orders')
                          ->num_rows();
        $attempt++;
    } while ($exists > 0 && $attempt < $max_attempts);
    if ($exists > 0) {
        // fallback: use timestamp
        $reference = $initial . $y . $m . time();
    }
    return $reference;
  }

  public function profile_percentage()
  {
    $this_org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();  //50%
    $this_user = $this->db->where('entity_id', $_SESSION['userid'])->get('entitys')->row(); //50%
    $profile_percentage = 0;
    if ($this_org->address != null && $this_org->address != '') $profile_percentage += 10;
    if ($this_org->box_number != null && $this_org->box_number != '') $profile_percentage += 10;
    if ($this_org->kra_pin != null && $this_org->kra_pin != '') $profile_percentage += 10;
    if ($this_org->mpesa_details != null && $this_org->mpesa_details != '') $profile_percentage += 10;
    if ($this_org->logo != 'POS-JiPOS-logo.png' && $this_org->logo != '') $profile_percentage += 10;

    if ($this_user->gender != null && $this_user->gender != '') $profile_percentage += 10;
    if ($this_user->dob != null && $this_user->dob != '') $profile_percentage += 10;
    if ($this_user->entity_address != null && $this_user->entity_address != '') $profile_percentage += 10;
    if ($this_user->entity_address != null && $this_user->entity_address != '') $profile_percentage += 10;
    if ($this_user->profile_picture != 'user.jpg' && $this_user->profile_picture != '') $profile_percentage += 10;

    return $profile_percentage;
  }

  public function license()
  {
    $latest_subscriptions = $this->db->select('expiry')->from('subscriptions')->where('org_id', $_SESSION['orgid'])->where('paid = 1')->order_by('id desc')->limit(1)->get()->row();
    if ($latest_subscriptions) {
      if (strtotime(date('Y-m-d H:i:s')) > strtotime($latest_subscriptions->expiry)) {
        // expired
        return false;
      } else {
        // active
        return true;
      }
    } else {
      return false;
    }
  }

  public function default_currency()
  {
    $currency = $this->db->select('a.currency_id, b.currency_code, b.narrative')
      ->from('orgs as a')
      ->join('currencies as b', 'a.currency_id = b.currency_id')
      ->where('a.org_id', $_SESSION['orgid'])->get()->row();
    return $currency;
  }

  public function order_currency($order_id)
  {
    $currency = $this->db->select('a.currency_id, b.currency_code')
      ->from('orders as a')
      ->join('currencies as b', 'a.currency_id = b.currency_id')
      ->where('a.order_id', $order_id)->get()->row('currency_code');
    return $currency;
  }

}
