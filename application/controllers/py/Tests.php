<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tests extends MY_Controller
{

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();
        $this->load->model('Test_Model');
    }

    public function users_list() {
        $this->data['users'] = $this->Test_Model->get_users();
        
        $this->load->view('tests/users', $this->data);
    }

    

}
