<?php
if (!defined('BASEPATH'))
exit('No direct script access allowed');

class Mdl_order extends CI_Model {
	public function __construct() {
		parent::__construct();
	}
	
	
	public function cancelOrder($orderID){
	//Only Via Email
		if ($this->db->query("UPDATE orders SET status='Cancelled' WHERE orderID='$orderID'")) {
			//inform the Merchant as Customer has cancelled the order
			return array("message"=>"Order has been cancelled successfully..!","result"=>true);
		}
		else{
			return array("message"=>"Database Error! Please try again..!","result"=>false);
		}
	}
	
	public function addNewOrder($customerName, $customerPhone, $customerAddress, $customerEmail, $encodedData,$serveType,$serveTime){
		$totalValue=0.00;
		$decodedData=json_decode($encodedData);
		foreach ($decodedData as $entry) {
			$totalValue+=((floatval($entry->itemValue))*(intval($entry->itemCount)));
		}
		$dateWithTime=date("Y-m-d")." ".$serveTime;
		if ($this->db->query("INSERT INTO orders (customerName, customerPhone, customerAddress, customerEmail,totalValue,serveType,serveTime) VALUES ('$customerName', '$customerPhone', '$customerAddress', '$customerEmail', '$totalValue','$serveType', '$dateWithTime')")) {
			$insertedOrderID=$this->db->insert_id();
		
			foreach ($decodedData as $entry) {
				$this->db->query("INSERT INTO orderedProducts (orderid,productID,quantity) VALUES('$insertedOrderID','$entry->itemID','$entry->itemCount')");
			}
			return array("message"=>"Order placed successfully!","result"=>true);
		}
		else{ return array("message"=>"Database Error..!","result"=>false); }
	}
	
	public function getOrders(){
		return $this->db->query("SELECT 
		o.orderID, 
		o.customerName,
		o.customerPhone,
		o.customerAddress,
		o.customerEmail,
		o.totalValue,
		o.serveType,
		DATE_FORMAT(o.serveTime,'%H:%i') as serveTime,
		TIME(o.createdOn) as arrivedAt, 
		o.status, 
		COUNT(op.entryid) as itemsCount
		FROM orders o
		INNER JOIN orderedProducts op ON op.orderid=o.orderID
		GROUP BY o.orderID ORDER BY o.createdOn DESC")->result();
	}

	public function getSingleOrder($orderID){
		$order=$this->db->query("SELECT 
		o.customerName,
		o.customerPhone,
		o.customerAddress,
		o.customerEmail,
		o.totalValue, 
		DATE_FORMAT(o.createdOn,'%d-%m-%Y') as orderedDate,
		o.status 
		FROM orders o 
		WHERE o.orderID='$orderID'")->first_row();
		
		$order->{'listedProducts'}=$this->db->query("SELECT p.productID, p.productName, p.imageURL, p.description, p.unitPrice, op.quantity FROM orderedProducts op
			JOIN products p ON p.productID=op.productID
			WHERE op.orderid='$orderID'")->result();

		return $order;
	}
	
	public function responseOrder($orderID,$action){
		switch ($action) {
			case 'Accepted': $msg="Order Accepted"; break;
			case 'Denied': $msg="Order Denied"; break;
			case 'Ready': $msg="Order is Ready Now..!"; break;
		}
		if ($this->db->query("UPDATE orders SET status='$action' WHERE orderID='$orderID'")) {
			if ($action=="Accepted") {
				return array("message"=>"Done; Please prepare the items as soon as possible!", "result"=>true);
			}
			else if ($action=="Ready") {
				return array("message"=>"Done; A notification has been sent to Customer!", "result"=>true);
			}
			else if ($action=="Received") {
				return array("message"=>"Thanks! The merchant has been notified!", "result"=>true);
			}
			else if ($action=="Decliend") {
				return array("message"=>"Order decliend; Customer has been notified!", "result"=>true);
			}
			else if ($action=="Cancelled") {
				return array("message"=>"Order cancelled; The merchant has been notified!", "result"=>true);
			}
			else{
				return array("message"=>"", "result"=>true);
			}			
		}
		else{
			return array("message"=>"Database Error", "result"=>false);
		}
	}

	public function getMyOrders($customerEmail){
		return $this->db->query("SELECT 
		o.orderID, 
		o.customerName,
		o.customerPhone,
		o.customerAddress,
		o.customerEmail,
		o.totalValue,
		o.serveType,
		DATE_FORMAT(o.createdOn,'%m-%d') as orderedDate,
		DATE_FORMAT(o.serveTime,'%H:%i') as serveTime,
		TIME(o.createdOn) as arrivedAt, 
		o.status, 
		COUNT(op.entryid) as itemsCount
		FROM orders o
		INNER JOIN orderedProducts op ON op.orderid=o.orderID
		WHERE o.customerEmail='$customerEmail'
		GROUP BY o.orderID ORDER BY o.createdOn DESC")->result();
	}
}