<?php

class James_Test_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }


   public function get_clients () {
    return $this->db->select('company_name, contact_person_name, client_id, contact_person_phone, contact_person_email, city')
    ->from('clients')
    ->get()->result();
   }



   public function add_client($data) {
       try {
           // Log the incoming data
           log_message('debug', 'Attempting to add client with data: ' . json_encode($data));

           // Ensure all required fields are present
           $required_fields = ['company_name', 'contact_person_name', 'contact_person_phone', 'contact_person_email', 'org_id'];
           foreach ($required_fields as $field) {
               if (!isset($data[$field]) || empty($data[$field])) {
                   log_message('error', 'Missing required field: ' . $field);
                   return false;
               }
           }

           $result = $this->db->insert('clients', $data);
           
           if (!$result) {
               log_message('error', 'Database error: ' . $this->db->error()['message']);
               return false;
           }

           log_message('debug', 'Successfully added client with ID: ' . $this->db->insert_id());
           return true;

       } catch (Exception $e) {
           log_message('error', 'Exception while adding client: ' . $e->getMessage());
           return false;
       }
   }


   public function delete_clients($id) {
       // Check if client exists first
       $client = $this->db->where('client_id', $id)
                         ->get('clients')
                         ->row();

       if (!$client) {
           return false;
       }

       return $this->db->delete('clients', array('client_id' => $id));
   }
  
   public function get_client_by_id($id) {
       return $this->db->get_where('clients', array('client_id' => $id))->row();
   }

   public function update_client($client_id, $data) {
       $this->db->where('client_id', $client_id);
       return $this->db->update('clients', $data);
   }

}
