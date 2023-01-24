<?php
class MY_Controller extends CI_Controller
{
  public $CI = NULL;
  public $source_version = "1.3.9";

  public function __construct()
  {
    parent::__construct();
    $this->CI = &get_instance();
  }
  
}
