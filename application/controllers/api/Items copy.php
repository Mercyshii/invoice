<?php 

require APPPATH . 'libraries/REST_Controller.php';


class Items extends REST_Controller {   

	  /**

     * Get All Data from this method.

     *

     * @return Response

    */

    public function __construct() {

       parent::__construct();

       $this->load->database();

    }

    /**

     * Get All Data from this method.

     *

     * @return Response

    */

	public function index_get($id = 0)

	{

        if(!empty($id)){

            $data = $this->db->where(['id' => $id])->get("tests")->result();

        }else{

            $data = $this->db->where('used = 0')->get("tests")->result();
            $ids = '(';
            foreach($data as $dt) {
                $ids .= $dt->id . ',';
            }
            $ids .= '0)';
            // echo $ids;
            // update already fetched data
            $this->db->where("id IN $ids ")->update('tests', array('used' => 1));

        }
    

        $this->response($data, REST_Controller::HTTP_OK);

	}

      

    /**

     * Get All Data from this method.

     *

     * @return Response

    */

    public function index_post()

    {

        $input = $this->input->post();

        $this->db->insert('tests',$input);

     

        $this->response(['Item created successfully.'], REST_Controller::HTTP_OK);

    } 

     

    /**

     * Get All Data from this method.

     *

     * @return Response

    */

    public function index_put($id)

    {

        $input = $this->put();

        $this->db->update('tests', $input, array('id'=>$id));

     

        $this->response(['Item updated successfully.'], REST_Controller::HTTP_OK);

    }

     

    /**

     * Get All Data from this method.

     *

     * @return Response

    */

    public function index_delete($id)

    {

        $this->db->delete('tests', array('id'=>$id));

       

        $this->response(['Item deleted successfully.'], REST_Controller::HTTP_OK);

    }

    	

}