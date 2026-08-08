<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class General extends CI_Controller {
	public function __construct($config="rest") {
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
		parent::__construct();
		$this->load->model('Mdl_general');
		$this->load->model('Mdl_merchant');
		$this->load->model('Mdl_customer');
		$this->load->model('Mdl_store');
		$this->load->model('Mdl_product');
		$this->load->model('Mdl_order');
	}

	public function signup(){
		if (!empty($_POST['userName'])&&!empty($_POST['passWord'])&&!empty($_POST['emailForSignUp'])) {
			$this->sendJson($this->Mdl_general->signUp($_POST['userName'],$_POST['passWord'],$_POST['emailForSignUp']));
		}
	}

	public function login(){
		if (!empty($_POST['userName'])&&!empty($_POST['passWord'])) {
			$this->sendJson($this->Mdl_general->login($_POST['userName'],$_POST['passWord']));
		}
	}

	public function getNameOfUserByEmail(){
		$this->sendJson($this->Mdl_general->getNameOfUserByEmail($_GET['userEmail']));
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
