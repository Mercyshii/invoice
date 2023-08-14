<?php

class Admin_Model extends CI_Model
{
    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }

    // datatable start
    var $column_search_subscribers = array(
        'a.email','a.firstname','a.secondname','a.lastname','a.phone','a.gender','a.dob','a.id_passport','a.entity_address','a.nationality','a.occupation',
        'b.org_name','b.phone','b.email','b.kra_pin','b.vat_no',
        'c.name',
        'd.status_name'
    );
    var $order_by = array('a.entity_id' => 'desc'); // default order

    public function _get_subscribers_datatables_query()
    {
        $i = 0;
        $this->db->select("a.*,
                b.org_name, b.phone as org_phone, b.email as org_email, b.kra_pin, b.vat_no, b.country_id,
                c.name,
                d.status_name");
        $this->db->from('entitys as a');
        $this->db->join('orgs as b', 'a.org_id = b.org_id');
        $this->db->join('countries as c', 'c.country_id = b.country_id','left');
        $this->db->join('status as d', 'a.status_id = d.status_id','left');
        $this->db->where("a.entity_id <> '$_SESSION[userid]'");

        $this->db->order_by('a.time_stamp DESC');

        foreach ($this->column_search_subscribers as $item) { // loop column 

            if ($_GET['search']['value']) { // if datatable send POST for search
                if ($i === 0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_GET['search']['value']);
                } else {
                    $this->db->or_like($item, $_GET['search']['value']);
                }
                if (count($this->column_search_subscribers) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_GET['order'])) // here order processing
        {
            $this->db->order_by($this->column_search_subscribers[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
        } else if (isset($this->order_by)) {
            $order = $this->order_by;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    function get_subscribers_datatables()
    {
        $this->_get_subscribers_datatables_query();
        if ($_GET['length'] >= 0) {
            $this->db->limit($_GET['length'], $_GET['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function subscribers_count()
    {
        $this->db->select('entity_id');
        $this->db->from('entitys');
        $this->db->where("entity_id <> '$_SESSION[userid]'");
        return  $this->db->get()->num_rows();
    }
    function count_subscribers_filtered()
    {
        $this->_get_subscribers_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    // datatable end

    // MPESA START
    var $column_search_mpesa = array(
        'a.MerchantRequestID','a.PhoneNumber','a.TransID','a.TransactionDate','a.Amount','a.BusinessShortCode','a.ThirdPartyTransID','a.MpesaReceiptNumber','a.CheckoutRequestID','a.MiddleName','a.ResultCode','a.ResultDesc','a.payment_status','a.time_stamp',
        'b.org_name'
    );
    var $mpesa_order_by = array('a.mpesa_payment_id' => 'desc'); // default order

    public function _get_mpesa_datatables_query()
    {
        $i = 0;
        $this->db->select("a.MerchantRequestID,a.PhoneNumber,a.TransID,a.TransactionDate,a.Amount,a.BusinessShortCode,a.ThirdPartyTransID,a.MpesaReceiptNumber,a.CheckoutRequestID,a.MiddleName,a.ResultCode,a.ResultDesc,a.payment_status,a.time_stamp,
                            b.org_name");
        $this->db->from('mpesa_payments as a');
        $this->db->join('orgs as b', 'a.Org_id = b.org_id','left');

        $this->db->order_by('a.time_stamp DESC');

        foreach ($this->column_search_mpesa as $item) { // loop column 

            if ($_GET['search']['value']) { // if datatable send POST for search
                if ($i === 0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_GET['search']['value']);
                } else {
                    $this->db->or_like($item, $_GET['search']['value']);
                }
                if (count($this->column_search_mpesa) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_GET['order'])) // here order processing
        {
            $this->db->order_by($this->column_search_mpesa[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
        } else if (isset($this->mpesa_order_by)) {
            $order = $this->mpesa_order_by;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    function get_mpesa_datatables()
    {
        $this->_get_mpesa_datatables_query();
        if ($_GET['length'] >= 0) {
            $this->db->limit($_GET['length'], $_GET['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function mpesa_count()
    {
        $this->db->select('mpesa_payment_id');
        $this->db->from('mpesa_payments');
        return  $this->db->get()->num_rows();
    }
    function count_mpesa_filtered()
    {
        $this->_get_mpesa_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    // MPESA END

    // SUBSCRIPTIONS START
    var $column_search_subscription = array(
        'a.org_id','a.amount','a.start','a.expiry','a.plan','a.reference','a.status','a.paid','a.merchantrequestid','a.checkoutrequestid','a.responsecode','a.api_response_message','a.phone','a.card_number','a.card_expiry','a.card_cvv','a.time_stamp',
        'b.org_name',
        'c.status_name'
    );
    var $subscription_order_by = array('a.id' => 'desc'); // default order

    public function _get_subscription_datatables_query()
    {
        $i = 0;
        $this->db->select("a.org_id,a.amount,a.start,a.expiry,a.plan,a.reference,a.status,a.paid,a.merchantrequestid,a.checkoutrequestid,a.responsecode,a.api_response_message,a.phone,a.card_number,a.card_expiry,a.card_cvv,a.time_stamp,
                            b.org_name,
                            c.status_name");
        $this->db->from('subscriptions as a');
        $this->db->join('orgs as b', 'a.org_id = b.org_id');
        $this->db->join('status as c', 'a.status = c.status_id','left');

        $this->db->order_by('a.time_stamp DESC');

        foreach ($this->column_search_subscription as $item) { // loop column 

            if ($_GET['search']['value']) { // if datatable send POST for search
                if ($i === 0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_GET['search']['value']);
                } else {
                    $this->db->or_like($item, $_GET['search']['value']);
                }
                if (count($this->column_search_subscription) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_GET['order'])) // here order processing
        {
            $this->db->order_by($this->column_search_subscription[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
        } else if (isset($this->subscription_order_by)) {
            $order = $this->subscription_order_by;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    function get_subscription_datatables()
    {
        $this->_get_subscription_datatables_query();
        if ($_GET['length'] >= 0) {
            $this->db->limit($_GET['length'], $_GET['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function subscription_count()
    {
        $this->db->select('id');
        $this->db->from('subscriptions');
        return  $this->db->get()->num_rows();
    }
    function count_subscription_filtered()
    {
        $this->_get_subscription_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    // SUBSCRIPTIONS END


}
