<?php

class Billing_Model extends CI_Model
{
    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }
    public function quotes ($orgid = null, $from_date = null, $to_date = null) {
        #all sales
        $this->db->select ("
            orders.*,
            
            entitys.firstname, entitys.secondname, entitys.lastname, entitys.phone, entitys.id_passport, entitys.email,
           
            (SELECT CONCAT(ifnull(entitys.firstname,''),' ',ifnull(entitys.secondname,''),' ',ifnull(entitys.lastname,'')) FROM entitys WHERE entitys.entity_id = orders.customer_supplier_id ) AS customer_supplier_name,

            (SELECT SUM(payment_amount) FROM order_payments WHERE orders.order_id = order_payments.order_id) AS total_paid
            
            FROM orders
        ", FALSE);
        $this->db->where('orders.type','Quote'); 
        $this->db->join('entitys', 'entitys.entity_id = orders.entity_id');
        $this->db->where('orders.org_id', $_SESSION['orgid']); 
        if($from_date != null && $to_date != null)
            $this->db->where("orders.date_time BETWEEN '$from_date' AND '$to_date' "); 
        $this->db->order_by('orders.time_stamp DESC');
        $result = $this->db->get();
        return $result->result();
        #return $this->db->last_query();
    }
}




