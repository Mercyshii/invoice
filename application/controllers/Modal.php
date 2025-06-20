<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Modal extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Check if it's an AJAX request
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }
    }

    public function get_modal() {
        $modal_type = $this->input->post('modal_type');
        $data = $this->input->post('data');
        
        switch($modal_type) {
            case 'add_client':
                $this->load->view('modals/add_client_modal', $data);
                break;
            case 'edit_client':
                $this->load->view('modals/edit_client_modal', $data);
                break;
            default:
                echo 'Invalid modal type';
                break;
        }
    }
}