<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

    public $role;
    public $username;
    var $data;

    function __construct() {
        parent::__construct();

        if( !isset($_SESSION['userrole']) || !isset($_SESSION['username']) ){
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        }
        else{
            #echo "Success";
            $this->role = $_SESSION['userrole'];
            $this->username = $this->session->userdata('username');
            
            $this->load->model('Majorselects');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
            $active=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('status');
            if ($active==0 && isset($_SESSION['username'])) {
                // redirect(site_url('Activation/home'));
            }
        }
    }

    public function activity_summary () {
        $this->data['page'] = 'Activity Summary';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['from_date'] = $this->data['to_date'] = date('Y-m-d');
        if(isset($_POST['from_date'])) {
            $this->data['from_date'] = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $this->data['to_date'] = $_POST['to_date'];
        }

        $from_date = $this->data['from_date'];
        $to_date = $this->data['to_date'];
        $this->data['payments'] = $this->db->select('sum(a.payment_amount) as payment_amount, b.payment_mode_name')
                                            ->from('order_payments as a')
                                            ->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
                                            ->where('a.org_id', $_SESSION['orgid'])
                                            ->where("a.payment_date BETWEEN '$from_date' AND '$to_date' ")
                                            ->group_by('a.payment_mode_id')
                                            ->get()->result();
        $this->data['quotations'] = $this->db->select("sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id = 10 AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
        $this->data['invoices'] = $this->db->select("sum(order_balance) as total_balance, sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id = 11 AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
        $this->data['receipts'] = $this->db->select("sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id = 1 AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
        $this->data['pos'] = $this->db->select("sum(order_balance) as total_balance, sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id IN (2,9) AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
    
        $this->load->view('inc/header', $this->data);
        $this->load->view('reports/activity_summary', $this->data);
        $this->load->view('inc/footer');
    }
    public function activity_summary_print ($from_date, $to_date) {
        $this->data['page'] = 'Activity Summary';

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;

        $this->data['payments'] = $this->db->select('sum(a.payment_amount) as payment_amount, b.payment_mode_name')
                                            ->from('order_payments as a')
                                            ->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
                                            ->where('a.org_id', $_SESSION['orgid'])
                                            ->where("a.payment_date BETWEEN '$from_date' AND '$to_date' ")
                                            ->group_by('a.payment_mode_id')
                                            ->get()->result();
        $this->data['quotations'] = $this->db->select("sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id = 10 AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
        $this->data['invoices'] = $this->db->select("sum(order_balance) as total_balance, sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id = 11 AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
        $this->data['receipts'] = $this->db->select("sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id = 1 AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
        $this->data['pos'] = $this->db->select("sum(order_balance) as total_balance, sum(sub_total) as total_value")
                                            ->from('orders')
                                            ->where("transaction_type_id IN (2,9) AND org_id = '$_SESSION[orgid]'")
                                            ->where("order_date BETWEEN '$from_date' AND '$to_date'")
                                            ->get()->row();
    
        $this->load->view('reports/activity_summary_print', $this->data);
    }

    public function sales_summary () {
        $this->data['page'] = 'Sales Summary';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['from_date'] = $this->data['to_date'] = date('Y-m-d');
        if(isset($_POST['from_date'])) {
            $this->data['from_date'] = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $this->data['to_date'] = $_POST['to_date'];
        }

        $from_date = $this->data['from_date'];
        $to_date = $this->data['to_date'];
       $this->data['sales'] = $this->db->select("sum(a.total_amount) as total_amount, sum(a.qty) as total_qty, b.order_date, a.item_name")
                                ->from('order_items as a')
                                ->join('orders as b', 'a.order_id = b.order_id')
                                ->where("a.transaction_type_id IN (1,11) AND a.org_id = '$_SESSION[orgid]'")
                                ->where("b.order_date BETWEEN '$from_date' AND '$to_date'")
                                ->group_by('a.item_name')
                                ->order_by('a.item_name asc')
                                ->get()->result();
    
        $this->load->view('inc/header', $this->data);
        $this->load->view('reports/sales_summary', $this->data);
        $this->load->view('inc/footer');
    }
    public function sales_summary_print ($from_date, $to_date) {
        $this->data['page'] = 'Sales Summary';

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;

       $this->data['sales'] = $this->db->select("sum(a.total_amount) as total_amount, sum(a.qty) as total_qty, b.order_date, a.item_name")
                                ->from('order_items as a')
                                ->join('orders as b', 'a.order_id = b.order_id')
                                ->where("a.transaction_type_id IN (1,11) AND a.org_id = '$_SESSION[orgid]'")
                                ->where("b.order_date BETWEEN '$from_date' AND '$to_date'")
                                ->group_by('a.item_name')
                                ->order_by('a.item_name asc')
                                ->get()->result();
        $this->load->view('reports/sales_summary_print', $this->data);
    }

    public function purchase_summary () {
        $this->data['page'] = 'Purchase Summary';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['from_date'] = $this->data['to_date'] = date('Y-m-d');
        if(isset($_POST['from_date'])) {
            $this->data['from_date'] = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $this->data['to_date'] = $_POST['to_date'];
        }

        $from_date = $this->data['from_date'];
        $to_date = $this->data['to_date'];
        $this->data['sales'] = $this->db->select("sum(a.total_amount) as total_amount, sum(a.qty) as total_qty, b.order_date, a.item_name")
                                        ->from('order_items as a')
                                        ->join('orders as b', 'a.order_id = b.order_id')
                                        ->where("a.transaction_type_id IN (2,9) AND a.org_id = '$_SESSION[orgid]'")
                                        ->where("b.order_date BETWEEN '$from_date' AND '$to_date'")
                                        ->group_by('a.item_name')
                                        ->order_by('a.item_name asc')
                                        ->get()->result();
    
        $this->load->view('inc/header', $this->data);
        $this->load->view('reports/purchase_summary', $this->data);
        $this->load->view('inc/footer');
    }
    public function purchase_summary_print ($from_date, $to_date) {
        $this->data['page'] = 'Purchase Summary';

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;

        $this->data['sales'] = $this->db->select("sum(a.total_amount) as total_amount, sum(a.qty) as total_qty, b.order_date, a.item_name")
                                        ->from('order_items as a')
                                        ->join('orders as b', 'a.order_id = b.order_id')
                                        ->where("a.transaction_type_id IN (2,9) AND a.org_id = '$_SESSION[orgid]'")
                                        ->where("b.order_date BETWEEN '$from_date' AND '$to_date'")
                                        ->group_by('a.item_name')
                                        ->order_by('a.item_name asc')
                                        ->get()->result();
    
        $this->load->view('reports/purchase_summary_print', $this->data);
    }

   /* public function stock_balances () {
        $this->data['page'] = 'Stock Balances';

        $this->data['items'] = $this->db->select("a.item_name, a.barcode, a.selling_price, a.available_qty, b.unit_name")
                                        ->from('items as a')
                                        ->join('units as b', 'a.unit_id = b.unit_id', 'left')
                                        ->where("a.org_id = '$_SESSION[orgid]' AND qty_predefined = 1")
                                        ->order_by('a.item_name asc')
                                        ->get()->result();
    
        $this->load->view('inc/header', $this->data);
        $this->load->view('reports/stock_balances', $this->data);
        $this->load->view('inc/footer');
    }
    public function stock_balances_print () {
        $this->data['page'] = 'Stock Balances';

        $this->data['items'] = $this->db->select("a.item_name, a.barcode, a.selling_price, a.available_qty, b.unit_name")
                                        ->from('items as a')
                                        ->join('units as b', 'a.unit_id = b.unit_id', 'left')
                                        ->where("a.org_id = '$_SESSION[orgid]' AND qty_predefined = 1")
                                        ->order_by('a.item_name asc')
                                        ->get()->result();
    
        $this->load->view('reports/stock_balances_print', $this->data);
    }
*/
    public function supplier_balances () {
        $this->data['page'] = 'Supplier Balances';
        $this->data['balances'] = $this->db->select("sum(a.order_balance) as total_balance, sum(a.sub_total + a.tax_amount - IFNULL(a.discount_amount,0)) as total_value, b.company_name, b.contact_person_name")
                                            ->from('orders as a')
                                            ->join('suppliers as b','a.supplier_id = b.supplier_id')
                                            ->where("a.transaction_type_id IN (2,9) AND a.org_id = '$_SESSION[orgid]'")
                                            ->group_by('a.supplier_id')
                                            ->order_by('total_balance desc')
                                            ->get()->result();
    
        $this->load->view('inc/header', $this->data);
        $this->load->view('reports/supplier_balances', $this->data);
        $this->load->view('inc/footer');
    }
    public function supplier_balances_print () {
        $this->data['page'] = 'Supplier Balances';
        $this->data['balances'] = $this->db->select("sum(a.order_balance) as total_balance, sum(a.sub_total + a.tax_amount - IFNULL(a.discount_amount,0)) as total_value, b.company_name, b.contact_person_name")
                                            ->from('orders as a')
                                            ->join('clients as b','a.client_id = b.client_id')
                                            ->where("a.transaction_type_id IN (2,9) AND a.org_id = '$_SESSION[orgid]'")
                                            ->group_by('a.client_id')
                                            ->order_by('total_balance desc')
                                            ->get()->result();
    
        $this->load->view('reports/supplier_balances_print', $this->data);
    }

    public function customer_balances() {
        $this->data['page'] = 'Customer Balances';
        $this->session->set_userdata('referred_from', current_url());
        $this->data['customer_balances'] = $this->db->select('c.client_id, c.company_name, c.contact_person_name, SUM(o.order_balance) as balance, SUM(o.sub_total) as total_sales')
            ->from('clients as c')
            ->join('orders as o', 'c.client_id = o.client_id AND o.transaction_type_id = 11 AND o.org_id = c.org_id', 'left')
            ->where('c.org_id', $_SESSION['orgid'])
            ->group_by('c.client_id')
            ->having('balance > 0')
            ->get()->result();
        $this->load->view('inc/header', $this->data);
        $this->load->view('reports/customer_balances', $this->data);
        $this->load->view('inc/footer');
    }

    public function customer_balances_print() {
        $this->data['page'] = 'Customer Balances';
        $this->data['customer_balances'] = $this->db->select('c.client_id, c.company_name, c.contact_person_name, SUM(o.order_balance) as balance, SUM(o.sub_total) as total_sales')
            ->from('clients as c')
            ->join('orders as o', 'c.client_id = o.client_id AND o.transaction_type_id = 11 AND o.org_id = c.org_id', 'left')
            ->where('c.org_id', $_SESSION['orgid'])
            ->group_by('c.client_id')
            ->having('balance > 0')
            ->get()->result();
        $this->load->view('reports/customer_balances_print', $this->data);
    }


}
