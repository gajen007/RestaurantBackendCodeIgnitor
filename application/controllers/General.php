<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class General extends CI_Controller {
	public function __construct($config="rest") {
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
		parent::__construct();
		$this->load->model('Mdl_general');
	}

	public function customersignup(){
		if (!empty($_POST['name'])&&!empty($_POST['email'])&&!empty($_POST['pwd'])) {
			$this->sendJson($this->Mdl_general->customersignup($_POST['name'],$_POST['email'],$_POST['pwd']));
		}
	}

	public function customerlogin(){
		if (!empty($_POST['email'])&&!empty($_POST['pwd'])) {
			$this->sendJson($this->Mdl_general->customerlogin($_POST['email'],$_POST['pwd']));
		}
	}
	
    public function adminSignUp(){
		if (!empty($_POST['name'])&&!empty($_POST['email'])&&!empty($_POST['pwd'])) {
			$this->sendJson($this->Mdl_general->adminSignUp($_POST['name'],$_POST['email'],$_POST['pwd']));
		}
	}

	public function adminLogin(){
		if (!empty($_POST['email'])&&!empty($_POST['pwd'])) {
			$this->sendJson($this->Mdl_general->adminLogin($_POST['email'],$_POST['pwd']));
		}
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
