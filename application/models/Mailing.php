<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mailing extends CI_Model
{
    //send email model
    public function send_email($to, $subject, $body, $cat = null, $attachment = null)
    {

        $comp = $this->db->where('id', 1)->get('company')->row();

        $org = $this->db->where('org_id', 1)->get('orgs')->row();
        
        // $this->load->config('email');
        $this->load->library('email');

        $config = array();
        $config['useragent'] = 'CodeIgniter';
        $config['protocol'] = $comp->mail_protocol;
        $config['smtp_host'] = $comp->smtp_host;
        $config['smtp_user'] = $comp->smtp_user;
        $config['smtp_from_name'] = $org->org_name;
        $config['smtp_pass'] = $comp->smtp_pass;
        $config['smtp_port'] = $comp->smtp_port;
        $config['smtp_crypto'] = $comp->smtp_crypto;
        $config['smtp_timeout'] = 60;
        $config['wordwrap'] = TRUE;
        $config['wrapchars'] = 76;
        $config['mailtype'] = 'html';
        $config['charset'] = 'utf-8';
        $config['validate'] = FALSE;
        $config['priority'] = 3;
        $config['crlf'] = "\r\n";
        $config['newline'] = "\r\n";
        $config['bcc_batch_mode'] = FALSE;
        $config['bcc_batch_size'] = 200;
        $this->email->initialize($config);

        // $from = $this->config->item('smtp_user');
        $from = $org->email;
        $fromName = $org->org_name;

        $this->email->from($from, $fromName);
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($body);

        if($attachment != null) $this->email->attach($attachment);

        #Send mail
        if ($this->email->send())
            return true;
        else {
            echo show_error($this->email->print_debugger());
            return false;
        }
    }

    public function send_email2($to, $from, $subject, $body, $attachment = null)
    {

        $comp = $this->db->where('id', 1)->get('company')->row();

        $org = $this->db->where('org_id', 1)->get('orgs')->row();
        
        // $this->load->config('email');
        $this->load->library('email');

        $config = array();
        $config['useragent'] = 'CodeIgniter';
        $config['protocol'] = $comp->mail_protocol;
        $config['smtp_host'] = $comp->smtp_host;
        $config['smtp_user'] = $comp->smtp_user;
        $config['smtp_from_name'] = $org->org_name;
        $config['smtp_pass'] = $comp->smtp_pass;
        $config['smtp_port'] = $comp->smtp_port;
        $config['smtp_crypto'] = $comp->smtp_crypto;
        $config['smtp_timeout'] = 60;
        $config['wordwrap'] = TRUE;
        $config['wrapchars'] = 76;
        $config['mailtype'] = 'html';
        $config['charset'] = 'utf-8';
        $config['validate'] = FALSE;
        $config['priority'] = 3;
        $config['crlf'] = "\r\n";
        $config['newline'] = "\r\n";
        $config['bcc_batch_mode'] = FALSE;
        $config['bcc_batch_size'] = 200;
        $this->email->initialize($config);

        // $from = $org->email;
        $fromName = $org->org_name;

        $this->email->from($from, $fromName);
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($body);

        if($attachment != null) $this->email->attach($attachment);

        #Send mail
        if ($this->email->send())
            return true;
        else {
            echo show_error($this->email->print_debugger());
            return false;
        }
    }
}
