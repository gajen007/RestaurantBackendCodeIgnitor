<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class PrivacyPolicy extends CI_Controller {
	public function __construct($config="rest") {
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
		parent::__construct();
	}
	public function index(){
	    $this->load->view('privacypolicy');
	}
}
