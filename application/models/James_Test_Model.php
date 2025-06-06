<?php

class James_Test_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

   public function get_users () {
     return $this->db->select('firstname, secondname, phone, email')
                    ->from('entitys')
                    ->get()->result();
   }

   public function get_clients () {
    return $this->db->select('company_name, contact_person_name, client_id, contact_person_phone, contact_person_email, city')
    ->from('clients')
    ->get()->result();
   }

   public function get_companies () {
    return $this->db->select('company_name, phone, email, subscription_fee')
    ->from('company')
    ->get()->result();
   }

   public function add_client($data) {
       return $this->db->insert('clients', $data);
   }

   public function add_company($data) {
       return $this->db->insert('company', $data);
   }

   public function add_user($data) {
       return $this->db->insert('entitys', $data);
   }  
   public function selete_user($id) {
    $this->db->from('entitys');
   }

   public function delete_clients($id) {
       // Check if client exists first
       $client = $this->db->where('client_id', $id)->get('clients')->row();
       if (!$client) {
           return false;
       }
       return $this->db->delete('clients', array('client_id' => $id));
   }
   public function update_user_field($identifier, $field, $new_value)
    {
        // Allowed fields for security
        $allowed_fields = ['contact_person_name', 'company_name', 'city', 'company_email'];

        if (in_array($field, $allowed_fields)) {
            // Find the user by their email (or you can use ID if preferred)
            $this->db->where('company_email', $identifier);
            return $this->db->update('clients', [$field => $new_value]);
        } else {
            return false; // Invalid field
        }
    }



}
