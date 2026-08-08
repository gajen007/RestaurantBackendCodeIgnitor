<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_merchant extends CI_Model {
	public function __construct() {
		parent::__construct();
	}
	public function getMerchantIDbyUserID($userID){
		return $this->db->query("SELECT * FROM merchants WHERE userID='$userID'")->first_row()->merchantID;
	}
	public function getRatingsByStores($merchantUserName){
		return $this->db->query("SELECT o.orderID, o.storeID, o.rating, o.feedback, s.name as storeName, s.address as storeAddress FROM orders o JOIN stores s ON s.storeID=o.storeID JOIN merchants m ON m.merchantID=s.merchantID JOIN users u ON u.userID=m.userID WHERE u.userEmail='$merchantUserName' ORDER BY s.storeID")->result();
	}
}