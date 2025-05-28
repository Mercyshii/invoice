<?php

class Test_Model extends CI_Model
{
    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }

   public function get_users () {
     return $this->db->select('firstname, secondname, phone, email')
                    ->from('entitys')
                    ->get()->result();
   }

}
