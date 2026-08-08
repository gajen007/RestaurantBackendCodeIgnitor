<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_customer extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	public function viewAllCustomers(){
		return $this->db->query("SELECT uc.username as customerName, c.customerID, (SELECT COUNT(*) FROM orders WHERE customerID=c.customerID) as ordersCount FROM orders o JOIN customers c ON c.customerID=o.customerID  JOIN users uc ON uc.userID=c.userID  GROUP BY c.customerID")->result();
	}

	public function viewAllAvailableProducts(){
		$stores=$this->db->query("SELECT * FROM stores")->result();
		$products=array();
		foreach ($stores as $store) {
			$allProducst=$this->db->query("SELECT * FROM products WHERE status='ACTIVE' ORDER BY productName")->result();
			foreach ($allProducst as $product) {
				if (in_array($store->storeID,json_decode($product->storeIDs))) {
					$availableStores=array();
					foreach (json_decode($product->storeIDs) as $storeID) { array_push($availableStores,$this->db->query("SELECT * FROM stores WHERE storeID='$storeID'")->first_row()); }
					$product->{'stores'}=json_encode($availableStores);
					array_push($products,json_encode($product));
				}
			}
		}
		$returnUniqueProducts=array();
		$encodedProducts=array_unique($products);
		foreach ($encodedProducts as $encoded) {
			array_push($returnUniqueProducts,json_decode($encoded));
		}
		return $returnUniqueProducts;
	}

}