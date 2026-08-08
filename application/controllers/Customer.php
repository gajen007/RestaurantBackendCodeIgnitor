<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Customer extends CI_Controller {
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

	public function getCustomerProfile(){
		$this->sendJson($this->Mdl_customer->getCustomerProfile($_GET['customerID']));
	}
	
	public function viewAllCustomers(){
		$this->sendJson($this->Mdl_customer->viewAllCustomers());
	}

	public function getUpdatesFromOrdersForCustomer(){
		$this->sendJson($this->Mdl_order->getUpdatesFromOrdersForCustomer($_GET['customerEmail']));
	}

	public function getOrdersForCustomer(){
		$this->sendJson($this->Mdl_order->getOrdersForCustomer($_GET['customerEmail']));
	}
	
	public function submitOrder(){
		$this->sendJson($this->Mdl_order->addNewOrder($_POST['customerName'], $_POST['customerPhone'], $_POST['customerAddress'], $_POST['customerEmail'], $_POST['encodedData'],$_POST['serveType'],$_POST['serveTime']));
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
