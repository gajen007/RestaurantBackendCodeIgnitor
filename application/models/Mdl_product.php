<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_product extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	public function searchProductByName($productName){
		return $this->db->query("SELECT
		p.productID, p.productName, p.imageURL, p.unitPrice, p.description, c.categoryName
		FROM products p
		JOIN categories c ON c.categoryID=p.categoryID
		WHERE p.productName LIKE '%$productName%'")->result();
	}

	public function getProductImageURL($productID){
		return $this->db->query("SELECT imageURL from products WHERE productID='$productID'")->first_row()->imageURL;
	}

	public function getCategoryImageURL($categoryID){
		return $this->db->query("SELECT imageURL from categories WHERE categoryID='$categoryID'")->first_row()->imageURL;
	}

	public function getProductsOfCategory($categoryID){
		return $this->db->query("SELECT c.categoryName, p.productID, p.productName, p.unitPrice, p.measuredBy, p.imageURL, p.status, p.categoryID, p.description FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE p.categoryID='$categoryID' ORDER BY p.productName")->result();
	}

	public function getAllProducts(){
		return $this->db->query("SELECT p.productID, p.productName, p.imageURL, p.description, p.unitPrice, p.measuredBy, c.categoryName FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE p.status='ACTIVE' ORDER BY p.productName")->result();
	}

	public function editCategory($categoryID,$categoryName,$description){
		if ($this->db->query("UPDATE categories SET categoryName='$categoryName',description='$description' WHERE categoryID='$categoryID'")) {
			return array("result"=>true,'categoryID'=>$categoryID);
		}
		else{
			return array("message"=>"Database Error; Unable edit Category","result"=>false);
		}
	}

	public function editProduct($productID,$categoryID,$productName,$description,$unitPrice,$measuredBy){
		if ($this->db->query("UPDATE products SET productName='$productName',categoryID='$categoryID',description='$description',unitPrice='$unitPrice',measuredBy='$measuredBy' WHERE productID='$productID'")) {
			return array("result"=>true,'productID'=>$productID);
		}
		else{
			return array("message"=>"Database Error; Unable edit Product","result"=>false);
		}
	}

	public function addProduct($productName,$categoryID,$description,$unitPrice,$measuredBy){
		if ($this->db->query("SELECT * from products WHERE productName='$productName' AND categoryID='$categoryID'")->num_rows()>0) {
			return array("message"=>"Sorry; This Product is already added..!","result"=>false);
		}
		else{
			if ($this->db->query("INSERT INTO products (productName,categoryID,description,unitPrice,measuredBy,status) VALUES ('$productName','$categoryID','$description','$unitPrice','$measuredBy','ACTIVE')")) {
				$productID=$this->db->query("SELECT * FROM products WHERE productName='$productName' AND unitPrice='$unitPrice' AND measuredBy='$measuredBy'")->first_row()->productID;
				return array("result"=>true,'productID'=>$productID);
			}
			else{
				return array("message"=>"Database Error2; Unable add Product","result"=>false);
			}
		}
	}
	
	public function addProductImage($productID,$imageURL){
		if ($this->db->query("UPDATE products SET imageURL='$imageURL' WHERE productID='$productID'")) {
			return array("message"=>"Product with Image has been added/edited..!","productID"=>$productID,"result"=>true);
		}
		else{
			return array("message"=>"Database Error while updating the Product Image","result"=>false);
		}
	}

	public function addNewProductCategory($categoryName,$description){
		if ($this->db->query("SELECT * from categories WHERE categoryName='$categoryName'")->num_rows()>0) {
			return array("message"=>"Sorry; This Category is already added..!","result"=>false);
		}
		else{
			if ($this->db->query("INSERT INTO categories (categoryName,description) VALUES ('$categoryName','$description')")) {
				$categoryID=$this->db->query("SELECT * FROM categories WHERE categoryName='$categoryName'")->first_row()->categoryID;
				return array("result"=>true,"categoryID"=>$categoryID);
			}
			else{
				return array("message"=>"Database Error1; Unable add Product","result"=>false);
			}
		}
	}
	
	public function addCategoryImage($categoryID,$imageURL){
		if ($this->db->query("UPDATE categories SET imageURL='$imageURL' WHERE categoryID='$categoryID'")) {
			return array("message"=>"Category with Image has been added/edited..!","result"=>true,"categoryID"=>$categoryID);
		}
		else{
			return array("message"=>"Database Error while updating the Category Image","result"=>false);
		}
	}

	public function getAllCategories(){
		return $this->db->query("SELECT c.categoryID, c.categoryName, c.imageURL, c.description, c.status FROM categories c ORDER BY c.categoryID")->result();
	}

	public function getSingleProductOnly($productID){
		return $this->db->query("SELECT p.productID, p.productName, p.unitPrice, p.measuredBy, p.imageURL, p.description, p.categoryID, p.status FROM products p WHERE p.productID='$productID'")->first_row();
	}

	public function getSingleCategory($categoryID){
		return $this->db->query("SELECT c.categoryID, c.categoryName, c.imageURL, c.description, c.status, (SELECT COUNT(*) from products p WHERE p.categoryID=c.categoryID) AS productsCount FROM categories c WHERE c.categoryID='$categoryID'")->first_row();
	}
}