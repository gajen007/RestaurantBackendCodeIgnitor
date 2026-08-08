<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Product extends CI_Controller {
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

	public function switchCategoryForTacos(){
		$this->sendJson($this->Mdl_product->switchCategoryForTacos($_POST['categoryID']));
	}

	public function deriveAdditivesForTacos(){
		$this->sendJson($this->Mdl_product->deriveAdditivesForTacos());
	}

	public function deriveDataForTacos(){
		$this->sendJson($this->Mdl_product->deriveDataForTacos());
	}

	public function addCustomProduct(){
		if ($this->input->method()){
			if(!$_FILES) {
				$this->sendJson(array("message"=>"Product MUST have an image..!","result"=>false));
			}
			else{
				$result=$this->Mdl_product->addCustomProduct($_POST['productID'],$_POST['description'],$_POST['unitPrice']);
				if ($result['result']) {
					$upload_path = 'images/customProductsImages/'.$result['customID'].'/';
					if (!file_exists($upload_path)) {
						if (mkdir($upload_path, 0777, true)) {
							if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
								$this->sendJson($this->Mdl_product->addCustomProductImage($result['customID'],$upload_path.$_FILES['fileToUpload']['name']));
							} else { $this->sendJson(array("message"=>"Upload Error after created new directory","result"=>false)); }
						}
						else{
							$this->sendJson(array("message"=>"Unable to create new directory!","result"=>false));
						}
					}
					else{
						if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
							$this->sendJson($this->Mdl_product->addCustomProductImage($result['customID'],$upload_path.$_FILES['fileToUpload']['name']));
						} else { $this->sendJson(array("message"=>"Upload Error after tried with existing directory","result"=>false)); }
					}

				} else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
			}
		} else{ $this->sendJson(array("message"=>"Not a POST method","result"=>false)); }
	}
	
	public function getCategoriesForOwnCombo(){
		$this->sendJson($this->Mdl_combo->getCategoriesForOwnCombo());
	}

	public function getProductPrice(){
		$this->sendJson($this->Mdl_product->getProductPrice($_GET['productID']));
	}

	public function deletePizzaSize(){
		$this->sendJson($this->Mdl_product->deletePizzaSize($_POST['sizeID']));
	}

	public function addNewPizzaSize(){
		$this->sendJson($this->Mdl_product->addNewPizzaSize($_POST['newSizeName'],$_POST['newSizeDescription'],$_POST['newSizePrice']));
	}

	public function updatePizzaSize(){
		$this->sendJson($this->Mdl_product->updatePizzaSize($_POST['sizeID'],$_POST['updatedSizeName'],$_POST['updatedSizeDescription'],$_POST['updatedSizePrice']));
	}


	public function deriveSizesForPizza(){
		$this->sendJson($this->Mdl_product->deriveSizesForPizza());
	}

	public function deriveCrustsForPizza(){
		$this->sendJson($this->Mdl_product->deriveCrustsForPizza());
	}

	public function deriveCheesesForPizza(){
		$this->sendJson($this->Mdl_product->deriveCheesesForPizza());
	}

	public function deriveSaucesForPizza(){
		$this->sendJson($this->Mdl_product->deriveSaucesForPizza());
	}

	public function deleteTacosSize(){
		$this->sendJson($this->Mdl_product->deleteTacosSize($_POST['sizeID']));
	}

	public function addNewTacosSize(){
		$this->sendJson($this->Mdl_product->addNewTacosSize($_POST['newSizeName'],$_POST['newSizeDescription'],$_POST['newSizePrice']));
	}

	public function updateTacosSize(){
		$this->sendJson($this->Mdl_product->updateTacosSize($_POST['sizeID'],$_POST['updatedSizeName'],$_POST['updatedSizeDescription'],$_POST['updatedSizePrice']));
	}

	public function deriveSizesForTacos(){
		$this->sendJson($this->Mdl_product->deriveSizesForTacos());
	}

	public function viewAllToppings(){
		$this->sendJson($this->Mdl_product->viewAllToppings());
	}

	public function addTopping(){
		if ($this->input->method()){
			if(!$_FILES) {
				$this->sendJson(array("message"=>"Topping MUST have image..!","result"=>false));
			}
			else{
				$result=$this->Mdl_product->addTopping($_POST['toppingName'],$_POST['addedValue']);
				if ($result['result']) {
					$upload_path = 'images/toppingImages/'.$result['toppingID'].'/';
					if (!file_exists($upload_path)) { 
						if (mkdir($upload_path, 0777, true)) {
							if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
								$this->sendJson($this->Mdl_product->addToppingImage($result['toppingID'],$upload_path.$_FILES['fileToUpload']['name']));
							} else { $this->sendJson(array("message"=>"Upload Error after created new directory","result"=>false)); }
						}
						else{
							$this->sendJson(array("message"=>"Unable to create new directory!","result"=>false));
						}
					}
					else{
						if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'],$upload_path.$_FILES['fileToUpload']['name'])) {
							$this->sendJson($this->Mdl_product->addToppingImage($result['toppingID'],$upload_path.$_FILES['fileToUpload']['name']));
						} else { $this->sendJson(array("message"=>"Upload Error after tried with existing directory","result"=>false)); }
					}

				} else{ $this->sendJson(array("message"=>$result['message'],"result"=>false)); }
			}
		} else{ $this->sendJson(array("message"=>"Not a POST method","result"=>false)); }
	}


	public function getProductsOfCategory(){
		$this->sendJson($this->Mdl_product->getProductsOfCategory($_GET['categoryID']));
	}

	public function getAllCategoriesForMerchant(){
		$this->sendJson($this->Mdl_product->getAllCategoriesForMerchant());
	}
	
	public function getAllCategoriesForCustomer(){
		$this->sendJson($this->Mdl_product->getAllCategoriesForCustomer());
	}
	
	public function getAllProducts(){
		$this->sendJson($this->Mdl_product->getAllProducts());
	}

	public function viewAllProducts(){
		$this->sendJson($this->Mdl_product->viewAllProducts());
	}

	public function viewAllProductsForCustomer(){
		$this->sendJson($this->Mdl_product->viewAllProductsForCustomer());
	}

	public function editProduct(){
		$result=$this->Mdl_product->editProduct($_POST['productID'],$_POST['categoryID'],$_POST['productName'],$_POST['description'],$_POST['unitPrice'],$_POST['productStatus'],$_POST['measuredBy'],$_POST['customization']);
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
			if ($this->Mdl_product->getImagePathOfProduct($_POST['productID'])!="images/productImages/noProductImage.png") {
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

	public function editTopping(){
		$result=$this->Mdl_product->editTopping($_POST['toppingID'],$_POST['toppingName'],$_POST['addedPrice']);
		if (isset($_FILES['fileToUpload'])) {
			$continue=false;
			$message="Default Server Message";
			$upload_path = 'images/toppingImages/'.$_POST['toppingID'].'/';
			if (unlink($this->Mdl_product->getImagePathOfTopping($_POST['toppingID']))) {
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
			$this->sendJson($this->Mdl_product->addToppingImage($_POST['toppingID'],$upload_path.$_FILES['fileToUpload']['name']));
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
			$this->sendJson(array("message"=>$result['message'],"result"=>false,"toppingID"=>$_POST['toppingID']));
		}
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
			if(!$_FILES) {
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

	public function getToppingImageURL(){
		$this->sendJson($this->Mdl_product->getToppingImageURL($_GET['toppingID']));
	}

	public function editCategory(){
		$result=$this->Mdl_product->editCategory($_POST['categoryID'],$_POST['categoryName'],$_POST['description'],$_POST['categoryStatus'],$_POST['roleInCombo']);
		if ($result['result']) {
			if (isset($_FILES['fileToUpload'])) {
				$continue=false;
				$message="Default Server Message";
				$upload_path = 'images/categoryImages/'.$_POST['categoryID'].'/';
				if (unlink($this->Mdl_product->getImagePathOfCategory($_POST['categoryID']))) {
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

	public function getSingleTopping(){
		$this->sendJson($this->Mdl_product->getSingleTopping($_GET['toppingID']));	
	}

	public function getSingleCategory(){
		$this->sendJson($this->Mdl_product->getSingleCategory($_GET['categoryID']));
	}

	private function sendJson($data) {
		$this->output->set_header('Content-Type: application/json; charset=utf-8')->set_output(json_encode($data));
	}
}
