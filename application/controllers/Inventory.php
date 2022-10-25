<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends MY_Controller {

    public $role;
    public $username;
    var $data;

    function __construct()
    {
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
            $this->load->model('Inventory_Model','inventory');
            $this->load->model('Users_Model');
            $this->load->model('Accounting_Model', 'accounting');
            $this->load->model('Business_Model', 'business');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }

    }
    
    public function items_pdf () {
        $this->data['page'] = 'Items';

        $this->data['all_items'] = $this->inventory->all_items();

        $this->load->library('pdf');
        $html = $this->load->view('reports/items_pdf', $this->data, true);
        $this->pdf->createPDF($html, 'items_pdf_' . date('d-m-Y'), false);
    }



    // bulk serials start
    public function serials () {
        $this->permission_check('item_add');
        $this->session->set_userdata('referred_from', current_url());

        $this->data['page'] = 'Item Serials';

        $this->data['serials'] = $this->inventory->serials();

        $this->data['departments'] = $this->db->get('departments')->result();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('inventory/serials', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function print_serials () {
        $this->permission_check('item_view');

        $this->data['page'] = 'Print Serials';

        $this->data['serials'] = $this->inventory->serials();

        $this->load->view('inventory/serials_print', $this->data);
    }
    
    public function print_item_serials ($id) {
        $this->permission_check('item_view');

        $this->data['page'] = 'Print Serials';

        $this->data['serials'] = $this->inventory->this_item_serials($id);

        $this->load->view('inventory/serials_print', $this->data);
    }

    public function hybrid_print () {
        $this->permission_check('item_view');

        $this->data['page'] = 'Print Serials';
        
        $itemid = $_POST['itemid'];
        $this->data['qty'] = $_POST['qty'];
        $this->data['item'] = $this->db->where('item_id', $itemid)->get('item_single')->row();

        $this->load->view('inventory/serials_print', $this->data);
    }

    public function delete_item_single ($id) {
        $form_data = $this->db->where('item_single_id', $id)->get('item_single')->row();

        if( $this->db->delete( 'item_single', array("item_single_id" => $id)) ) {
            // delete qrcode file
            unlink('./assets/barcodes/'.$form_data->reference);

            // Log Some Trail Data
            $trail = array(
                'event_name' => "delete_bulk_serial",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "'.gethostname().'" , "os" : "'.php_uname().'" }',
                'source' => 'item_single',
                'source_id' => $id,
                'narrative' => json_encode($form_data),
                'task' => json_encode($form_data),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Deleted successfully. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('inventory/serials');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('inventory/serials');
        }
    }

    public function generate_bulk_serials () {
        $mainData = array();
        $arrLength = COUNT($_POST['item_id']);

        if($arrLength > 0) {
            
            for($lp = 0; $lp < $arrLength; $lp++) {

                $qty = $_POST['qty'][$lp];

                if($qty > 1) {
                    //
                    for($y = 0; $y < $qty; $y++) {
                        // loop through the items with more quantities

                        $itemid = $_POST['item_id'][$lp];
                        $item = $this->db->where('item_id', $itemid)->get('items')->row();

                        $reference = $item->barcode;

                        $this_data = array(
                            "org_id" => $_SESSION['orgid'],
                            "item_id" => $_POST['item_id'][$lp],
                            // "department_id" => $_POST['department_id'][$lp],
                            "item_serial" => $reference,
                            "reference" => $reference . '.png',
                            "narrative" => $_POST['narrative'][$lp],
                        );
                        $this->set_barcode($reference); // generate the barcode 

                        $mainData[] = $this_data;

                    }
                } else {

                    $itemid = $_POST['item_id'][$lp];
                    $item = $this->db->where('item_id', $itemid)->get('items')->row();

                    $reference = $item->barcode;

                    $this_data = array(
                        "org_id" => $_SESSION['orgid'],
                        "item_id" => $_POST['item_id'][$lp],
                        // "department_id" => $_POST['department_id'][$lp],
                        "item_serial" => $reference,
                        "reference" => $reference . '.png',
                        "narrative" => $_POST['narrative'][$lp],
                    );
                    $this->set_barcode($reference); // generate the barcode 

                    $mainData[] = $this_data;

                }

            }
        }

        if($this->db->insert_batch('item_single', $mainData)) {

            // Log Some Trail Data
            $trail = array(
                'event_name' => "bulk_serial_creation",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "'.gethostname().'" , "os" : "'.php_uname().'" }',
                'source' => 'item_single',
                'source_id' => null,
                'narrative' => json_encode($mainData),
                'task' => json_encode($mainData),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Success! Serials created. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('inventory/serials');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('inventory/items');
        }
    }

    public function generate_single_serials($id) {
        $itemid = $id;
        $item = $this->db->where('item_id', $itemid)->get('items')->row();

        $reference = $item->barcode;

        $form_data = array(
            "org_id" => $_SESSION['orgid'],
            "item_id" => $itemid,
            // "department_id" => $_POST['department_id'][$lp],
            "item_serial" => $reference,
            "reference" => $reference . '.png',
            "narrative" => null
        );
        $this->set_barcode($reference); // generate the barcode
        if($this->db->insert('item_single', $form_data)) {
            $insertID = $this->db->insert_id();
            // Log Some Trail Data
            $trail = array(
                'event_name' => "bulk_serial_creation",
                'operator' => $_SESSION['userid'],
                'username' => $_SESSION['username'],
                'computer' => '{"hostname" : "'.gethostname().'" , "os" : "'.php_uname().'" }',
                'source' => 'item_single',
                'source_id' => $insertID,
                'narrative' => json_encode($form_data),
                'task' => json_encode($form_data),
                "start_time" => date('Y-m-d H:m:s')
            );
            $this->db->insert('sys_logs', $trail);

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Success! Serial created. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('sys/item_profile/' . $itemid);
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect('sys/item_profile/' . $itemid);
        }
    } 
    // bulk serials end
    
	
	public function set_barcode($code) {		
		//generate barcode
		//load library
		$this->load->library('zend');
		//load in folder Zend
		$this->zend->load('Zend/Barcode');

        $barcodeOptions = array('text' => $code);
        $rendererOptions = array('imageType'          =>'png', 
                                 'horizontalPosition' => 'center', 
                                 'verticalPosition'   => 'middle');

        // $imageResource = Zend_Barcode::factory('code128', 'image', $barcodeOptions, $rendererOptions)->render();
        $imageResource = Zend_Barcode::factory('code128', 'image', $barcodeOptions, $rendererOptions)->draw();
        $path = './assets/barcodes/'.$code.'.png';
        imagepng($imageResource, $path); // save to folder

        return $imageResource;
	}





}



