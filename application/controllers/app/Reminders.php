<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reminders extends MY_Controller
{
    function __construct()
    {
        parent::__construct();

        // $this->load->model('Inserts');
    }


    public function find_reminders()
    {
        $checked_today = date('dmY');
        $this->db->select("a.order_id, a.org_id, a.currency_id,a.bill_no, a.lpo_number, a.order_date, a.due_date, a.sub_total, a.order_balance,
                    b.contact_person_name, b.contact_person_email, b.company_name, b.company_email,
                    c.status_name,
                    d.org_name, d.email, d.invoice_reminders,
                    e.firstname, e.secondname, e.lastname,
                    (SELECT DATEDIFF(a.due_date, NOW())) AS due_days
                    ");
        $this->db->from('orders as a');
        $this->db->join('clients as b', 'a.client_id = b.client_id');
        $this->db->join('status as c', 'a.status_id = c.status_id');
        $this->db->join('orgs as d', 'a.org_id = d.org_id');
        $this->db->join('entitys as e', 'a.user_id = e.entity_id');
        $this->db->where("a.transaction_type_id = 11 AND d.invoice_reminders = 1");
        $this->db->where("a.checked_today <> '$checked_today'");
        $this->db->limit("2000");        
        $reminders_list = $this->db->get()->result();

        // echo $this->db->last_query();

        $form_data = array();

        $ids = '(0';
        foreach ($reminders_list as $dt) {
            $ids .= ',' . $dt->order_id;

            $this->db->select('id, number_of_days, before_after, subject, email_body');
            $this->db->from('email_reminder_templates');
            $this->db->where('org_id', $dt->org_id)->where("active = 1");

            if ($dt->due_days <= 0) {
                // after due dates (overdue invoices)
                $days = $dt->due_days * -1;
                switch ($days) {
                    case $days == 3:
                        // get active template if exist
                        $this->db->where("number_of_days = '3' ");
                        break;
                    case $days == 7:
                        $this->db->where("number_of_days = '7' AND before_after = 'After'");
                        break;
                    case $days == 14:
                        $this->db->where("number_of_days = '14'  AND before_after = 'After'");
                        break;
                    case $days == 21:
                        $this->db->where("number_of_days = '21'  AND before_after = 'After'");
                        break;
                    case $days == 30:
                        $this->db->where("number_of_days = '30'  AND before_after = 'After'");
                        break;
                    case $days == 60:
                        $this->db->where("number_of_days = '60' AND before_after = 'After'");
                        break;
                    case $days == 90:
                        $this->db->where("number_of_days = '90' AND before_after = 'After'");
                        break;
                    default:
                        $this->db->where("number_of_days = '3000'");
                }
            } else {
                // approaching due date
                $days = $dt->due_days;
                switch ($days) {
                    case $days = 3:
                        // get active template if exist
                        $this->db->where("number_of_days = '3' ");
                        break;
                    case $days == 7:
                        $this->db->where("number_of_days = '7' AND before_after = 'Before'");
                        break;
                    case $days == 14:
                        $this->db->where("number_of_days = '14'  AND before_after = 'Before'");
                        break;
                    case $days == 21:
                        $this->db->where("number_of_days = '21'  AND before_after = 'Before'");
                        break;
                    case $days == 30:
                        $this->db->where("number_of_days = '30'  AND before_after = 'Before'");
                        break;
                    case $days == 60:
                        $this->db->where("number_of_days = '60' AND before_after = 'Before'");
                        break;
                    case $days == 90:
                        $this->db->where("number_of_days = '90' AND before_after = 'Before'");
                        break;
                    default:
                        $this->db->where("number_of_days = '3000'");
                }
            }

            $reminder = $this->db->get()->row();

            if ($reminder) {
                //make the template now
                $body = $reminder->email_body;
                $subject = $reminder->subject;
                $contact_person = explode(" ", $dt->contact_person_name);
                $contact_person_name = $contact_person[0];

                $body = str_replace("[bill_no]", $dt->bill_no, $body);
                $body = str_replace("[client_name]", $dt->company_name, $body);
                $body = str_replace("[contact_person_name]", $contact_person_name, $body);
                $body = str_replace("[bill_date]", $dt->order_date, $body);
                $body = str_replace("[bill_amount]", $dt->sub_total, $body);
                $body = str_replace("[bill_balance]", $dt->order_balance, $body);
                $body = str_replace("[due_date]", $dt->due_date, $body);
                $body = str_replace("[days]", $days, $body);
                $body = str_replace("[my_business_name]", $dt->org_name, $body);
                $body = str_replace("[my_fname]", $dt->firstname, $body);
                $body = str_replace("[my_sname]", $dt->secondname, $body);
                $body = str_replace("[my_lname]", $dt->lastname, $body);

                $subject = str_replace("[bill_no]", $dt->bill_no, $subject);
                $subject = str_replace("[client_name]", $dt->company_name, $subject);
                $subject = str_replace("[contact_person_name]", $contact_person_name, $subject);
                $subject = str_replace("[bill_date]", $dt->order_date, $subject);
                $subject = str_replace("[bill_amount]", $dt->sub_total, $subject);
                $subject = str_replace("[bill_balance]", $dt->order_balance, $subject);
                $subject = str_replace("[due_date]", $dt->due_date, $subject);
                $subject = str_replace("[days]", $days, $subject);
                $subject = str_replace("[my_business_name]", $dt->org_name, $subject);
                $subject = str_replace("[my_fname]", $dt->firstname, $subject);
                $subject = str_replace("[my_sname]", $dt->secondname, $subject);
                $subject = str_replace("[my_lname]", $dt->lastname, $subject);

                $form_data[] = array(
                    "org_id"            => $dt->org_id,
                    "sys_email_id"      => 4,
                    "invoice_template_id" => $reminder->id,
                    "table_id"          => $dt->order_id,
                    "table_name"        => 'orders',
                    "emailed"           => false,
                    "email_recipient"   => $dt->email,
                    "email_cc"          => $dt->contact_person_email,
                    "email_subject"     => $subject,
                    "email_body"        => $body
                );
                echo $body;
                echo '<hr>';

            } else {
                // no template found
                continue;
            }
        }
        $ids .= ')';

        if (count($form_data) > 0) {
            $this->db->where("order_id IN $ids")->update('orders', array('checked_today' => $checked_today));
            $this->db->insert_batch('sys_emailed', $form_data);
            echo "<hr>Data iko";
        } else {
            echo "Na Nilikuwarn!";
        }
    }

    // create recurrent invoices
    public function recurrent_invoices () {
        $date = date('Y-m-d');
        $today = date('d');
        $month = date('m');
        $check = date('Ymd');
        $monthly_invoices = $this->db
                    ->where("transaction_type_id = 12 AND status_id IN (1,2) AND recurrent_day = '$today' AND recurrent_frequency = 'Monthly' AND checked_today <> '$check' ")
                    ->limit(200)
                    ->get('orders')->result();
        $annual_invoices = $this->db
                    ->where("transaction_type_id = 12 AND status_id IN (1,2) AND recurrent_day = '$today' AND recurrent_month = '$month' AND recurrent_frequency = 'Annually' AND checked_today <> '$check' ")
                    ->limit(200)
                    ->get('orders')->result();
        foreach($monthly_invoices as $dtm) {
            $reference = $this->order_reference();
            $added_days = $dtm->due_days;
            $due_date = date('Y-m-d', strtotime($date. ' + '.$added_days.' days'));

            $form_data = array(                
                'org_id' => $dtm->org_id,
                'transaction_type_id' => 11,
                'user_id' => $dtm->user_id,
                'client_id' => $dtm->client_id,
                'status_id' => 2,
                'bill_no' => $reference,
                'reference' => null,
                'order_date' => $date,
                'due_date' => $due_date,

                'order_balance' => $dtm->order_balance,
                'sub_total' => $dtm->sub_total,
                'tax_amount' => $dtm->tax_amount,
                'discount_amount' => $dtm->discount_amount,
                'discount_type' => $dtm->discount_type,
                'discount_field' => $dtm->discount_field,
                'narrative' => $dtm->narrative,
            );

            if($this->db->insert('orders', $form_data)){
                $insert_id = $this->db->insert_id();
                $code = $this->encryptStringArray($insert_id);
                $this->db->update('orders', array('checked_today' => $check));

                $order_items = array();
                $orderitems = $this->db->where('order_id', $dtm->order_id)->get('order_items')->result();
                foreach($orderitems as $oi) {
                    $order_items[] = array(
                        'transaction_type_id' => 11,
                        'org_id' => $dtm->org_id,
                        'order_id' => $insert_id,
                        'item_id' => $oi->item_id,
                        'qty' => $oi->qty,
                        'tax_type_id' => $oi->tax_type_id,
                        'tax_amount' => $oi->tax_amount,
                        'buying_price' => $oi->buying_price,
                        'unit_price' => $oi->unit_price,
                        'total_amount' => $oi->total_amount,
                    );
                }

                if(count($order_items) > 0) $this->db->insert_batch('order_items', $order_items);

                echo '<br>-New recurrent invoice ' . $reference;
            } else {
                echo '<br>-New recurrent invoice FAILED!!!' . $reference;
            }
        }

        foreach($annual_invoices as $dtm) {
            $reference = $this->order_reference();
            $added_days = $dtm->due_days;
            $due_date = date('Y-m-d', strtotime($date. ' + '.$added_days.' days'));

            $form_data = array(                
                'org_id' => $dtm->org_id,
                'transaction_type_id' => 11,
                'user_id' => $dtm->user_id,
                'client_id' => $dtm->client_id,
                'status_id' => 2,
                'bill_no' => $reference,
                'reference' => null,
                'order_date' => $date,
                'due_date' => $due_date,

                'order_balance' => $dtm->order_balance,
                'sub_total' => $dtm->sub_total,
                'tax_amount' => $dtm->tax_amount,
                'discount_amount' => $dtm->discount_amount,
                'discount_type' => $dtm->discount_type,
                'discount_field' => $dtm->discount_field,
                'narrative' => $dtm->narrative,
            );

            if($this->db->insert('orders', $form_data)){
                $insert_id = $this->db->insert_id();
                $code = $this->encryptStringArray($insert_id);
                $this->db->update('orders', array('checked_today' => $check));

                $order_items = array();
                $orderitems = $this->db->where('order_id', $dtm->order_id)->get('order_items')->result();
                foreach($orderitems as $oi) {
                    $order_items[] = array(
                        'transaction_type_id' => 11,
                        'org_id' => $dtm->org_id,
                        'order_id' => $insert_id,
                        'item_id' => $oi->item_id,
                        'qty' => $oi->qty,
                        'tax_type_id' => $oi->tax_type_id,
                        'tax_amount' => $oi->tax_amount,
                        'buying_price' => $oi->buying_price,
                        'unit_price' => $oi->unit_price,
                        'total_amount' => $oi->total_amount,
                    );
                }

                if(count($order_items) > 0) $this->db->insert_batch('order_items', $order_items);

                echo '<br>-New recurrent invoice ' . $reference;
            } else {
                echo '<br>-New recurrent invoice FAILED!!!' . $reference;
            }
        }
    }
}
