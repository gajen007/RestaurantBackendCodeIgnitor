<?php
/*test*/
// Prod
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_general extends CI_Model {
	public function __construct() {
		parent::__construct();
	}
	public function login($userEmail,$passWord){
		$encrypted=md5($passWord);
		if ($this->db->query("SELECT * FROM users WHERE userEmail='$userEmail' AND password='$encrypted'")->num_rows()==1) {
			return array("result"=>true,"message"=>"Logged In");
		}
		else{ return array("result"=>false,"message"=>"Incorrect Username & or Password"); }
	}

	public function signUp($userName,$passWord,$userEmail){
		$encrypted=md5($passWord);
		if ($this->db->query("INSERT INTO users (username,password,userEmail) VALUES ('$userName','$encrypted','$userEmail')")) {
			return array("message"=>"Successfully Registered. You can login now","result"=>true);
		}
		else{ return array("message"=>"Database Error; Failed to Register..!","result"=>false); }
	}
	
	public function getUserIDfromUserName($userEmail){
		return $this->db->query("SELECT * FROM users WHERE userEmail='$userEmail'")->first_row()->userID;
	}

	public function getNameOfUserByEmail($userEmail){
		return $this->db->query("SELECT * FROM users WHERE userEmail='$userEmail'")->first_row()->username;
	}
}