<?php
defined('BASEPATH') or exit("No direct script allowed");

class HomeController extends CI_Controller {
    
    public function index() {
        $this->load->helper('form');
        $this->load->view("form");
    }
}

?>