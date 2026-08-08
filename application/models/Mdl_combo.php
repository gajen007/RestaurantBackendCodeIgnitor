<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_combo extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	public function getCategoriesForOwnCombo(){
		$products=$this->db->query("SELECT p.productID, p.productName, p.unitPrice, p.imageURL, c.categoryID, c.categoryName, c.roleInCombo FROM categories c JOIN products p ON p.categoryID=c.categoryID WHERE c.roleInCombo!='none' ORDER BY c.roleInCombo")->result();
		foreach ($products as $product) {
			$product->{'customizedProducts'}=$this->db->query("SELECT * FROM customizedProducts WHERE productID='$product->productID'")->result();
		}
		return $products;
	}

	public function getComboImageURL($comboID){
		return $this->db->query("SELECT imageURL from combos WHERE comboID='$comboID'")->first_row()->imageURL;
	}

	public function getSingleCombo($comboID){
		$combo=$this->db->query("SELECT * FROM combos WHERE comboID='$comboID'")->first_row();
		$combo->{'products'}=$this->db->query("SELECT 
		p.productID,
		p.productName,
		p.unitPrice,
		p.measuredBy,
		p.imageURL,
		p.status,
		p.categoryID,
		p.description,
		c.categoryName,
		pc.productCount
		FROM products p 
		JOIN productsInCombo pc ON pc.productID=p.productID 
		JOIN categories c ON c.categoryID=p.categoryID
		WHERE pc.comboID='$comboID'")->result();
		return $combo;
	}

	public function editCombo($comboID, $comboName, $description, $comboPrice, $encodedProducts){
		$products=json_decode($encodedProducts);
		if ($this->db->query("UPDATE combos SET comboName='$comboName',comboPrice='$comboPrice',description='$description' WHERE comboID='$comboID'")) {
			$this->db->query("DELETE FROM productsInCombo WHERE comboID='$comboID'");
			foreach ($products as $product) {
				$this->db->query("INSERT INTO productsInCombo (comboID,productID,productCount) VALUES ('$comboID','$product->productID','$product->productCount')");
			}
			return array("result"=>true);
		}
		else{
			return array("message"=>"Database Error! Failed to add Combo!","result"=>false);
		}
	}

	public function addComboImage($comboID,$imageURL){
		if ($this->db->query("UPDATE combos SET imageURL='$imageURL' WHERE comboID='$comboID'")) {
			return array("message"=>"Combo with Image has been added/edited..!","comboID"=>$comboID,"result"=>true);
		}
		else{
			return array("message"=>"Database Error while updating the Combo Image","result"=>false);
		}
	}

	public function addCombo($comboName, $description, $comboPrice, $encodedProducts){
		$products=json_decode($encodedProducts);
		if ($this->db->query("INSERT INTO combos (comboName,comboPrice,description) VALUES ('$comboName','$comboPrice','$description')")) {
			$insertedComboID=$this->db->insert_id();
			foreach ($products as $product) {
				$this->db->query("INSERT INTO productsInCombo (comboID,productID,productCount) VALUES ('$insertedComboID','$product->productID','$product->productCount')");
			}
			return array("comboID"=>$insertedComboID,"result"=>true);
		}
		else{
			return array("message"=>"Database Error! Failed to add Combo!","result"=>false);
		}
	}

	public function searchProductByName($productName){
		return $this->db->query("SELECT
		p.productID, p.productName, p.imageURL, p.unitPrice, c.categoryName
		FROM products p
		JOIN categories c ON c.categoryID=p.categoryID
		WHERE p.productName LIKE '$productName%'")->result();
	}

	public function viewAllMerchantCombos(){
		$combos=$this->db->query("SELECT c.comboID, c.comboName, c.comboPrice, c.imageURL, c.description FROM combos c WHERE c.addedBy='Owner'")->result();
		foreach ($combos as $combo) {
			$combo->{'products'}=$this->db->query("SELECT 
			p.productID,
			p.productName,
			p.unitPrice,
			p.measuredBy,
			p.imageURL,
			p.status,
			p.categoryID,
			p.description,
			c.categoryName,
			pc.productCount
			FROM products p 
			JOIN productsInCombo pc ON pc.productID=p.productID 
			JOIN categories c ON c.categoryID=p.categoryID
			WHERE pc.comboID='$combo->comboID'")->result();
		}
		return $combos;
	}

}