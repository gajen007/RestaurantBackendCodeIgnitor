<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Combo extends CI_Controller {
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
		$this->load->model('Mdl_combo');
	}

	public function getComboImageURL(){
		$this->sendJson($this->Mdl_combo->getComboImageURL($_GET['comboID']));
	}

	public function editCombo(){
		$msg="Default message";
		$result=$this->Mdl_combo->editCombo($_POST['comboID'],$_POST['comboName'], $_POST['description'], $_POST['comboPrice'], $_POST['encodedProducts']);
		if ($result['result']) {
			if (isset($_FILES['fileToUpload'])) {
				$upload_path = 'images/comboImages/'.$_POST['comboID'].'/';
				$continue=false;
				if (file_exists($upload_path)) {
					if (unlink($this->Mdl_combo->getComboImageURL($_POST['comboID']))) {
						if (rmdir($upload_path)) { $continue=true; }
						else{
							$msg="Unable to perform rmdir UNIX command";
						}
					}
					else{
						$msg="Unable to perform unlink UNIX command";
					}
				}
				else{ $continue=true; }
				if ($continue) {
					if(mkdir($upload_path, 0777, true)){
						if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
							$this->sendJson($this->Mdl_combo->addComboImage($_POST['comboID'],$upload_path.$_FILES['fileToUpload']['name']));
						}
						else { $this->sendJson(array("message"=>"Unable to move uploaded-file!","result"=>false)); }
					}
					else{
						$this->sendJson(array("message"=>"Unable to make directory!","result"=>false));
					}
				}
				else{
					$this->sendJson(array("message"=>$msg,"result"=>false));
				}
			}
			else{
				$this->sendJson(array("message"=>"Combo is edited Successfully","result"=>true,"comboID"=>$_POST['comboID'])); 
			}
		}
		else{
			$this->sendJson(array("message"=>"Unable update Combo details!","result"=>false));
		}
	}

	public function addCombo(){
		$result=$this->Mdl_combo->addCombo($_POST['comboName'], $_POST['description'], $_POST['comboPrice'], $_POST['encodedProducts']);
		if ($result['result']) {
			$upload_path = 'images/comboImages/'.$result['comboID'].'/';

			if(mkdir($upload_path, 0777, true)){
				if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
					$this->sendJson($this->Mdl_combo->addComboImage($result['comboID'],$upload_path.$_FILES['fileToUpload']['name']));
				}
				else { $this->sendJson(array("message"=>"Unable to move uploaded-file!","result"=>false)); }
			}
			else{
				$this->sendJson(array("message"=>"Unable to make directory!","result"=>false));
			}
		}
	}

	public function viewAllMerchantCombos(){
		$this->sendJson($this->Mdl_combo->viewAllMerchantCombos());
	}

	public function getSingleCombo(){
		$this->sendJson($this->Mdl_combo->getSingleCombo($_GET['comboID']));
	}

	public function searchProductByName(){
		$this->sendJson($this->Mdl_combo->searchProductByName($_GET['searchedKey']));
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
