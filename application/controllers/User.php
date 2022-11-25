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
    public function signin_auth(){
        //signin authentication
        $signindata = array(
            'username'      =>$this->input->post('username'),
            'password'      =>$this->input->post('password')
        );

        #Send login data to authenticate and get response
        $userdata = $this->Auth_model->can_login($signindata);

        if($userdata == 200) {
           #email not verified. verify email account
           $this->session->set_flashdata('alert', '<div class="alert alert-warning">Verify your email first. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
           $this->session->set_userdata($userdata);
           $_SESSION['login'] = '<script>
                   $(function() {
                       success_sound();
                   });
               </script>';
               redirect(site_url('sys/index'));
       }
       elseif($userdata == 400) {
           #Wrong password
           $this->session->set_flashdata('alert', '<div class="alert alert-danger">Wrong username or password.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
           $this->session->set_userdata($userdata);
           $_SESSION['login'] = '<script>
                   $(function() {
                       success_sound();
                   });
               </script>';

               redirect(site_url('sys/index'));
       }
       elseif($userdata == 300) {
            #User does not exist
            $this->session->set_flashdata('alert', '<div class="alert alert-warning">User does not exist.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            $this->session->set_userdata($userdata);
            $_SESSION['login'] = '<script>
                    $(function() {
                        success_sound();
                    });
                </script>';
                $this->session->set_userdata($userdata);
                $_SESSION['userrole']=1;
                $_SESSION['username']='admin';
                $_SESSION['userid']= 1;
                redirect(site_url('sys/index'));
       }
       else {
          

                    $this->session->set_userdata($userdata);
                    $_SESSION['userrole']=1;
                    $_SESSION['username']='admin';
                    $_SESSION['userid']= 1;
                    redirect(site_url('sys/index'));
                
               
           }
       }

    

    public function pos_auth(){
        //signin authentication
        $signindata = trim($this->input->post('pin'));
        $wapi = $this->input->post('wapi');

        #Send login data to authenticate and get response
        $userdata = $this->Auth_model->can_login_pin($signindata);

        if($userdata == 200) {
            #email not verified. verify email account
            $this->session->set_flashdata('alert', '<div class="alert alert-warning">Verify your email first. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/pos_signin'));
        }
        elseif($userdata == 400) {
            #Wrong password
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Wrong username or password.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/pos_signin'));
        }
        elseif($userdata == 300) {
             #User does not exist
             $this->session->set_flashdata('alert', '<div class="alert alert-warning">User does not exist.<span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
             redirect(site_url('pages/pos_signin'));
        }
        else {
            #signin successfull
            //but check for licence. Only SA can be able to login
            if($this->check()) {
                 $this->session->set_userdata($userdata);
                 if($wapi == 1) {
                    #go to hotel
                    $_SESSION['wapi'] = '1';
                    redirect(site_url('posale/home'));
                } elseif($wapi == 2) {
                    #go to bar
                    $_SESSION['wapi'] = '2';
                    redirect(site_url('posale/bar'));
                }

            } else {
                 if($userdata['userid'] == 1) {
                     $this->session->set_userdata($userdata);
 
                     $_SESSION['login'] = '<script>
                            $(function() {
                                success_sound();
                            });
                        </script>';
 
                    if($wapi == 1) {
                        #go to hotel
                        $_SESSION['wapi'] = '1';
                        redirect(site_url('posale/home'));
                    } elseif($wapi == 2) {
                        #go to bar
                        $_SESSION['wapi'] = '2';
                        redirect(site_url('posale/bar'));
                    }
                 }
                 else {
                     redirect( site_url('posale/pos_signin') );
                 }
            }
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
            $config['upload_path']   = './assets/images/profiles/';
            $config['allowed_types'] = 'jpg|png|PNG|JPG|GIF';
            $config['max_size']      = 1024;
            $config['max_width']     = 1000;
            $config['max_height']    = 1000;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('image')) {
                $this->session->set_flashdata('alert', '<div class="alert alert-danger">' . $this->upload->display_errors() . '  <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect($this->session->userdata('referred_from'));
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
              
                if( $this->db->insert('entitys',$form_data2)){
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
    // public function upload_logo($logo)
	// {
	// 	$resp = array();
	// 	$field_name = $logo;
	// 	$config['upload_path'] = 'images';
	// 	$config['allowed_types'] = 'gif|jpg|png|jpeg';
	// 	$config['max_size'] = '2048';
	// 	#$config['max_width'] = '3000';
	// 	#$config['max_height'] = '2900';
	// 	$config['encrypt_name'] = false;

	// 	// $this->load->library('upload',$config);
	// 	$this->upload->initialize($config);
	// 	if (!$this->upload->do_upload($field_name)) {
	// 		$this->session->set_flashdata('alert', '<div class="alert alert-danger">Error occurred while processing the request.<button class="close" data-dismiss="alert" >&times;</button></div>');
	// 	} else {
	// 		$file_data = $this->upload->data();
	// 		$filename = $file_data['file_name'];
	// 		$full_path = $file_data['full_path'];
	// 		$ext = $file_data['file_ext'];

	// 		$naked_filename = pathinfo($full_path, PATHINFO_FILENAME);

	// 		$resp = array(
	// 			"filename" 		 => $filename,
	// 			"full_path"	     => $full_path,
	// 			"naked_filename" => $naked_filename,
	// 			"file_extension" => $ext
	// 		);
	// 		return $resp;
	// 	}
	// }   
    public function register () {

        if($_POST){
            #generate activation code
            $permitted_chars    = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $user_code          =  substr(str_shuffle($permitted_chars), 0, 50);

            $active = trim($this->input->post('active'));
            if($active == '') $active = 0;
            $super_user = trim($this->input->post('super_user'));
            if($super_user == '') $super_user = 0;

            $form_data = array(
                "firstname"        =>  trim($this->input->post('firstname')),
                "secondname"       =>  trim($this->input->post('secondname')),
                "lastname"         =>  trim($this->input->post('lastname')),
                "email"            =>  trim($this->input->post('email')),
                "id_passport"      =>  trim($this->input->post('id_passport')),
                "phone"            =>  trim($this->input->post('phone')),
                "dob"              =>  trim($this->input->post('dob')),
                "gender"           =>  trim($this->input->post('gender')),
                "active"           =>  $active,
                "super_user"       =>  $super_user,
                "system_role"      =>  trim($this->input->post('system_role')),
                "org_id"           =>  trim($this->input->post('org')),
                "password"         =>  password_hash('jtl', PASSWORD_DEFAULT)
            );

    

            if($this->Auth_model->user_exist($form_data['email'], $form_data['phone'], $form_data['id_passport'])){
                $this->session->set_flashdata('alert', '<div class="alert alert-warning">User already exist. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                redirect($this->session->userdata('referred_from'));
            }
            else {
                #insert data into db
                #data is already in session
                if($this->Auth_model->insert_user($form_data)) {
                    $this->session->set_flashdata('alert', '<div class="alert alert-success">Account successfully created. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                    redirect($this->session->userdata('referred_from'));
                }
                else {
                    #data entry on registration failed
                    $this->session->set_flashdata('alert', '<div class="alert alert-danger">Registration failed. Please try again or contact your administrator. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
                    redirect($this->session->userdata('referred_from'));
                }

            }

        }
        else{
            #echo "Data Not Submitted";
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Data Not Submitted. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }

    }

    public function resend_link() {

        if($this->Email->send_mail($this->session->userdata('useremail'), $this->session->userdata('firstname'), $this->session->userdata('verificationlik'))) {
            #email sent successfully
            #redirect to login
            $data = "Registration successful, verify your email";
            redirect(site_url('pages/index?msg='.$data));
            #should unset this session data
        }
        else {
            #contact us for support
            $this->session->unset_userdata('useremail'); $this->session->unset_userdata('firstname'); $this->session->unset_userdata('verificationlik');
            $data = "Sorry!!! Please contact our support team to help you in activate your CoC account";
            redirect(site_url('pages/index?msg='.$data));
        }
    }

    public function change_password () {
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $user_code          =  substr(str_shuffle($permitted_chars), 31, 50);

        $username = $_POST['username'];

        $find = $this->db->where("email = '$username' OR phone = '$username' ")->get('entitys')->row();
        if(!$find) {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Phone/Email does not exist. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/reset_password'), 'refresh');
        }

        $password_encrypt   =   password_hash($user_code, PASSWORD_DEFAULT);

        if( $this->db->update('entitys', array('password' => $password_encrypt), array('entity_id' => $find->entity_id) )) {

            $smsmessage = 'Your new password is '.$user_code;
            $sms_data = array(
                "org_id" => $find->org_id,
                "entity_id" => $find->entity_id,
                "template_id" => 0,
                "table_id" => $find->entity_id,
                "table_name" => 'entitys',
                "code" => null,
                "phone" => $find->phone,
                "message" => $smsmessage,
                "sent" => 0,
                "narrative" => 'Password reset',
            );
            $this->db->insert('sms',$sms_data);

            $message = 'Your new password is '.$user_code;
            $subject = 'Password Reset';

            $this->verification_mail($find->email, $message, $subject, $find->entity_id, 'entitys');

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Success! Password sent to your email. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/signin'), 'refresh');
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Password reset failed! Try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect(site_url('pages/reset_password'), 'refresh');
        }
    }

    public function verification_mail($email, $message, $subject, $tableid, $tablename) {
        if($this->Mailing->send_email($email, $subject, $message)){

            #insert data into database
            $email_data = array(
                "org_id"            => 1,
                "sys_email_id"      => 1,
                "table_id"          => $tableid,
                "table_name"        => $tablename,
                "emailed"           => true,
                "email_recipient"   => $email,
                "email_cc"          => null,
                "email_subject"     => $subject,
                "email_body"        => $message
            );
            $this->db->insert('sys_emailed', $email_data);
            return true;
        }
        else {
            #insert data into database
            $email_data = array(
                "org_id"            => 1,
                "sys_email_id"      => 1,
                "table_id"          => $tableid,
                "table_name"        => $tablename,
                "emailed"           => false,
                "email_recipient"   => $email,
                "email_cc"          => null,
                "email_subject"     => $subject,
                "email_body"        => $message
            );
            $this->db->insert('sys_emailed', $email_data);
            #echo "Email NOT Sent";
            return false;
        }
    }
    

}











