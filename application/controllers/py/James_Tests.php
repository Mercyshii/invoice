<?php
defined('BASEPATH') or exit('No direct script access allowed');

class James_Tests extends MY_Controller
{

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();
        $this->load->model('James_Test_Model');
        
        // Initialize empty arrays for both lists
        $this->data['clients'] = array();
        $this->data['companies'] = array();
        $this->data['users'] = array();
    }

    

    public function clients_list() {
        $this->data['clients'] = $this->James_Test_Model->get_clients();
        $this->load->view('tests/James_users', $this->data);
    }

    public function add_client() {
        $this->data['error'] = $this->session->flashdata('error');
        $this->data['success'] = $this->session->flashdata('success');
        $this->load->view('tests/James_add_client', $this->data);
    }

    public function save_client() {
        if ($this->input->method() !== 'post') {
            redirect('py/James_tests/add_client');
            return;
        }

        // Validate required fields
        $required_fields = ['company_name', 'contact_person_name', 'contact_person_phone', 'contact_person_email'];
        foreach ($required_fields as $field) {
            if (empty($this->input->post($field))) {
                $this->session->set_flashdata('error', "Please fill in all required fields.");
                redirect('py/James_tests/add_client');
                return;
            }
        }

        $client_data = array(
            'company_name' => $this->input->post('company_name'),
            'contact_person_name' => $this->input->post('contact_person_name'),
            'contact_person_phone' => $this->input->post('contact_person_phone'),
            'contact_person_email' => $this->input->post('contact_person_email'),
            'org_id' => 1  // Setting a default org_id for testing
        );

        try {
            $result = $this->James_Test_Model->add_client($client_data);
            
            if ($result) {
                $this->session->set_flashdata('success', "Client added successfully!");
                redirect('py/James_tests/clients_list');
            } else {
                $this->session->set_flashdata('error', "Error adding client. Please try again.");
                redirect('py/James_tests/add_client');
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', "An error occurred while adding the client. Please try again.");
            redirect('py/James_tests/add_client');
        }
    }

   
  

    public function edit_client($id = null) {
        if ($id === null) {
            $this->session->set_flashdata('error', 'No client ID provided');
            redirect('py/James_tests/clients_list');
        }

        $this->data['client'] = $this->James_Test_Model->get_client_by_id($id);
        
        if (!$this->data['client']) {
            $this->session->set_flashdata('error', 'Client not found');
            redirect('py/James_tests/clients_list');
        }

        $this->load->view('tests/James_edit_client', $this->data);
    }

    public function update_client() {
        if ($this->input->method() !== 'post') {
            redirect('py/James_tests/clients_list');
        }

        $client_id = $this->input->post('client_id');
        $client_data = array(
            'company_name' => $this->input->post('company_name'),
            'contact_person_name' => $this->input->post('contact_person_name'),
            'contact_person_phone' => $this->input->post('contact_person_phone'),
            'contact_person_email' => $this->input->post('contact_person_email')
        );

        $result = $this->James_Test_Model->update_client($client_id, $client_data);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Client updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Error updating client. Please try again.');
        }
        
        redirect('py/James_tests/clients_list');
    }

    public function delete_clients($id = null) {
        if ($id === null) {
            $this->session->set_flashdata('error', 'No client ID provided');
            redirect('py/James_tests/clients_list');
            return;
        }

        $result = $this->James_Test_Model->delete_clients($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Client deleted successfully');
            redirect('py/James_tests/clients_list');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete client');
            redirect('py/James_tests/clients_list');
        }
    }
}
