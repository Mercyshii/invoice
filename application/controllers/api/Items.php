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

            $this->db->trans_start();

            // $data = $this->db->where('used = 0')->get("tests")->result();
            $data = $this->db->select('a.*, b.bill_no, b.date_time, b.entity_id, b.eating_table_id, c.item_name, c.barcode, d.firstname, d.secondname, d.lastname, e.eating_table_name')
                            ->from('order_items as a')
                            ->join('orders as b','a.order_id = b.order_id')
                            ->join('items as c','a.item_id = c.item_id')
                            ->join('entitys as d','b.entity_id = d.entity_id')
                            ->join('eating_tables as e','b.eating_table_id = e.eating_table_id','left')
                            ->where('c.for_bar = 0')
                            ->where('a.used = 0')
                            ->get()->result();
            $ids = '(';
            foreach($data as $dt) {
                $ids .= $dt->order_item_id . ',';
            }
            $ids .= '0)';
            // echo $ids;
            // update already fetched data
            $this->db->where("order_item_id IN $ids ")->update('order_items', array('used' => 1));
            
            $this->db->trans_complete();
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