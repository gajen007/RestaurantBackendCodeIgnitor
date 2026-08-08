<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Merchant extends CI_Controller {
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
	
	public function getUnAcceptedOrdersForMerchant(){
		$this->sendJson($this->Mdl_order->getUnAcceptedOrdersForMerchant());
	}
	
	public function getOrdersForMerchant(){
		$this->sendJson($this->Mdl_order->getOrdersForMerchant());
	}
	
	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}