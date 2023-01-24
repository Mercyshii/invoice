<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Planner_model extends CI_Model {

	//All events
	public function all_events () {
		$bizid = $this->CI->decryptStringArray($_SESSION['biz_id']);
		return $this->db->where('business_id', $bizid)->get('db_planner')->result();
	}

	function fetch_all_event(){
		$this->db->order_by('order_id');
		$this->db->where('type','Invoice');
		return $this->db->get('orders');
	}

	function fetch_all_quotes(){
		$this->db->order_by('order_id');
		$this->db->where('type','Quote');
		return $this->db->get('orders');
	}

}
