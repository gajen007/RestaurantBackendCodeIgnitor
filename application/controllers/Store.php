<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Store extends CI_Controller {
	public function __construct($config="rest") {
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
		parent::__construct();
		$this->load->model('Mdl_store');
	}
	
	public function addStore(){
		$result=$this->Mdl_store->addStore($_POST['storeName'],$_POST['storeAddress'],$_POST['storeContactNo']);
		if ($result['result']) {
			if (isset($_FILES['fileToUpload'])) {
				$upload_path = 'images/logoImages/';
				if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
					$this->sendJson($this->Mdl_store->addLogoImage($upload_path.$_FILES['fileToUpload']['name']));
				}
				else { $this->sendJson(array("message"=>"Unable to move uploaded-file!","result"=>false)); }
			}
			else{
				$this->sendJson(array("message"=>$result['message'],"result"=>$result['result']));
			}
		}
		else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
	}

	public function getStoreData(){
		$this->sendJson($this->Mdl_store->getStoreData());
	}

	public function updateStoreData(){
		$result=$this->Mdl_store->updateStoreData($_POST['storeName'],$_POST['storeAddress'],$_POST['storeContactNo']);
		if ($result['result']) {
			if (isset($_FILES['fileToUpload'])) {
				$upload_path = 'images/logoImages/';
				if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
					$this->sendJson($this->Mdl_store->addLogoImage($upload_path.$_FILES['fileToUpload']['name']));
				}
				else { $this->sendJson(array("message"=>"Unable to move uploaded-file!","result"=>false)); }
			}
			else{
				$this->sendJson(array("message"=>$result['message'],"result"=>$result['result']));
			}
		}
		else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}


}
