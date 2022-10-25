<?php

class Inventory_Model extends CI_Model
{
    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }
    
    public function serials() {
        return $this->db->select('a.*, b.item_name, b.availability, c.department_name')
                ->from('item_single as a')
                ->join('items as b','a.item_id = b.item_id')
                ->join('departments as c','a.department_id = c.department_id','left')
                ->get()->result();
    }

    public function this_item_serials($id) {
        return $this->db->select('a.*, b.item_name, b.availability, c.department_name')
                ->from('item_single as a')
                ->join('items as b','a.item_id = b.item_id')
                ->join('departments as c','a.department_id = c.department_id','left')
                ->where('a.item_id', $id)
                ->get()->result();
    }











}




