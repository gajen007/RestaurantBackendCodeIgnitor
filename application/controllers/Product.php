<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Product extends CI_Controller {
	public function __construct($config="rest") {
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
		parent::__construct();
		$this->load->model('Mdl_general');
		$this->load->model('Mdl_product');
		$this->load->model('Mdl_order');
		
	}
	
	public function searchProductByName(){
		$this->sendJson($this->Mdl_product->searchProductByName($_GET['searchedKey']));
	}

	public function getProductsOfCategory(){
		$this->sendJson($this->Mdl_product->getProductsOfCategory($_GET['categoryID']));
	}

	public function getAllCategories(){
		$this->sendJson($this->Mdl_product->getAllCategories());
	}
	
	public function getAllProducts(){
		$this->sendJson($this->Mdl_product->getAllProducts());
	}

	public function editProduct(){
		$result=$this->Mdl_product->editProduct($_POST['productID'],$_POST['categoryID'],$_POST['productName'],$_POST['description'],$_POST['unitPrice'],$_POST['measuredBy']);
		if ($result['result']) {
			if (isset($_FILES['fileToUpload'])) {
				$continue=false;
				$message="Default Server Message";
				$upload_path = 'images/productImages/'.$_POST['productID'].'/';
				if (file_exists($upload_path)) {
					if (unlink($this->Mdl_product->getProductImageURL($_POST['productID']))) {
						if (rmdir($upload_path)) {
							$continue=true;
						}
						else{
							$message="Unable to delete the OLD FOLDER";
						}
					}
					else{
						$message="Unable to delete the OLD FILE";
					}
				}
				else{
					$continue=true;
				}
if ($continue) {
	if(mkdir($upload_path, 0777, true)){
		if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
			if ($this->Mdl_product->getProductImageURL($_POST['productID'])!="images/productImages/noProductImage.png") {
					$this->sendJson($this->Mdl_product->addProductImage($_POST['productID'],$upload_path.$_FILES['fileToUpload']['name']));
			}
			else{
				$this->sendJson($this->Mdl_product->addProductImage($_POST['productID'],$upload_path.$_FILES['fileToUpload']['name']));
			}
		} else { $this->sendJson(array("message"=>"Upload Error","result"=>false)); }
	}
	else{
		$this->sendJson(array("message"=>"Permission Denied for Making folder!","result"=>false));
	}
}
else{
	$this->sendJson(array("message"=>$message,"result"=>false));
}
			}
			else{
				$this->sendJson(array("message"=>"Product edited Successfully","result"=>true,"productID"=>$_POST['productID'])); 
			}
		} else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
	}

	public function addProduct(){
		if ($this->input->method()){
			if(!$_FILES) {
				$this->sendJson(array("message"=>"No File Selected","result"=>false));
			}
			else{
				$result=$this->Mdl_product->addProduct($_POST['productName'],$_POST['categoryID'],$_POST['description'],$_POST['unitPrice'],$_POST['measuredBy']);
				if ($result['result']) {
					$upload_path = 'images/productImages/'.$result['productID'].'/';
					if (!file_exists($upload_path)) {
						if(mkdir($upload_path, 0777, true)){
							if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
								$this->sendJson($this->Mdl_product->addProductImage($result['productID'],$upload_path.$_FILES['fileToUpload']['name']));
							}
							else { $this->sendJson(array("message"=>"Unable to move uploaded-file!","result"=>false)); }
						}
						else{
							$this->sendJson(array("message"=>"Unable to make directory!","result"=>false));
						}
					}
					else{
						if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
							$this->sendJson($this->Mdl_product->addProductImage($result['productID'],$upload_path.$_FILES['fileToUpload']['name']));
						}
						else { $this->sendJson(array("message"=>"Unable to move uploaded-file!","result"=>false)); }
					}
				} else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
			}
		} else{ $this->sendJson(array("message"=>"Not a POST method","result"=>false)); }
	}

	public function addNewProductCategory(){
		if ($this->input->method()){
			/*
$this->sendJson(array(
	"POST"=>$_POST,
	"FILES"=>$_FILES,
	"INPUT"=>file_get_contents('php://input'),
	"result"=>false));
*/
			if(empty($_FILES['fileToUpload'])) {
				$this->sendJson(array("message"=>"Please add an Image for this category..!","result"=>false));
			}
			else{
				$result=$this->Mdl_product->addNewProductCategory($_POST['categoryName'],$_POST['description']);
				if ($result['result']) {
					$upload_path = 'images/categoryImages/'.$result['categoryID'].'/';
					if (!file_exists($upload_path)) {
						if (mkdir($upload_path, 0777, true)) {
							if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
								$this->sendJson($this->Mdl_product->addCategoryImage($result['categoryID'],$upload_path.$_FILES['fileToUpload']['name']));
							} else { $this->sendJson(array("message"=>"Upload Error after created new folder","result"=>false)); }
						}
						else{
							$this->sendJson(array("message"=>"Unable to make directory!","result"=>false));
						}
					}
					else{
						if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
							$this->sendJson($this->Mdl_product->addCategoryImage($result['categoryID'],$upload_path.$_FILES['fileToUpload']['name']));
						} else { $this->sendJson(array("message"=>"Upload Error with existing folder","result"=>false)); }
					}
				} else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
			}
		} else{ $this->sendJson(array("message"=>"Not a POST method","result"=>false)); }
	}

	public function getProductImageURL(){
		$this->sendJson($this->Mdl_product->getProductImageURL($_GET['productID']));
	}
	
	public function getCategoryImageURL(){
		$this->sendJson($this->Mdl_product->getCategoryImageURL($_GET['categoryID']));
	}

	public function editCategory(){
		$result=$this->Mdl_product->editCategory($_POST['categoryID'],$_POST['categoryName'],$_POST['description']);
		if ($result['result']) {
			if (isset($_FILES['fileToUpload'])) {
				$continue=false;
				$message="Default Server Message";
				$upload_path = 'images/categoryImages/'.$_POST['categoryID'].'/';
				if (unlink($this->Mdl_product->getCategoryImageURL($_POST['categoryID']))) {
					if (rmdir($upload_path)) {
						$continue=true;
					}
					else{
						$message="Unable to delete the OLD FOLDER";
					}
				}
				else{
					$message="Unable to delete the OLD FILE";
				}
if ($continue) {
	if(mkdir($upload_path, 0777, true)){
		if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
			$this->sendJson($this->Mdl_product->addCategoryImage($_POST['categoryID'],$upload_path.$_FILES['fileToUpload']['name']));
		}
		else { $this->sendJson(array("message"=>"Upload Error","result"=>false)); }
	}
	else{
		$this->sendJson(array("message"=>"Permission Denied for Making folder!","result"=>false));
	}
}
else{
	$this->sendJson(array("message"=>$message,"result"=>false));
}
			}
			else{
				$this->sendJson(array("message"=>"Category edited Successfully","result"=>true,"categoryID"=>$_POST['categoryID'])); 
			}
		} else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
	}

	public function getSingleProductOnly(){
		$this->sendJson($this->Mdl_product->getSingleProductOnly($_GET['productID']));	
	}

	public function getSingleCategory(){
		$this->sendJson($this->Mdl_product->getSingleCategory($_GET['categoryID']));
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
