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
    }
    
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

        #generate the code
        $day = date('d');
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  substr(str_shuffle($permitted_chars), 0, 10);
        #get last order id
        $last_item = null;
        $last_item = $this->db->select("item_id")->from("items")->order_by("item_id","DESC")->limit(1)->get()->row("item_id");
    
        $code = 'J' . $day. 'I' . $last_item . $random_code;

        $code = substr($code, 0, 10); #get the final code to a string of 10 characters
        #End of code generation

        $specify = 'item_import';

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
                redirect(site_url('sys/items'));
                // sys/failed_imports
            }
            else {
                $upload_data = $this->upload->data();              #returns upload data
                $file_name =   $upload_data['file_name'];          #get the file name
                $full_path =   $upload_data['full_path'];   #get the full path of the uploaded file

                #get the data from uploaded file
                $object = PHPExcel_IOFactory::load($full_path);
                $cy = 0;
                
                foreach($object->getWorksheetIterator() as $worksheet) {
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();
                    $cy = $highestRow - 1;
             
                    for($row = 2; $row <= $highestRow; $row++) {
                        #get tax type
                        $tax_type_id = 2; #default
                        $taxType = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                        if($taxType == 'VAT' || $taxType == 'V.A.T') $tax_type_id = 1;
                        else if($taxType == 'Excempted' || $taxType == 'Excempt' || $taxType == 'Exempted' || $taxType == 'Exempt') $tax_type_id = 2;
                
                        $data[] = array(
                            'specify' => $specify,
                            'reference' => $code,
                            'item_name' => trim($worksheet->getCellByColumnAndRow(0, $row)->getValue()),
                            'category' => trim($worksheet->getCellByColumnAndRow(1, $row)->getValue()),
                            'brand_id' => trim($worksheet->getCellByColumnAndRow(2, $row)->getValue()),
                            'unit' => trim($worksheet->getCellByColumnAndRow(3, $row)->getValue()),
                            'color' => trim($worksheet->getCellByColumnAndRow(4, $row)->getValue()),
                            'tax_type_id' => $tax_type_id,
                            'buying_price' => trim($worksheet->getCellByColumnAndRow(6, $row)->getValue()),
                            'marked_price' => trim($worksheet->getCellByColumnAndRow(7, $row)->getValue()),
                            'selling_price' => trim($worksheet->getCellByColumnAndRow(7, $row)->getValue()),
                            'barcode' => trim($worksheet->getCellByColumnAndRow(8, $row)->getValue()),
                            'opening_stock' => trim($worksheet->getCellByColumnAndRow(9, $row)->getValue()),
                            'reorder_level' => trim($worksheet->getCellByColumnAndRow(10, $row)->getValue()),
                            'narrative' => trim($worksheet->getCellByColumnAndRow(11, $row)->getValue())
                        );             
             
                    }
                }

                //var_dump($data); exit();
                
                if($this->db->insert_batch('items_two',$data)) {
                    
                    // get the items from items_two table and insert in the items table
                    $items = $this->db->select("a.*")
                                    ->from('items as a')
                                    //->join('items_two as b', "a.imei_one = b.imei_one")
                                    ->where("a.reference", $code)                                    
                                    ->get()->result();
                    $itemscount = count($items);
                    if($itemscount > 0) {
                        //items available
                        if($cy > $itemscount) {
                            //delete imported items from items_two table.
                            $this->db->query( "DELETE FROM items_two WHERE reference = '$code'" );
                            //show the user that some files have been rejected
                            $this->session->set_flashdata('alert', '<div class="alert alert-success">Items successfully and partially uploaded. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                            $_SESSION['reference_code'] = $code;
                            echo "failed_partially";
                            
                            $this->session->set_flashdata('alert', '<div class="alert alert-success"> Items partially imported. Clean the items below and click import. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                            redirect(site_url('sys/failed_imports'));
                        } else {
                            //import success
                            //delete imported items from items_two table.
                            $this->db->query( "DELETE FROM items_two WHERE reference = '$code'" );
                            echo "success";

                            $this->session->set_flashdata('alert', '<div class="alert alert-success"> Items imported successfully. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                            redirect(site_url('sys/failed_imports'));
                        }
                        
                    } else {
                        //delete imported items from items_two table.
                        $this->db->query( "DELETE FROM items_two WHERE reference = '$code'" );
                        //display error as items weren't registered in the items table
                        $this->session->set_flashdata('alert', '<div class="alert alert-success">Items successfully and partially uploaded. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                        $_SESSION['reference_code'] = $code;
                        echo "failed_partially";

                        $this->session->set_flashdata('alert', '<div class="alert alert-success"> Items partially imported. Clean the items below and click import. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                        redirect(site_url('sys/failed_imports'));
                    }


                } else {
                    // echo "failed";
                    $this->session->set_flashdata('alert', '<div class="alert alert-danger"> Failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                    redirect(site_url('sys/items'));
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
        
        echo "Product/Service Name*, Product Unit*, Selling Price*, Buying Price, Serial Number, Description".PHP_EOL;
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
            redirect(site_url('settings/item_profile/' . $code));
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
            redirect(site_url('settings/item_profile/' . $code));
        }
        else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Failed! Try again later.</div>');
            redirect(site_url('settings/item_profile/' . $code));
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
}