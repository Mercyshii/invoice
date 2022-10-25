<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Documents extends MY_Controller
{

    var $my_data;

    function __construct()
    {
        parent::__construct();

        if (!isset($_SESSION['userrole']) || !isset($_SESSION['username'])) {
            //session is not set. cancel back to login page
            redirect(site_url('pages/logout'));
        } else {
            #echo "Success";
            $this->role = $_SESSION['userrole'];
            $this->username = $this->session->userdata('username');

            $this->load->model('Majorselects');
            $this->load->model('Users_Model');

            $this->data['active_user'] = $this->Majorselects->get_user();

            date_default_timezone_set('Africa/Nairobi');
        }
    }

    public function home()
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Documents';

        $this->data['types'] = $this->db->get('document_types')->result();
        $this->data['stations'] = $this->db->get('stations')->result();
        $this->data['employees'] = $this->db->select('employee_id, first_name, second_name, last_name, primary_phone')->from('employees')->where('active', 1)->get()->result();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('documents/home', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_document () {

        $attachment = $_FILES["attachment"]["name"];
        $config['upload_path']   = './assets/uploads/';
        $config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|jpg|png|jpeg';
        $config['max_size']      = 1000;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ( ! $this->upload->do_upload('attachment'))  {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">'.$this->upload->display_errors().'  <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
        else {
            $upload_data     =   $this->upload->data();      #returns upload data
            $attachmentName  =   $upload_data['file_name'];  #get the file name
            $attachmentPath  =   $upload_data['full_path'];  #get the full path of the uploaded file
        }

        $form_data = array(
            "station_id" => $this->input->post('station_id'),
            "department_id" => $this->input->post('department_id'),
            "employee_id" => $this->input->post('employee_id'),
            "document_type_id" => $this->input->post('document_type_id'),
            "table_id" => null,
            "table_name" => null,
            "status_id" => 2,
            "document_name"  => $attachmentName,
            "document_path"  => site_url('assets/uploads/' . $attachmentName),
            "created_by"  => $_SESSION['userid'],
            "narrative"  => $_POST['narrative'],
        );

        if ($this->db->insert('documents', $form_data)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Document successfully uploaded. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }

    public function delete_file () {
        $id = $_POST['id'];
        $dt = $this->db->where('id', $id)->get('documents')->row();

        $resp = array('resp' => 0, 'message' => 'Action prohibited');
        if($this->db->delete('documents', array('id'=>$id))) {
            // unlink file
            unlink('./assets/uploads/'.$dt->document_name);

            $this->session->set_flashdata('alert', '<div class="alert alert-success">Document deleted. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            $resp = array('resp' => 1, 'message' => 'Document Deleted');
        } else {
            $resp = array('resp' => 0, 'message' => 'Failed! Try again later');
        }

        echo json_encode($resp);
    }

    public function change_status () {
        $id = $_POST['id'];
        $dt = $this->db->where('id', $id)->get('documents')->row();

        ?>
            <div class="modal" id="statusModal">
                <div class=" modal-dialog">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Change Document Status</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <!-- Modal body -->
                        <div class="modal-body">
                            <form action="<?php echo site_url('documents/change_document_status'); ?>" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <input type="hidden" name="id" value="<?=$id?>" required readonly />
                                    <div class="col-md-12">
                                        <label for="">Status </label>
                                        <select class="form-control select2" name="status_id" id="status_id">
                                            <option value=""> ~Select status~ </option>
                                            <?php
                                            $status = $this->db->get('status')->result();
                                            foreach ($status as $st) {
                                            ?>
                                                <option value="<?= $st->status_id ?>"  <?=($st->status_id == $dt->status_id) ? 'selected' : null?>  > <?= $st->status_name ?> </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <button type="Submit" class="btn btn-primary pull-right">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            <script>
                $(function() {
                    $('#statusModal').modal('toggle');
                });
            </script>
        <?php
    }

    public function change_document_status () {
        if($this->db->update('documents', array('status_id' => $_POST['status_id']), array('id' => $_POST['id']))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Status successfully changed. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }

    public function dtypes()
    {
        $this->session->set_userdata('referred_from', current_url());
        $this->data['page'] = 'Document Types';

        $this->data['types'] = $this->db->get('document_types')->result();

        $this->load->view('inc/admin_header', $this->data);
        $this->load->view('documents/types', $this->data);
        $this->load->view('inc/footer');
    }

    public function add_type()
    {
        $form_data = array(
            "document_type_name" => $this->input->post('document_type_name'),
            "narrative"      => trim($this->input->post('narrative'))
        );

        if ($this->db->insert('document_types', $form_data)) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Data successfully added. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    
    public function edit_type()
    {
        $form_data = array(
            "document_type_name" => $this->input->post('document_type_name'),
            "narrative"      => trim($this->input->post('narrative'))
        );

        if ($this->db->update('document_types', $form_data, array('id'=>$_POST['id']))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Data successfully updated. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
    
    public function delete_type ($id) {
        $dt = $this->db->where('id', $id)->get('document_types')->row();
        if($this->db->delete('document_types', array('id'=>$id))) {
            $this->session->set_flashdata('alert', '<div class="alert alert-success">Data deleted. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        } else {
            $this->session->set_flashdata('alert', '<div class="alert alert-danger">Sorry!!! Something went wrong. Please try again later. <span aria-hidden="true" class="close" data-dismiss="alert" aria-label="Close">&times;</span></div>');
            redirect($this->session->userdata('referred_from'));
        }
    }
}
