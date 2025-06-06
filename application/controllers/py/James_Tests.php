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

    public function users_list() {
        $this->data['users'] = $this->James_Test_Model->get_users();
        
        $this->load->view('tests/James_users', $this->data);
    }

    public function clients_list() {
        $this->data['clients'] = $this->James_Test_Model->get_clients();
        $this->load->view('tests/James_users', $this->data);
    }

    public function companies_list() {
        $this->data['companies'] = $this->James_Test_Model->get_companies();
        $this->load->view('tests/James_users', $this->data);
    }

    public function all_lists() {
        $this->data['clients'] = $this->James_Test_Model->get_clients();
        $this->data['companies'] = $this->James_Test_Model->get_companies();
        $this->data['users'] = $this->James_Test_Model->get_users();
        $this->load->view('tests/James_users', $this->data);    }

    public function add_client() {
        $this->load->view('tests/James_add_client', $this->data);
    }

    public function save_client() {
        if ($this->input->method() !== 'post') {
            redirect('py/James_tests/James_add_client');
        }

        $client_data = array(
            'company_name' => $this->input->post('company_name'),
            'contact_person_name' => $this->input->post('contact_person_name'),
            'contact_person_phone' => $this->input->post('contact_person_phone'),
            'contact_person_email' => $this->input->post('contact_person_email'),
            'org_id' => $this->input->post('contact_person_email'), // Assuming you have orgid in session
        );

        $result = $this->James_Test_Model->add_client($client_data);
        
        if ($result) {
            $this->data['success'] = "Client added successfully!";
        } else {
            $this->data['error'] = "Error adding client. Please try again.";
        }
        
        $this->load->view('tests/James_add_client', $this->data);
    }

    public function add_company() {
        $this->load->view('tests/James_add_company', $this->data);
    }

    public function save_company() {
        if ($this->input->method() !== 'post') {
            redirect('py/James_tests/James_add_company');
        }

        $company_data = array(
            'company_name' => $this->input->post('company_name'),
            'phone' => $this->input->post('phone'),
            'email' => $this->input->post('email'),
            'subscription_fee' => $this->input->post('subscription_fee'),
            
        );

        $result = $this->James_Test_Model->add_company($company_data);
        
        if ($result) {
            $this->data['success'] = "Company added successfully!";
        } else {
            $this->data['error'] = "Error adding company. Please try again.";
        }
        
        $this->load->view('tests/James_add_company', $this->data);
    }

    public function add_user() {
        $this->load->view('tests/James_add_user', $this->data);
    }

    public function save_user() {
        if ($this->input->method() !== 'post') {
            redirect('py/James_tests/James_add_user');
        }

        $user_data = array(
            'firstname' => $this->input->post('firstname'),
            'secondname' => $this->input->post('secondname'),
            'phone' => $this->input->post('phone'),
            'email' => $this->input->post('email'),
            
        );

        $result = $this->James_Test_Model->add_user($user_data);
        
        if ($result) {
            $this->data['success'] = "User added successfully!";
        } else {
            $this->data['error'] = "Error adding user. Please try again.";
        }
        
        $this->load->view('tests/James_add_user', $this->data);
    }

    public function delete_clients($id = null) {
        if ($id === null) {
            $this->session->set_flashdata('error', 'No client ID provided');
            redirect('py/James_tests/James_clients_list');
        }

        $result = $this->James_Test_Model->delete_clients($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Client deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete client. Client may not exist or has been already deleted.');
        }
        
        redirect('py/James_tests/James_clients_list');
    }
    public function update_user() {
        $field = $this->input->post('field');
        $identifier = $this->input->post('identifier');
        $new_value = $this->input->post('new_value');

        if ($field && $identifier && $new_value) {
            $success = $this->James_Test_Model->update_user_field($identifier, $field, $new_value);

            if ($success) {
                $this->session->set_flashdata('message', 'User record updated successfully!');
                redirect('py/James_tests/James_users_list');
            } else {
                $this->session->set_flashdata('message', 'Invalid field or update failed.');
                redirect('py/James_tests/James_users_list');
            }
        } else {
            $this->session->set_flashdata('message', 'All fields are required.');
            redirect('py/James_tests/James_users_list');
        }
    }
}
