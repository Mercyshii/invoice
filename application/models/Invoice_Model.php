<?php

class Invoice_Model extends CI_Model
{
    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }

    // datatable start
    var $column_search_sales = array(
        'a.order_id', 'a.transaction_type_id', 'a.org_id', 'a.user_id', 'a.client_id', 'a.status_id', 'a.currency_id', 'a.bill_no', 'a.reference', 'a.lpo_number', 'a.order_date', 'a.due_date', 'a.sub_total', 'a.order_balance', 'a.tax_amount', 'a.discount_amount', 'a.discount_type', 'a.discount_field', 'a.narrative', 'a.enable_tax_information', 'a.recurrent_frequency', 'a.time_stamp',
        'b.contact_person_name', 'b.contact_person_phone', 'b.contact_person_email', 'b.company_name', 'b.company_phone', 'b.company_email', 'b.zip_code', 'b.city', 'b.address',
        'c.transaction_type_name',
        'd.status_name'
    );
    var $order4 = array('a.order_id' => 'desc'); // default order

    public function _get_invoice_datatables_query($orgid = null)
    {
        $i = 0;

        $from_date = (isset($_GET['from_date'])) ? date('Y-m-d', strtotime($_GET['from_date'])) : null;
        $to_date = (isset($_GET['to_date'])) ? date('Y-m-d', strtotime($_GET['to_date'])) : null;

        $this->db->select("a.*,
                b.contact_person_name, b.contact_person_phone, b.contact_person_email, b.company_name, b.company_phone, b.company_email, b.zip_code, b.city, b.address,
                c.transaction_type_name,
                d.status_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->join('transaction_types as c', 'c.transaction_type_id = a.transaction_type_id');
        $this->db->join('status as d', 'a.status_id = d.status_id');
        $this->db->where("a.transaction_type_id = 11");

        if($orgid == null) {
            $orgid = $_SESSION['orgid'];
        }

        if ($orgid != null) {
            $this->db->where("a.org_id", $orgid);
        }

        if ($from_date != null && $to_date != null) {
            $this->db->where("a.date_time BETWEEN '$from_date' AND '$to_date' ");
        }

        $this->db->order_by('a.time_stamp DESC');

        foreach ($this->column_search_sales as $item) { // loop column 

            if ($_GET['search']['value']) { // if datatable send POST for search
                if ($i === 0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_GET['search']['value']);
                } else {
                    $this->db->or_like($item, $_GET['search']['value']);
                }
                if (count($this->column_search_sales) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_GET['order'])) // here order processing
        {
            $this->db->order_by($this->column_search_sales[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
        } else if (isset($this->order4)) {
            $order = $this->order4;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    function get_invoice_datatables($orgid = null)
    {
        $this->_get_invoice_datatables_query($orgid);
        if ($_GET['length'] >= 0) {
            $this->db->limit($_GET['length'], $_GET['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function invoice_count($orgid = null)
    {
        if($orgid == null) $orgid = $_SESSION['orgid'];
        $this->db->select('order_id');
        $this->db->from('orders');
        $this->db->where("transaction_type_id IN (11)");
        $this->db->where("org_id", $orgid);
        return  $this->db->get()->num_rows();
    }
    function count_invoice_filtered($orgid = null)
    {
        $this->_get_invoice_datatables_query($orgid);
        $query = $this->db->get();
        return $query->num_rows();
    }
    // datatable end

    // recurrent invoices start
    public function _get_rinvoice_datatables_query()
    {
        $i = 0;

        $orgid = (isset($_GET['orgid'])) ? $_GET['orgid'] : null;
        $from_date = (isset($_GET['from_date'])) ? date('Y-m-d', strtotime($_GET['from_date'])) : null;
        $to_date = (isset($_GET['to_date'])) ? date('Y-m-d', strtotime($_GET['to_date'])) : null;

        $this->db->select("a.*,
                b.contact_person_name, b.contact_person_phone, b.contact_person_email, b.company_name, b.company_phone, b.company_email, b.zip_code, b.city, b.address,
                c.transaction_type_name,
                d.status_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->join('transaction_types as c', 'c.transaction_type_id = a.transaction_type_id');
        $this->db->join('status as d', 'a.status_id = d.status_id');
        $this->db->where("a.transaction_type_id = 12");

        $orgid = $_SESSION['orgid'];

        if ($orgid != null) {
            $this->db->where("a.org_id", $orgid);
        }

        if ($from_date != null && $to_date != null) {
            $this->db->where("a.date_time BETWEEN '$from_date' AND '$to_date' ");
        }

        $this->db->order_by('a.time_stamp DESC');

        foreach ($this->column_search_sales as $item) { // loop column 

            if ($_GET['search']['value']) { // if datatable send POST for search
                if ($i === 0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_GET['search']['value']);
                } else {
                    $this->db->or_like($item, $_GET['search']['value']);
                }
                if (count($this->column_search_sales) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_GET['order'])) // here order processing
        {
            $this->db->order_by($this->column_search_sales[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
        } else if (isset($this->order4)) {
            $order = $this->order4;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    function get_rinvoice_datatables()
    {
        $this->_get_rinvoice_datatables_query();
        if ($_GET['length'] >= 0) {
            $this->db->limit($_GET['length'], $_GET['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function rinvoice_count()
    {
        $orgid = $_SESSION['orgid'];
        $this->db->select('order_id');
        $this->db->from('orders');
        $this->db->where("transaction_type_id IN (12)");
        $this->db->where("org_id", $orgid);
        return  $this->db->get()->num_rows();
    }
    function count_rinvoice_filtered()
    {
        $this->_get_rinvoice_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    // recurrent invoices end

    public function invoice_header($orgid = null, $from_date = null, $to_date = null)
    {
        #all quotations
        $this->db->select("a.*,
                            b.contact_person_name, b.contact_person_phone, b.contact_person_email, b.company_name, b.company_phone, b.company_email, b.zip_code, b.city, b.address,
                            c.transaction_type_name,
                            d.status_name");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->join('transaction_types as c', 'c.transaction_type_id = a.transaction_type_id');
        $this->db->join('status as d', 'a.status_id = d.status_id');
        $this->db->where("a.transaction_type_id = 11");

        if ($orgid != null)
            $this->db->where("a.org_id", $orgid);

        if ($from_date != null && $to_date != null)
            $this->db->where("a.order_date BETWEEN '$from_date' AND '$to_date' ");

        $this->db->order_by('a.order_id DESC');
        $result = $this->db->get();
        return $result->result();
    }

    public function invoice_items($order_id)
    {
        #all quotations
        $this->db->select("a.*,
                            b.item_name, b.barcode, c.tax_type_name");
        $this->db->from('order_items as a');
        $this->db->join('items as b', 'a.item_id = b.item_id');
        $this->db->join('tax_types as c', 'a.tax_type_id = c.tax_type_id');
        $this->db->where("a.order_id", $order_id);
        $result = $this->db->get();
        return $result->result();
    }

    public function this_invoice($order_id)
    {
        #all quotations
        $this->db->select("a.*,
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
