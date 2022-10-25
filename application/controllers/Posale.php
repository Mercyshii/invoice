<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Posale extends MY_Controller
{

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        if (!isset($_SESSION['userrole']) || !isset($_SESSION['username'])) {
            //session is not set. cancel back to login page
            redirect(site_url('pages/pos_signin'));
        } else {
            #echo "Success";
            $this->role = $_SESSION['userrole'];
            $this->username = $this->session->userdata('username');

            $this->load->model('Majorselects');
            $this->load->model('Business_Model');
            $this->load->model('Users_Model');
            $this->load->model('Inserts');

            $this->data['active_user'] = $this->Majorselects->get_user();
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('pages/signin', 'refresh');
    }

    public function signin()
    {
        redirect('pages/signin', 'refresh');
    }

    public function register()
    {
        redirect('pages/register', 'refresh');
    }

    /*** Start Index ***/
    public function home()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Dashboard';

        if (!isset($_SESSION['shop_id']))
            $_SESSION['shop_id'] = $this->db->where("default_sp", 'yes')->get("orgs")->row('org_id');

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['buyers'] = $this->Users_Model->business_users(4);
        $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();

        //get the pos mode
        $pos = $this->db->where("org_id", $_SESSION['orgid'])->get("orgs")->row('pos_mode');

        if ($_SESSION['superuser'] == 1) {
            #super admin
            // $this->load->view('inc/pos_header', $this->data);
            $this->load->view('inc/admin_header', $this->data);
            if ($pos == 1) $this->load->view('business/pos_desktop', $this->data);
            else $this->load->view('business/pos', $this->data);
            $this->load->view('inc/footer');
        } else {
            #other users
            // $this->load->view('inc/pos_header', $this->data);
            $this->load->view('inc/admin_header', $this->data);
            if ($pos == 1) $this->load->view('business/pos_desktop', $this->data);
            else $this->load->view('business/pos', $this->data);
            $this->load->view('inc/footer');
        }
    }
    /*** End Index ***/

    public function sale_edit($id)
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Edit Sale ' . '#' . $id;

        if (!isset($_SESSION['shop_id']))
            $_SESSION['shop_id'] = $this->db->where("default_sp", 'yes')->get("orgs")->row('org_id');

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->db->where("is_paymentmode", 1)->get('vw_accounts')->result();
        $this->data['buyers'] = $this->Users_Model->business_users(4);
        $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();

        $this->data['order_profile'] = $this->Majorselects->order_profile($id);
        $this->data['order_items'] = $this->Majorselects->order_items($id);

        $this->data['order_payments'] = $this->Business_Model->order_payments($id);

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('business/edit_pos', $this->data);
        $this->load->view('inc/footer');
    }

    /* Bar Start */
    public function bar()
    {
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'dashboard';

        $this->data['all_items'] = $this->Business_Model->all_items();
        $this->data['payment_modes'] = $this->Majorselects->payment_modes();
        $this->data['buyers'] = $this->Users_Model->business_users(4);
        $this->data['eating_tables'] = $this->Majorselects->all_eating_tables();

        $this->load->view('inc/pos_header', $this->data);
        $this->load->view('business/bar', $this->data);
        $this->load->view('inc/footer');
    }
    /* Bar End */

    public function get_order()
    {
        $orderid = $_POST['orderid'];
        $order = $this->db->where('order_id', $orderid)->get('orders')->row();
        $order_items = $this->db->select('a.*, b.item_name, b.barcode')
            ->from('order_items as a')
            ->join('items as b', 'a.item_id = b.item_id')
            ->where('a.order_id', $orderid)
            ->get()->result();
        echo '<form method="post" action="'.site_url('posale/split_order').'">';
?>
        <div class="row">

            <input type="hidden" class="form-control" name="order_id" value="<?=$orderid?>" />
 
            <div class="col-md-12 table-responsive" style="margin-top: 10px;">
                <table class="table table-bordered table-sm table-stripped">
                    <thead class="bg-orange">
                        <tr>
                            <th>Item</th>
                            <th>Qty Sold</th>
                            <th>Unit Price</th>
                            <th>Qty to split</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($order_items as $itm) {
                        ?>
                            <tr>
                                <td><?= $itm->item_name ?></td>
                                <td><?= $itm->qty ?></td>
                                <td><?= number_format($itm->rate) ?></td>
                                <td>
                                    <input type="hidden" readonly name="order_item_id[]" value="<?=$itm->order_item_id?>" required />
                                    <input type="number" step="0.01" max="<?= $itm->qty ?>" name="split_qty[]" value="0" required />
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12">
                <button class="btn btn-primary pull-right" type="submit" >Save <i class="fa fa-save"></i></button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
<?php
        echo '</form>';
    }

    public function split_order() {
        $orderid = $_POST['order_id'];
        $order = $this->db->where('order_id', $orderid)->get('orders')->row();
        $order_items = $this->db->select('a.*, b.item_name, b.barcode')
            ->from('order_items as a')
            ->join('items as b', 'a.item_id = b.item_id')
            ->where('a.order_id', $orderid)
            ->get()->result();
        $item = $_POST['order_item_id'];        
        $qty = $_POST['split_qty'];  

        #generate the code
        $day = date('d');
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  substr(str_shuffle($permitted_chars), 0, 10);
        #get last order id
        $data['last_order'] = $this->Majorselects->last_order();
        $last_order = null;
        foreach ($data['last_order'] as $lh_id) $last_order = $lh_id->order_id;
        $code = 'J' . $day . 'T' . $last_order . $random_code;
        $code = substr($code, 0, 10); #get the final code to a string of 10 characters
        #End of code generation

        $form_data = array(
            "bill_no"             => $code,
            "org_id"              => $order->org_id,
            "parent_id"           => $orderid,
            "entity_id"           => $_SESSION['userid'],
            "transaction_type_id" => $order->transaction_type_id,
            "customer_supplier_id" => $order->customer_supplier_id,
            "eating_table_id"     => $order->eating_table_id,
            "tax_charge"          => 0,
            "service_charge"      => 0,
            "reference"           => $order->bill_no,
            "date_time"           => date('Y-m-d'),
            "payment_mode_id"     => $order->payment_mode_id,
            "paid_amount"         => 0,
            "paying_balance"      => 0,
            "change_return"       => 0,
            "discount"            => 0,
            "net_amount"          => 0,
            "paid_status"         => 0,
            "points"              => 0
        );
        if($this->db->insert('orders', $form_data)) {
            $insertID = $this->db->insert_id();
            $order_data = array(); 
            $totalAmount = 0;
            
            for($x=0; $x < count($item); $x++) {
                $order_item = $this->db->where('order_item_id', $item[$x])->get('order_items')->row();
                $order_data[] = array(
                    "order_id" => $insertID,
                    "store_id" => $order->org_id,
                    "transaction_type_id" => $order->transaction_type_id,
                    "item_id" => $item[$x],

                    "qty" => $qty[$x],
                    "tax_id" => $order_item->tax_id, // to be reviewed
                    "buying_price" => $order_item->buying_price,
                    "rate" => $order_item->rate,
                    "amount" => $order_item->rate * $qty[$x],

                    "entity_id" => $_SESSION['userid']
                );
                $totalAmount += ($order_item->rate * $qty[$x]);
                // update the order header
                
                // $this->db->query(" UPDATE order_items SET 
                //     qty = ''
                // order_item_id = '$item[$x]' ");
            } 

        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Try again later.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }


    public function receipt()
    {
        $this->load->library('pdf');
        $html = $this->load->view('reports/test', true);
        $this->pdf->createPDF($html, 'mypdf', false);
        $this->pdf->createPDF($html, 'mypdf');
    }
}
