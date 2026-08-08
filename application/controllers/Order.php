<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Order extends CI_Controller {
	public function __construct($config="rest") {
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
		parent::__construct();
		$this->load->model('Mdl_general');
		$this->load->model('Mdl_product');
		$this->load->model('Mdl_order');
	}

	public function submitOrder(){
		$this->sendJson($this->Mdl_order->addNewOrder($_POST['customerName'], $_POST['customerPhone'], $_POST['customerAddress'], $_POST['customerEmail'], $_POST['encodedData'],$_POST['serveType'],$_POST['serveTime']));
	}

	public function getMyOrders(){
		$this->sendJson($this->Mdl_order->getMyOrders($_GET['customerEmail']));
	}

	public function getOrders(){
		$this->sendJson($this->Mdl_order->getOrders());
	}

	public function getOrderForCustomer(){
		$this->sendJson($this->Mdl_order->getOrderForCustomer($_GET['orderID']));
	}

	public function getSingleOrder(){
		$this->sendJson($this->Mdl_order->getSingleOrder($_GET['orderID']));
	}
	
	public function responseOrder(){
		$this->sendJson($this->Mdl_order->responseOrder($_POST['orderID'],$_POST['response']));
	}
	
	public function cancelOrder(){
		$this->sendJson($this->Mdl_order->cancelOrder($_POST['orderID']));
	}
	
	public function receivedOrder(){
		$this->sendJson($this->Mdl_order->receivedOrder($_POST['orderID']));
	}
	
	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
