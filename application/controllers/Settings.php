<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

    public $role;
    public $username;
    var $data;

    function __construct()
    {
        parent::__construct();

        $this->role = $_SESSION['userrole'];
        $this->username = $this->session->userdata('username');
        if(!isset($_SESSION['username']) ){
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        }
        else{
            #echo "Success";
            $this->load->model('Majorselects');
            $this->load->model('Mailing');
            $this->load->model('Business_Model');
            
            $this->data['active_user'] = $this->Majorselects->get_user();
        }

        $this->load->library('csvimport'); //old method to import
        $this->load->library('excel'); //new method to import
    }
    
    // INVOICE TEMPLATES START
    public function invoice_templates () {
        #user profile
        $this->data['page'] = 'Invoice Templates';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['categories'] = $this->db->where('org_id', $_SESSION['orgid'])->get('categories')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/invoice_templates', $this->data);
        $this->load->view('inc/footer');
    }

    public function set_template() {
        $resp = array('resp' => 0, 'message' => 'Action prohibited!');
        if(isset($_POST['code'])) {
            if($this->db->update('orgs', array('default_invoice_template' => $_POST['code']), array('org_id' => $_SESSION['orgid']))) {
                $resp = array('resp' => 1, 'message' => 'Default template set.');
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Default template successfully set.</div>');
            } else {
                $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
            }
        }

        echo json_encode($resp);
    }

    public function set_template_color() {
        $resp = array('resp' => 0, 'message' => 'Action prohibited!');
        if(isset($_POST['code'])) {
            if($this->db->update('orgs', array('invoice_template_color' => $_POST['code'], 'text_color' => $_POST['code2']), array('org_id' => $_SESSION['orgid']))) {
                $resp = array('resp' => 1, 'message' => 'Default template COLORS set.');
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Default template COLORS successfully set.</div>');
            } else {
                $resp = array('resp' => 0, 'message' => 'Failed! Try again later.');
            }
        }
        echo json_encode($resp);
    }
    // INVOICE TEMPLATES END

    // CATEGORIES START
    public function product_categories () {
        #user profile
        $this->data['page'] = 'Product Categories';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['categories'] = $this->db->where('org_id', $_SESSION['orgid'])->get('categories')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/categories', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_category() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'cat_name' => $_POST['category_name'],
            );
            if($this->db->insert('categories', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Category added successfully.</div>');
                redirect(site_url('settings/item_categories'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_categories'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_categories'));
        }
    }

    public function update_category($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'cat_name' => $_POST['category_name'],
            );
            if($this->db->update('categories', $form_data, array('cat_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Category updated successfully.</div>');
                redirect(site_url('settings/item_categories'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_categories'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_categories'));
        }
    }

    public function delete_category () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('categories', array('cat_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Category deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }
    // CATEGORIES END

    // UNITS START
    public function product_units () {
        #user profile
        $this->data['page'] = 'Product Units';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['units'] = $this->db->where('org_id', $_SESSION['orgid'])->get('units')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/units', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_unit() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'unit_name' => $_POST['unit_name'],
            );
            if($this->db->insert('units', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Unit added successfully.</div>');
                redirect(site_url('settings/item_units'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_units'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_units'));
        }
    }
    public function update_unit($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'unit_name' => $_POST['unit_name'],
            );
            if($this->db->update('units', $form_data, array('unit_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Unit updated successfully.</div>');
                redirect(site_url('settings/item_units'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/item_units'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/item_units'));
        }
    }
    public function delete_unit () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('units', array('unit_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Unit deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }
    // UNITS END

    // TAX TYPES ADD
    public function tax_types () {
        #user profile
        $this->data['page'] = 'Tax Types';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['ttypes'] = $this->db->where('org_id', $_SESSION['orgid'])->get('tax_types')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/tax_types', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_tax_type() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'tax_type_name' => $_POST['ttype_name'],
                'tax_rate' => $_POST['rate']
            );
            if($this->db->insert('tax_types', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Tax type added successfully.</div>');
                redirect(site_url('settings/tax_types'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/tax_types'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/tax_types'));
        }
    }
    public function update_tax_type($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'tax_type_name' => $_POST['ttype_name'],
                'tax_rate' => $_POST['rate']
            );
            if($this->db->update('tax_types', $form_data, array('tax_type_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Tax type updated successfully.</div>');
                redirect(site_url('settings/tax_types'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/tax_types'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/tax_types'));
        }
    }
    public function delete_tax_type () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('tax_types', array('tax_type_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Tax type deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }
    // TAX TYPES END

    // PRODUCTS START
    public function products () {
        #user profile
        $this->data['page'] = 'Products';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['units'] = $this->db->where('org_id', $_SESSION['orgid'])->get('units')->result();
        $this->data['tax_types'] = $this->db->where('org_id', $_SESSION['orgid'])->get('tax_types')->result();
        $this->data['categories'] = $this->db->where('org_id', $_SESSION['orgid'])->get('categories')->result();
        $this->data['items'] = $this->db->select('a.*, b.unit_name, c.cat_name')
                                        ->from('items as a')
                                        ->join('units as b', 'a.unit_id = b.unit_id','left')
                                        ->join('categories as c', 'a.category_id = c.cat_id','left')
                                        ->where('a.org_id', $_SESSION['orgid'])
                                        ->where('a.active', 1)
                                        ->get()->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/products', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function products_bin () {
        #user profile
        $this->data['page'] = 'Products Bin';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['units'] = $this->db->where('org_id', $_SESSION['orgid'])->get('units')->result();
        $this->data['tax_types'] = $this->db->get('tax_types')->result();
        $this->data['categories'] = $this->db->where('org_id', $_SESSION['orgid'])->get('categories')->result();
        $this->data['items'] = $this->db->select('a.*, b.unit_name, c.cat_name')
                                        ->from('items as a')
                                        ->join('units as b', 'a.unit_id = b.unit_id','left')
                                        ->join('categories as c', 'a.category_id = c.cat_id','left')
                                        ->where('a.org_id', $_SESSION['orgid'])
                                        ->where('a.active', 0)
                                        ->get()->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/products_bin', $this->data);
        $this->load->view('inc/footer');
    }
    
    public function product_profile ($code) {
        #user profile
        $this->data['page'] = 'Product profile';
        $this->session->set_userdata('referred_from', current_url());

        $id = $this->decryptStringArray($code, 2);
        $this->data['dt'] = $this->db->select('a.*, b.unit_name, c.cat_name, d.tax_type_name, d.tax_rate')
                                        ->from('items as a')
                                        ->join('units as b', 'a.unit_id = b.unit_id','left')
                                        ->join('categories as c', 'a.category_id = c.cat_id','left')
                                        ->join('tax_types as d', 'a.tax_type_id = d.tax_type_id','left')
                                        ->where('a.item_id', $id)
                                        ->get()->row();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/product_profile', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_item() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'item_name' => $_POST['item_name'],
                // 'tax_type_id' => $_POST['tax_type'],
                'unit_id' => $_POST['unit'],
                'category_id' => $_POST['category'],
                'buying_price' => $_POST['buying_price'],
                'selling_price' => $_POST['selling_price'],
                'barcode' => date("YmdHis"),
                'hscode' => $_POST['hscode'],
                'available_qty' => $_POST['available_qty'],
                'reorder_level' => $_POST['reorder_level'],
                'qty_predefined' => $_POST['qty_predefined'],
                'serial_number' => $_POST['serial_number'],
                'narrative' => $_POST['narrative'],
                'active' => 1,
            );
            if($this->db->insert('items', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Item added successfully.</div>');
                redirect(site_url('settings/products'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/products'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/products'));
        }
    }

    function import_items () {

        $file = $_FILES["items_upload"]["tmp_name"];
        if(isset($file) || $file != null || $file != '') {
            #do the upload
            $config['upload_path']   = './assets/imports/';
            $config['allowed_types'] = 'csv|CSV|xls|XLS|xlsx|XLSX';

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ( ! $this->upload->do_upload('items_upload'))  {
                echo $this->upload->display_errors();
                $this->session->set_flashdata('alert', '<div class="alert alert-danger">'.$this->upload->display_errors().' <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect(site_url('settings/products'));
            }
            else {
                $upload_data = $this->upload->data();              #returns upload data
                $file_name =   $upload_data['file_name'];          #get the file name
                $full_path =   $upload_data['full_path'];   #get the full path of the uploaded file

                #get the data from uploaded file
                $object = PHPExcel_IOFactory::load($full_path);
                $cy = 0;
                $upload_data = array();
                
                foreach($object->getWorksheetIterator() as $worksheet) {
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();
                    $cy = $highestRow - 1;
             
                    for($row = 2; $row <= $highestRow; $row++) {
                        $unit_name = trim($worksheet->getCellByColumnAndRow(1, $row)->getValue());
                        $unit = $this->db->where("unit_name = '$unit_name' AND org_id = '$_SESSION[orgid]'")->get('units')->row('unit_id');
                        $unit_id = null;
                        if($unit) {
                            $unit_id = $unit;
                        } else {
                            $unit_data = array(
                                "org_id" => $_SESSION['orgid'],
                                "unit_name" => $unit_name,
                            );
                            $this->db->insert('units', $unit_data);
                            $unit_id = $this->db->insert_id();
                        }
                        $upload_data[] = array(
                            'org_id' => $_SESSION['orgid'],
                            'barcode' => date('Ymdhis') . '_' . $row,
                            'item_name' => trim($worksheet->getCellByColumnAndRow(0, $row)->getValue()),
                            'unit_id' => $unit_id,
                            'selling_price' => trim($worksheet->getCellByColumnAndRow(2, $row)->getValue()),
                            'buying_price' => trim($worksheet->getCellByColumnAndRow(3, $row)->getValue()),
                            'serial_number' => trim($worksheet->getCellByColumnAndRow(4, $row)->getValue()),
                            'available_qty' => trim($worksheet->getCellByColumnAndRow(5, $row)->getValue()),
                            'reorder_level' => trim($worksheet->getCellByColumnAndRow(6, $row)->getValue()),
                            'narrative' => trim($worksheet->getCellByColumnAndRow(7, $row)->getValue())
                        );             
             
                    }
                }

                if(count($upload_data) > 0) {
                    if($this->db->insert_batch('items',$upload_data)) {
                        
                        $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! Products imported successfully.</div>');
                        redirect(site_url('settings/products'));
                    } else {
                        $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed. Try again later.</div>');
                        redirect(site_url('settings/products'));
                    }
                } else {
                    $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> File not readable.</div>');
                    redirect(site_url('settings/products'));
                }
            }
            
        } else {
            #there is no upload file set
            echo 'file_error';
        }
    }

    public function import_template () {
        header('Content-type: text/csv');
        header('Content-disposition: attachment;filename=Product_Import_Template_Invoice_Sasa.csv');
        
        echo "Product/Service Name*, Product Unit*, Selling Price*, Buying Price, Serial Number, QTY Available, Reorder Level, Description".PHP_EOL;
    }
    public function update_item($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $find = $this->db->where("org_id = '$_SESSION[orgid]' AND barcode = '$_POST[barcode]' AND item_id <> $id ")->get('items')->num_rows();
            if($find > 0) {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Rejected! Item with similar barcode exist.</div>');
                redirect(site_url('settings/products'));
            }

            $form_data = array(
                // 'tax_type_id' => $_POST['tax_type'],
                'item_name' => $_POST['item_name'],
                'unit_id' => $_POST['unit'],
                'category_id' => $_POST['category'],
                'buying_price' => $_POST['buying_price'],
                'selling_price' => $_POST['selling_price'],
                'hscode' => $_POST['hscode'],
                'serial_number' => $_POST['serial_number'],
                'available_qty' => $_POST['available_qty'],
                'reorder_level' => $_POST['reorder_level'],
                'qty_predefined' => $_POST['qty_predefined'],
                'narrative' => $_POST['narrative'],
            );
            if($this->db->update('items', $form_data, array('item_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Item updated successfully.</div>');
                redirect(site_url('settings/products'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/products'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/products'));
        }
    }

    public function update_item_image ($code) {
        $id = $this->decryptStringArray($code, 2);
        $dt = $this->db->where('item_id', $id)->get('items')->row();

        $file = $_FILES["picture"]["name"];      #get the file name
        $config['upload_path']   = './assets/images/product';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size']      = 400;
        // $config['max_width']     = 400;
        // $config['max_height']    = 400;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ( ! $this->upload->do_upload('picture'))  {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show">'.$this->upload->display_errors().'</div>');
            redirect(site_url('settings/product_profile/' . $code));
        }
        
        $picture = array('upload_data' => $this->upload->data());
        $upload_data     =   $this->upload->data();      #returns upload data
        $file            =   $upload_data['file_name'];  #get the file name
        $attachmentPath  =   $upload_data['full_path'];  #get the full path of the uploaded file

        $form_data = array( "image" => $file );
        if($this->db->update('items', $form_data, array('item_id' => $id))){
            if($dt->image != '' && $dt->image != null && $dt->image != 'default.png') {
                unlink('./assets/images/product/' .$dt->image);
            }

            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Image successfully updated.</div>');
            redirect(site_url('settings/product_profile/' . $code));
        }
        else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
            redirect(site_url('settings/product_profile/' . $code));
        }
    }

    public function delete_item () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->update('items', array('active' => 0), array('item_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Product trashed');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }

    public function restore_item () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->update('items', array('active' => 1), array('item_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Product restored');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }
    public function delete_item_permanently () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('items', array('item_id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $resp = array('resp' => 1, 'message' => 'Product permanently deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }
        echo json_encode($resp);
    }
    // ITEMS END

    // PAYMENT MODE START
    public function payment_modes () {
        #user profile
        $this->data['page'] = 'Payment Modes';
        $this->session->set_userdata('referred_from', current_url());

        $this->data['payment_modes'] = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/payment_modes', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_payment_mode() {
        if(isset($_POST)) {
            $form_data = array(
                'org_id' => $_SESSION['orgid'],
                'payment_mode_name' => $_POST['payment_mode_name'],
            );
            if($this->db->insert('payment_modes', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Payment mode added successfully.</div>');
                redirect(site_url('settings/payment_modes'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/payment_modes'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/payment_modes'));
        }
    }

    public function update_payment_mode($id) {
        $id = $this->decryptStringArray($id, 2);
        if(isset($_POST)) {
            $form_data = array(
                'payment_mode_name' => $_POST['payment_mode_name'],
            );
            if($this->db->update('payment_modes', $form_data, array('payment_mode_id' => $id))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Payment mode updated successfully.</div>');
                redirect(site_url('settings/payment_modes'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/payment_modes'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/payment_modes'));
        }
    }

    public function delete_payment_mode () {
        $code = $_POST['code'];
        $id = $this->decryptStringArray($code, 2);
        $resp = array('resp' => 0, 'message' => 'Action prohibited');

        // find if available in order payments
        $find = $this->db->where('payment_mode_id', $id)->get('order_payments')->num_rows();
        if($find > 0) {
            $resp = array('resp' => 0, 'message' => 'Failed! Some payments have been made using this payment mode. Delete/change the payments first before you delete this payment mode.');
        } else {
            if($this->db->delete('payment_modes', array('payment_mode_id' => $id, 'org_id' => $_SESSION['orgid']))) {
                $resp = array('resp' => 1, 'message' => 'Payment mode deleted');
            } else {
                $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
            }
        }
        echo json_encode($resp);
    }
    // PAYMENT MODE END

    // DEFAULT SETTINGS CREATE START
    public function set_defaults () {
        $units = $this->db->where('org_id', $_SESSION['orgid'])->get('units')->num_rows();
        $tax_types = $this->db->where('org_id', $_SESSION['orgid'])->get('tax_types')->num_rows();
        $payment_modes = $this->db->where('org_id', $_SESSION['orgid'])->get('payment_modes')->num_rows();
       if($units < 1) {
            $units_data = array(
                array(
                    'org_id' => $_SESSION['orgid'],
                    'unit_name' => 'Pieces',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'unit_name' => 'Boxes',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'unit_name' => 'Kg',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'unit_name' => 'L',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'unit_name' => 'gms',
                ),
            );
            $this->db->insert_batch('units', $units_data);
       }
       if($tax_types < 1) {
            $tax_data = array(
                array(
                    'org_id' => $_SESSION['orgid'],
                    'tax_type_name' => 'Exempt',
                    'tax_rate' => 0,
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'tax_type_name' => 'VAT',
                    'tax_rate' => 16,
                )
            );
            $this->db->insert_batch('tax_types', $tax_data);
        }
        if($payment_modes < 1) {
            $payment_data = array(
                array(
                    'org_id' => $_SESSION['orgid'],
                    'payment_mode_name' => 'Cash',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'payment_mode_name' => 'Bank',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'payment_mode_name' => 'M-Pesa',
                ),
                array(
                    'org_id' => $_SESSION['orgid'],
                    'payment_mode_name' => 'PayPal',
                )
            );
            $this->db->insert_batch('payment_modes', $payment_data);
        }

        $this->db->where('org_id', $_SESSION['orgid'])->update('orgs', array('defaults_ready' => 1));
        $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! Default configurations set. You are now good to go.</div>');
        redirect(site_url('sys/index'));
    }
    // DEFAULT SETTINGS CREATE END

    // EMAIL REMINDERS START
    public function email_reminders() {
        # email reminders
        $this->data['page'] = 'Email Reminders';
        $this->data['table'] = true;
        $this->session->set_userdata('referred_from', current_url());

        $this->data['reminders'] = $this->db->where('org_id', $_SESSION['orgid'])->get('email_reminder_templates')->result();
       
        $this->load->view('inc/header', $this->data);
        $this->load->view('settings/email_reminders', $this->data);
        $this->load->view('inc/footer');
    }

    public function enable_email_reminders () {
        if($this->db->update('orgs', array("invoice_reminders" => 1), array('org_id' => $_SESSION['orgid']))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! Email reminders updated.</div>');
            redirect(site_url('settings/email_reminders'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
            redirect(site_url('settings/email_reminders'));
        }
    }
    public function disable_email_reminders () {
        if($this->db->update('orgs', array("invoice_reminders" => 0), array('org_id' => $_SESSION['orgid']))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Success! Email reminders disabled.</div>');
            redirect(site_url('settings/email_reminders'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
            redirect(site_url('settings/email_reminders'));
        }
    }

    public function add_template () {
        if(isset($_POST)) {
            $permitted_chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZJSHUDYFSIHUFISDHFUIDHFUIHIHHHCSOIDNCOINIDCO';
            $reference       =  substr(str_shuffle($permitted_chars), 0, 15);

            $form_data = array(
                'reference' => $reference,
                'org_id' => $_SESSION['orgid'],
                'number_of_days' => $_POST['number_of_days'],
                'before_after' => $_POST['timing'],
                'subject' => $_POST['subject'],
                'email_body' => $_POST['body'],
                'active' => $_POST['active'],
            );
            if($this->db->insert('email_reminder_templates', $form_data)){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Reminder added successfully.</div>');
                redirect(site_url('settings/email_reminders'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/email_reminders'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/email_reminders'));
        }
    }

    public function activate_template($code) {
        $id = $this->decryptStringArray($code);
        $active = $this->db->where('id', $id)->get('email_reminder_templates')->row('active');
        if($active == 1) {
            // deactivate
            if($this->db->update('email_reminder_templates', array('active' => 0), array('id' => $id))) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Reminder Template DISABLED.</div>');
                redirect(site_url('settings/email_reminders'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/email_reminders'));
            }
        } else {
            // activate
            if($this->db->update('email_reminder_templates', array('active' => 1), array('id' => $id))) {
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Reminder Template ENABLED Successfully.</div>');
                redirect(site_url('settings/email_reminders'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/email_reminders'));
            }
        }
    }

    public function delete_email_template ($code) {
        $id = $this->decryptStringArray($code);
        if($this->db->delete('email_reminder_templates', array('id' => $id, 'org_id' => $_SESSION['orgid']))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Reminder Template DELETED.</div>');
            redirect(site_url('settings/email_reminders'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
            redirect(site_url('settings/email_reminders'));
        }
    }

    public function get_reminder_template () {
        $resp = array('resp'=>0, 'message'=>'Action prohibited!');
        if(isset($_POST['code'])) {
            $id = $this->decryptStringArray($_POST['code']);
            $dt = $this->db->where('id', $id)->get('email_reminder_templates')->row();
            if($dt) {
                $resp = array(
                    'resp' => 1,
                    'message' => "Something found",
                    'code' => $this->encryptStringArray($dt->id),
                    'reference' => $dt->reference,
                    'active' => $dt->active,
                    'number_of_days' => $dt->number_of_days,
                    'timing' => $dt->before_after,                    
                    'subject' => $dt->subject,
                    'body' => $dt->email_body,
                );
            } else {
                $resp = array('resp' => 0, 'message'=>'Data not found!');
            }
        }

        echo json_encode($resp);
    }

    public function update_template () {
        if(isset($_POST)) {
            $id = $this->decryptStringArray($_POST['code']);
            // $dt = $this->db->where('id', $id)->get('email_reminder_templates')->row();
            $form_data = array(
                'number_of_days' => $_POST['number_of_days'],
                'before_after' => $_POST['timing'],
                'subject' => $_POST['subject'],
                'email_body' => $_POST['body'],
                'active' => $_POST['active'],
            );
            if($this->db->update('email_reminder_templates', $form_data, array('id' => $id, 'org_id' => $_SESSION['orgid']))){
                $this->session->set_flashdata('alert', '<div class="alert alert-success alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Reminder UPDATED Successfully.</div>');
                redirect(site_url('settings/email_reminders'));
            } else {
                $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
                redirect(site_url('settings/email_reminders'));
            }
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Action prohibited.</div>');
            redirect(site_url('settings/email_reminders'));
        }
    }


}