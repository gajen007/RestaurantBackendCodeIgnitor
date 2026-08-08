<?php
/*test*/
// Prod
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_general extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	public function customerlogin($customerEmail,$customerPassword){
		$encrypted=md5($customerPassword);
		if ($this->db->query("SELECT * FROM customers WHERE customerEmail='$customerEmail' AND customerPassword='$encrypted'")->num_rows()==1) {
			return array("result"=>true,"message"=>"Logged In");
		}
		else{ return array("result"=>false,"message"=>"Incorrect Username & or Password"); }
	}

	public function customersignup($userName,$userEmail,$passWord){
		$encrypted=md5($passWord);
		if ($this->db->query("INSERT INTO customers (customerName,customerEmail,customerPassword) VALUES ('$userName','$userEmail','$encrypted',)")) {
			return array("message"=>"Successfully Registered. You can login now","result"=>true);
		}
		else{ return array("message"=>"Database Error; Failed to Register..!","result"=>false); }
	}
	
    public function adminLogin($adminEmail,$adminPassword){
		$encrypted=md5($adminPassword);
		if ($this->db->query("SELECT * FROM admin WHERE adminEmail='$adminEmail' AND adminPassword='$encrypted'")->num_rows()==1) {
			return array("result"=>true,"message"=>"Logged In");
		}
		else{ return array("result"=>false,"message"=>"Incorrect Username & or Password"); }
	}

	public function adminSignUp($adminName,$adminEmail,$adminPassword){
		$encrypted=md5($adminPassword);
		if ($this->db->query("INSERT INTO admin (adminName,adminEmail,adminPassword) VALUES ('$adminName','$adminEmail','$encrypted',)")) {
			return array("message"=>"Successfully Registered. You can login now","result"=>true);
		}
		else{ return array("message"=>"Database Error; Failed to Register..!","result"=>false); }
	}
}