<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('Mailing');
    }
    public function login()
	{

			$email = $this->input->post('email');
			$password = $this->input->post('password');

			$query = $this->db->query("select * from entitys where email='$email'"); //md5($password)		
			if ($query->num_rows() == 1) {
				$storedpass = $this->db->where('email', $email)->get('entitys')->row('password');
				if ($this->verifyPassword($password, $storedpass)) {
					$logdata = array(
						'fullname'  => $query->row()->fullname,
						'inv_userid'  => $query->row()->entity_id,//here is the user id i dont ge
						'logged_in' => TRUE,
						
					);
                    $_SESSION['userid']=$query->row()->entity_id;
                    $_SESSION['username']=$query->row()->email;
                    $_SESSION['userrole']=$query->row()->system_role;
                    $_SESSION['orgid']=$query->row()->org_id;
                    $_SESSION['superuser'] == $query->row()->super_user;
					$this->session->set_userdata($logdata);
					
					
					//$this->session->set_flashdata('alert', 'Welcome User');
                    
					//return true;\
                   
                    redirect(site_url('sys/index'));
                   
				} else {
					$this->session->set_flashdata('alert', 'Invalid username & password.');
                    redirect(site_url('sys/login'), 'refresh');
					// echo "jinga";
					// exit();
				}
			} else {
				//return false;
				$this->session->set_flashdata('alert', 'Invalid username & password!');
                redirect(site_url('sys/login'), 'refresh');
			}
		}
        function getHashedPassword($pass)
        {
            $newhashed = password_hash($pass, PASSWORD_DEFAULT);
            return $newhashed;
        }
        function verifyPassword($inputPassword, $hashedPassword)
        {
            if (password_verify($inputPassword, $hashedPassword)) {
                        return true;
                       
            } else {
                return false;
            }
        
        }
    

    public function personal_info () {
        #personal_information
        // extract($this->security->xss_clean(html_escape(array_merge($_POST))));
        if($_POST){
            $password =  trim($this->input->post('password'));
            $cpassword =  trim($this->input->post('cpassword'));
             if($password != $cpassword) {
                #password does not match
                $this->session->set_flashdata('alert', '<div class="alert alert-danger">Password does not match.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect(site_url('pages/register'), 'refresh');
            }
              #add seller product
        $file = $_FILES["image"]["name"];      #get the file name
        if ($file != '') {
            #if a file is uploaded
            $filePath = './assets/images/profile/';
            $config['upload_path']   =$filePath;
            $config['allowed_types'] = 'jpg|png|PNG|JPG|GIF';
            //$config['max_size']      = 1024;
            //$config['max_width']     = 1000;
            //$config['max_height']    = 1000;
             $config['overwrite'] = true;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
             $this->upload->initialize($config);
            if (!$this->upload->do_upload('image')) {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger">' . $this->upload->display_errors() . '  <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect(site_url('pages/register'), 'refresh');
            } else {
                $upload_data     =   $this->upload->data();      #returns upload data
                $file            =   $upload_data['file_name'];  #get the file name
                $attachmentPath  =   $upload_data['full_path'];  #get the full path of the uploaded file
            }
        } else {
            #asign image default image
            $file = 'default.png';
        }
                    
                 

            $form_data = array(
                "org_name"       => trim($this->input->post('name')),
                "address"        =>  trim($this->input->post('company_address')),
                "box_number"       =>  trim($this->input->post('box_number')),
              
                "email"             =>  trim($this->input->post('company_email')),
               
                "phone"             =>  trim($this->input->post('company_phone')),
                "country_id"       =>  trim($this->input->post('ccountry_id')),
                "logo"            =>  $file ,
                "active"         =>  1,
         
               
            );
        
            if( $this->db->insert('orgs',$form_data)){
                $org_id=$this->db->insert_id();
                // print_r( $org_id);
                $form_data2 = array(
                    "entity_name"       =>  'User',
                    "firstname"        =>  trim($this->input->post('first_name')),
                    "secondname"       =>  trim($this->input->post('last_name')),
                    "email"             =>  trim($this->input->post('email')),
                    "phone"             =>  trim($this->input->post('pphone')),
                    "country_id"       =>  trim($this->input->post('country_id')),
                    "entity_address"       =>  trim($this->input->post('physical_address')),
                    "gender"            =>  trim($this->input->post('gender')),
                    "status_id"         =>  1,
                    "system_role"       =>1,
                    "password"          => password_hash($password, PASSWORD_DEFAULT),
                    "org_id"=> $org_id
                );
                // print_r($form_data2);
                $d=Date("Y-m-d h:i:sa");
                $expiry= date('Y-m-d h:i:sa', strtotime($d. ' + 7 days'));
                    $plan = array(
                        "org_id" => $org_id,
                "amount" => 0,
                "start" => $d,
                "expiry" =>  $expiry,
                "status" => 1,
                    );
                    // print_r($form_data2);
                  
                    if( $this->db->insert('entitys',$form_data2)){
                        $this->db->insert('subscriptions',$plan);
                    $this->session->set_flashdata('alert', '<div class="alert alert-success">Account Created Successfully. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                    redirect(site_url('sys/signin'), 'refresh');
                }
            }
           
          

        }
        else{
            #echo "Data Not Submitted";
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Data Not Submitted. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/register'), 'refresh');
        }
    }
    
}











