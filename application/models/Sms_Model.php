<?php

class Sms_Model extends CI_Model
{

    public function _construct()
    {
        parent::_construct();
        $this->load->database();
    }

    public function templates () {
        return $this->db->select('a.*, b.org_name')->from('sms_templates as a')->join('orgs as b','a.org_id = b.org_id','left')->get()->result();
    }

    public function sent_messages () {
        return $this->db->select('a.*, b.org_name')
        ->from('sms as a')
        ->join('orgs as b','a.org_id = b.org_id','left')
        ->where(" sent = 1 ")
        ->get()->result();
    }
    public function outbox_messages () {
        return $this->db->select('a.*, b.org_name')
        ->from('sms as a')
        ->join('orgs as b','a.org_id = b.org_id','left')
        ->where(" sent = 0 ")
        ->get()->result();
    }

    public function send($phone0 = '', $message = '')
    {
        $permitted_chars    = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $random_code        =  'JiT'.substr(str_shuffle($permitted_chars), 0, 10);

        $phone1 = $phone0;
        
        #convert to int to remove the first zero
        try {
        	$phone2 = (int)$phone1;
        	$phone = '254'.$phone2; #concat to add the 254

        } catch (Exception $e) {
            echo 'Caught exception: ',  $e->getMessage(), "\n";
            exit();
		}

        $company = $this->db->where('id',1)->get('company')->row();
        if(!$company) {
            echo 'Configurations missing!';
            exit();
        }
        
        // $url = 'https://sms1.jiwanitech.com/api/sendmessages';
        // $sender = "BAYCOM";
        // $email = "info@baycomm.com";
        // $api_key = '75651300BFA14E4EAA01E5776A8521C4';
        $url = $company->sms_send_url;
        $sender = $company->sms_sender;
        $email = $company->sms_email;
        $api_key = $company->sms_api_key;
        
        // Setup request to send json via POST
        $data = array(
            "sender" => $sender,
            "email" => $email,
            "schedule" => date('Y-m-d H:i:s'),
            "sms" => array(
                array(
                    "msisdn" => $phone,
                    "message" => $message . ' STOP*456*9*5#',
                    "requestid" => $random_code,
                    "dlrurl" => 'domain/endpoint',
                )
            )
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'api_key: '.$api_key.''));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $result = curl_exec($ch);
        $response = curl_exec($ch);
        $err = curl_error($ch);

        curl_close($ch);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            echo $response;
        }
    }

    public function get_balance()
    {
        
        $curl = curl_init();

        // $email = 'info@baycomm.com';
        // $balance_url = 'sms1.jiwanitech.com/api/getbalance';
        // $api_key = '75651300BFA14E4EAA01E5776A8521C4';

        $company = $this->db->where('id',1)->get('company')->row();
        $company = $this->db->where('id',1)->get('company')->row();
        if(!$company) {
            return 'Configurations missing!';
            exit();
        }
        
        $balance_url = $company->sms_balance_url;
        $email = $company->sms_email;
        $api_key = $company->sms_api_key;

        curl_setopt_array($curl, array(
        CURLOPT_URL => $balance_url.'?email='.$email,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'api_key: '.$api_key
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $response = json_decode($response);
        // var_dump($response);
        // exit();
        $credits = $response->Credits[0];
        return $credits->Balance;

        // {
        //     "Credits": [
        //         {
        //             "Network": "Safaricom",
        //             "Balance": 996,
        //             "LastUpdated": "2022-06-01T05:57:32.000000Z"
        //         }
        //     ]
        // }
    }

    public function send2($phone = '', $message = '') {
        // Third Party Operator

        $url = 'https://api.tililtech.com/sms/v3/sendsms';
        // Setup request to send json via POST
        $data = array(
            "api_key" => "33b6bc9cf195ee11352f5x30a3171481ac5b45cdccfd9322e5232b90d9edb03a",
            "service_id" => 0,
            "mobile" => $phone,
            "response_type" => "json",
            "shortcode" => "NBIHOSPITAL",
            "message" => $message
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $result = curl_exec($ch);
        //echo $result; 
    }

    // Datatable starts
    var $column_search = array('a.sms_id', 'a.phone', 'a.message', 'b.org_name'); //set column field database for datatable searchable
    var $order = array('a.sms_id' => 'desc'); // default order

    public function sentsms_datatable($getdata) {
        $i = 0;

        $this->db->select ('a.*, b.org_name');
        $this->db->from('sms as a');
        $this->db->join('orgs as b','a.org_id = b.org_id');

        foreach ($this->column_search as $item) { // loop column 

			if ($getdata['search']['value']) { // if datatable send POST for search
				if ($i === 0) { // first loop
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $getdata['search']['value']);
				} else {
					$this->db->or_like($item, $getdata['search']['value']);
				}
				if (count($this->column_search) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}

		if (isset($getdata['order'])) // here order processing
		{
			$this->db->order_by($this->column_search[$getdata['order']['0']['column']], $getdata['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}


        if($getdata['length'] != -1) {
            $this->db->limit($getdata['length'], $getdata['start']);
        }

        $this->db->where(" sent = 1 ");
        $result = $this->db->get();
        return $result->result();
    }

    public function sentsms_count() {
        return $this->db->where(" sent = 1 ")->get('sms')->num_rows();
    }

    public function outboxsms_datatable($getdata) {
        $i = 0;

        $this->db->select ('a.*, b.org_name');
        $this->db->from('sms as a');
        $this->db->join('orgs as b','a.org_id = b.org_id','left');

        foreach ($this->column_search as $item) { // loop column 

			if ($getdata['search']['value']) { // if datatable send POST for search
				if ($i === 0) { // first loop
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $getdata['search']['value']);
				} else {
					$this->db->or_like($item, $getdata['search']['value']);
				}
				if (count($this->column_search) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}

		if (isset($getdata['order'])) // here order processing
		{
			$this->db->order_by($this->column_search[$getdata['order']['0']['column']], $getdata['order']['0']['dir']);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}


        if($getdata['length'] != -1) {
            $this->db->limit($getdata['length'], $getdata['start']);
        }

        $this->db->where(" sent = 0 ");
        $result = $this->db->get();
        return $result->result();
    }

    public function outbox_count() {
        return $this->db->where(" sent = 0 ")->get('sms')->num_rows();
    }
    // Datatable ends
    
    


}




