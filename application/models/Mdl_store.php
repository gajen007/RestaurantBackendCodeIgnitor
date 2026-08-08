<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_store extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	public function addLogoImage($logoImageURL){
		if ($this->db->query("UPDATE store SET logoImageURL='$logoImageURL'")) {
			return array("message"=>"Store Data is Updated with Logo Successfully..!","result"=>true);
		}
		else{
			return array("message"=>"Database Error; Unable update logo Image path","result"=>false); 
		}
	}

	public function addStore($storeName,$storeAddress,$storeContactNo){
		if ($this->db->query("INSERT INTO store (name,address,contactNumber) VALUES ('$storeName','$storeAddress','$storeContactNo')")) {
			return array("message"=>"Store Added Successfully..!","result"=>true);
		} else{ return array("message"=>"Database Error; Unable add Store","result"=>false); }
	}

	public function updateStoreData($storeName,$storeAddress,$storeContactNo){
		if ($this->db->query("UPDATE store SET name='$storeName', address='$storeAddress', contactNumber='$storeContactNo'")) {
			return array("message"=>"Store Data is Updated Successfully..!","result"=>true);
		} else{ return array("message"=>"Database Error; Unable update Store","result"=>false); }
	}

	public function getStoreData(){
		return $this->db->query("SELECT st.storeID, st.name, st.address, st.contactNumber, st.logoImageURL FROM store st")->first_row();
	}

}