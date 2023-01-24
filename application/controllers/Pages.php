<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends MY_Controller {
    
    function __construct()
    {
        parent::__construct();
        $this->data['system'] = 'PoS';
    }


    public function logout(){
        $this->session->sess_destroy();
        redirect('pages/signin', 'refresh');
     }
  

    public function register() {
        $this->load->view('register');
    }

    public function signin() {
        #first destroy all sessions
         #var_dump($this->session->all_userdata()); exit();
        $this->session->sess_destroy();
        $this->data['page'] = 'Login';
      
        $this->load->view('signin', $this->data);
    }

    
    /*** End POS Login ***/ 



}











