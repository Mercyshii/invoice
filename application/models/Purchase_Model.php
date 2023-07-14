<?php

class Purchase_Model extends CI_Model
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

    public function purchase_header ($orgid = null, $from_date = null, $to_date = null) {
        #all quotations
        $this->db->select ("a.*,
                            b.contact_person_name, b.contact_person_phone, b.contact_person_email, b.company_name, b.company_phone, b.company_email, b.zip_code, b.city, b.address,
                            c.transaction_type_name,
                            d.status_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->join('transaction_types as c', 'c.transaction_type_id = a.transaction_type_id');
        $this->db->join('status as d', 'a.status_id = d.status_id');
        $this->db->where("a.transaction_type_id = 2"); 

        if($orgid != null)
            $this->db->where("a.org_id", $orgid); 

        if($from_date != null && $to_date != null)
            $this->db->where("a.order_date BETWEEN '$from_date' AND '$to_date' "); 
            
        $this->db->order_by('a.order_id DESC');
        $result = $this->db->get();
        return $result->result();
    }

    public function purchase_items ($order_id) {
        #all quotations
        $this->db->select ("a.*,
                            b.item_name, b.barcode, c.tax_type_name");
        $this->db->from('order_items as a');
        $this->db->join('items as b', 'a.item_id = b.item_id');
        $this->db->join('tax_types as c', 'a.tax_type_id = c.tax_type_id');
        $this->db->where("a.order_id", $order_id); 
        $result = $this->db->get();
        return $result->result();
    }

    public function this_purchase ($order_id) {
        #all quotations
        $this->db->select ("a.*,
                            b.contact_person_name, b.contact_person_phone, b.contact_person_email, b.company_name, b.company_phone, b.company_email, b.zip_code, b.city, b.address,
                            c.transaction_type_name,
                            d.status_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->join('transaction_types as c', 'c.transaction_type_id = a.transaction_type_id');
        $this->db->join('status as d', 'a.status_id = d.status_id');
        $this->db->where("a.order_id", $order_id);             
        $this->db->order_by('a.order_id DESC');
        $result = $this->db->get();
        return $result->row();
    }
}




