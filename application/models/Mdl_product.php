<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mdl_product extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	public function switchCategoryForTacos($categoryID){
		if ($this->db->query("SELECT * FROM tacosAdditiveCategories WHERE categoryID='$categoryID'")->num_rows()>=1) {
			if ($this->db->query("DELETE FROM tacosAdditiveCategories WHERE categoryID='$categoryID'")) {
				return array("message"=>"Category removed!","result"=>true);
			}
			else{ return array("message"=>"Database Error!","result"=>false); }
		}
		else{
			if ($this->db->query("INSERT INTO tacosAdditiveCategories (categoryID) VALUES('$categoryID')")) {
				return array("message"=>"Category Added","result"=>true);
			}
			else{ return array("message"=>"Database Error!","result"=>false); }
		}
	}

	public function deriveAdditivesForTacos(){
		return $this->db->query("SELECT c.categoryID,c.categoryName FROM categories c JOIN tacosAdditiveCategories tac ON tac.categoryID=c.categoryID")->result();
	}

	public function deriveDataForTacos(){
		$additives=$this->db->query("SELECT c.categoryName, c.categoryID FROM categories c JOIN tacosAdditiveCategories tac ON tac.categoryID=c.categoryID")->result();
		foreach ($additives as $additive) {
			$additive->{'products'}=$this->db->query("SELECT p.productID,p.productName,p.unitPrice, p.imageURL FROM products p WHERE p.categoryID='$additive->categoryID'")->result();
		}

		return array(
			"sizes"=>$this->db->query("SELECT * FROM tacosSizes")->result(),
			"additives"=>$additives
		);
	}

	public function addCustomProductImage($customID,$imageURL){
		if ($this->db->query("UPDATE customizedProducts SET customImageURL='$imageURL' WHERE customID='$customID'")) {
			return array("message"=>"Customized Product with Image has been added/edited..!","result"=>true,"customID"=>$customID);
		}
		else{
			return array("message"=>"Database Error while updating the Custom Product Image","result"=>false);
		}
	}

	public function addCustomProduct($productID,$description,$unitPrice){
		if ($this->db->query("INSERT INTO customizedProducts (productID,customDescription,customPrice) VALUES ('$productID','$description','$unitPrice')")) {
			$customID=$this->db->query("SELECT customID FROM customizedProducts ORDER BY customID desc")->first_row()->customID;
			return array("customID"=>$customID,"result"=>true);

		}
		else{
			return array("message"=>"Sorry; Database Error while adding custom product!","result"=>false);
		}
	}

	public function getProductImageURL($productID){
		return $this->db->query("SELECT imageURL from products WHERE productID='$productID'")->first_row()->imageURL;
	}

	public function getCategoryImageURL($categoryID){
		return $this->db->query("SELECT imageURL from categories WHERE categoryID='$categoryID'")->first_row()->imageURL;
	}

	public function getToppingImageURL($toppingID){
		return $this->db->query("SELECT imageURL from toppings WHERE toppingID='$toppingID'")->first_row()->imageURL;
	}


	public function getProductPrice($productID){
		return $this->db->query("SELECT unitPrice FROM products WHERE productID='$productID'")->first_row()->unitPrice;
	}

	public function deletePizzaSize($sizeID){
		if ($this->db->query("DELETE FROM pizzaSizes WHERE sizeID='$sizeID'")) {
			return array("message"=>"Deleted..!","result"=>true);
		}
		else{
			return array("message"=>"Sorry; Database Error while adding new size!","result"=>false);
		}
	}

	public function addNewPizzaSize($newSizeName,$newSizeDescription,$newSizePrice){
		if ($this->db->query("INSERT INTO pizzaSizes (sizeName, sizePrice, description) VALUES ('$newSizeName','$newSizePrice','$newSizeDescription')")) {
			return array("message"=>"New Size is added for Pizza!","result"=>true);
		}
		else{
			return array("message"=>"Sorry; Database Error while adding new size!","result"=>false);
		}
	}

	public function deriveSizesForPizza(){
		return $this->db->query("SELECT ps.sizeID, ps.sizeName, ps.sizePrice, ps.description FROM pizzaSizes ps ORDER BY ps.sizePrice")->result();
	}

		public function deleteTacosSize($sizeID){
		if ($this->db->query("DELETE FROM tacosSizes WHERE sizeID='$sizeID'")) {
			return array("message"=>"Deleted..!","result"=>true);
		}
		else{
			return array("message"=>"Sorry; Database Error while adding new size!","result"=>false);
		}
	}

	public function updatePizzaSize($sizeID,$updatedSizeName,$updatedSizeDescription,$updatedSizePrice){
		if ($this->db->query("UPDATE pizzaSizes SET sizeName='$updatedSizeName', sizePrice='$updatedSizePrice', description='$updatedSizeDescription' WHERE sizeID='$sizeID'")) {
			return array("message"=>"Pizza size updated..!","result"=>true);
		}
		else{
			return array("message"=>"Sorry; Database Error while updating size!","result"=>false);
		}
	}

	public function updateTacosSize($sizeID,$updatedSizeName,$updatedSizeDescription,$updatedSizePrice){
		if ($this->db->query("UPDATE tacosSizes SET sizeName='$updatedSizeName', sizePrice='$updatedSizePrice', description='$updatedSizeDescription' WHERE sizeID='$sizeID'")) {
			return array("message"=>"Tacos size updated..!","result"=>true);
		}
		else{
			return array("message"=>"Sorry; Database Error while updating size!","result"=>false);
		}
	}

	public function addNewTacosSize($newSizeName,$newSizeDescription,$newSizePrice){
		if ($this->db->query("INSERT INTO tacosSizes (sizeName, sizePrice, description) VALUES ('$newSizeName','$newSizePrice','$newSizeDescription')")) {
			return array("message"=>"New Size is added for Tacos!","result"=>true);
		}
		else{
			return array("message"=>"Sorry; Database Error while adding new size!","result"=>false);
		}
	}
	public function deriveSizesForTacos(){
		return $this->db->query("SELECT ps.sizeID, ps.sizeName, ps.sizePrice, ps.description FROM tacosSizes ps ORDER BY ps.sizePrice")->result();
	}

	public function deriveCrustsForPizza(){
		return $this->db->query("SELECT p.productID, p.productName, p.unitPrice FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE c.categoryName='Crusts'")->result();
	}

	public function deriveCheesesForPizza(){
		return $this->db->query("SELECT p.productID, p.productName, p.unitPrice FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE c.categoryName='Cheeses'")->result();
	}

	public function deriveSaucesForPizza(){
		return $this->db->query("SELECT p.productID, p.productName, p.unitPrice FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE c.categoryName='Sauces'")->result();
	}

	public function viewAllToppings(){
		return $this->db->query("SELECT t.toppingID, t.toppingName, t.addedPrice, t.imageURL FROM toppings t WHERE t.status='ACTIVE'")->result();
	}
	
	public function addTopping($toppingName,$addedPrice){
		if ($this->db->query("SELECT * from toppings WHERE toppingName='$toppingName'")->num_rows()>0) {
			return array("message"=>"Sorry; This topping is already added..!","result"=>false);
		}
		else{
			if ($this->db->query("INSERT INTO toppings (toppingName,addedPrice,status) VALUES ('$toppingName','$addedPrice','ACTIVE')")) {
				$toppingID=$this->db->query("SELECT * FROM toppings WHERE toppingName='$toppingName' AND addedPrice='$addedPrice'")->first_row()->toppingID;
				return array("result"=>true,'toppingID'=>$toppingID);
			}
			else{
				return array("message"=>"Database Error2; Unable add topping","result"=>false);
			}
		}
	}

	public function addToppingImage($toppingID,$imageURL){
		if ($this->db->query("UPDATE toppings SET imageURL='$imageURL' WHERE toppingID='$toppingID'")) {
			return array("message"=>"Topping with Image has been added/edited..!","result"=>true,"toppingID"=>$toppingID);
		}
		else{
			return array("message"=>"Database Error while updating the Topping Image","result"=>false);
		}
	}

	public function getSingleBrandWithProduct($brandID){
		return $this->db->query("SELECT pc.customizedID, pc.brandName, pc.price, pc.size, pc.imageURL, pc.status, pc.description, p.productName FROM productscustomized pc JOIN products p ON p.productID=pc.productID WHERE pc.customizedID='$brandID'")->first_row();
	}

	public function getImagePathOfTopping($toppingID){
		return $this->db->query("SELECT * FROM toppings WHERE toppingID='$toppingID'")->first_row()->imageURL;
	}

	public function getImagePathOfCategory($categoryID){
		return $this->db->query("SELECT * FROM categories WHERE categoryID='$categoryID'")->first_row()->imageURL;
	}

	public function getImagePathOfProduct($productID){
		return $this->db->query("SELECT * FROM products WHERE productID='$productID'")->first_row()->imageURL;
	}

	public function storesWhereToppingAvailable($toppingID){
		return $this->db->query("SELECT st.name as storeName, st.storeID FROM toppingsInStores ts JOIN stores st ON st.storeID=ts.storeID WHERE ts.toppingID='$toppingID' AND ts.availability='1' ORDER BY st.name")->result();
	}
	
	public function getProductsOfCategory($categoryID){
		return $this->db->query("SELECT c.categoryName, p.productID, p.productName, p.unitPrice, p.measuredBy, p.imageURL, p.status, p.categoryID FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE p.categoryID='$categoryID' ORDER BY p.productName")->result();
	}

	public function getAllProducts(){
		return $this->db->query("SELECT * FROM products WHERE status='ACTIVE' ORDER BY productName")->result();
	}

	public function editCategory($categoryID,$categoryName,$description,$categoryStatus,$roleInCombo){
		if ($this->db->query("UPDATE categories SET categoryName='$categoryName',description='$description',status='$categoryStatus', roleInCombo='$roleInCombo' WHERE categoryID='$categoryID'")) {
			return array("result"=>true,'categoryID'=>$categoryID);
		}
		else{
			return array("message"=>"Database Error; Unable edit Category","result"=>false);
		}
	}

	public function editProduct($productID,$categoryID,$productName,$description,$unitPrice,$productStatus,$measuredBy,$encodedCustomization){
		if ($this->db->query("UPDATE products SET productName='$productName',categoryID='$categoryID',status='$productStatus',description='$description',unitPrice='$unitPrice',measuredBy='$measuredBy' WHERE productID='$productID'")) {
			$customizedProducts=json_decode($encodedCustomization);
			if (count($customizedProducts)>0) {
				if($this->db->query("DELETE FROM customizedProducts WHERE productID='$productID'")){
					foreach ($customizedProducts as $customProduct) {
						$this->db->query("INSERT INTO customizedProducts (productID,customDescription,customPrice) VALUES ('$productID','$customProduct->customDescription','$customProduct->customPrice')");
					}
				}
			}
			return array("result"=>true,'productID'=>$productID);
		}
		else{
			return array("message"=>"Database Error; Unable edit Product","result"=>false);
		}
	}

	public function editTopping($toppingID,$toppingName,$addedPrice){
		if ($this->db->query("UPDATE toppings SET toppingName='$toppingName',addedPrice='$addedPrice', status='ACTIVE' WHERE toppingID='$toppingID'")) {
			return array("result"=>true,"message"=>"Topping with Image has been added/edited..!","toppingID"=>$toppingID);
		}
		else{
			return array("message"=>"Database Error; Unable edit Topping","result"=>false);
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

	public function getAllCategoriesForMerchant(){
		return $this->db->query("SELECT c.categoryID, c.categoryName, c.imageURL, c.status FROM categories c ORDER BY c.categoryID")->result();
	}

	public function getAllCategoriesForCustomer(){
		return $this->db->query("SELECT c.categoryID, c.categoryName, c.imageURL, c.status, COUNT(p.productID) as productsCount FROM categories c INNER JOIN products p ON p.categoryID=c.categoryID WHERE c.status='ACTIVE' GROUP BY c.categoryID ORDER BY productsCount DESC")->result();
	}

	public function viewAllProducts(){
		return $this->db->query("SELECT p.productID, p.productName, p.unitPrice, p.measuredBy, p.imageURL, p.status FROM products p ORDER BY p.status")->result();
	}

	public function viewAllProductsForCustomer(){
		$products=$this->db->query("SELECT p.productID, p.productName, p.unitPrice, p.measuredBy, p.imageURL, c.categoryID, c.categoryName FROM products p JOIN categories c ON c.categoryID=p.categoryID WHERE p.status='ACTIVE'")->result();
		foreach ($products as $product) {
			$product->{'customizedProducts'}=$this->db->query("SELECT * FROM customizedProducts WHERE productID='$product->productID'")->result();
		}
		return $products;
	}

	public function getSingleTopping($toppingID){
		return $this->db->query("SELECT t.toppingID, t.toppingName, t.addedPrice, t.imageURL FROM toppings t WHERE t.toppingID='$toppingID'")->first_row();
	}
	
	public function getSingleProductOnly($productID){
		$product=$this->db->query("SELECT p.productID, p.productName, p.unitPrice, p.measuredBy, p.imageURL, p.description, p.categoryID, p.status FROM products p WHERE p.productID='$productID'")->first_row();
		$product->{'customizedProducts'}=$this->db->query("SELECT * FROM customizedProducts WHERE productID='$productID'")->result();
		return $product;
	}

	public function getSingleCategory($categoryID){
		return $this->db->query("SELECT c.categoryID, c.categoryName, c.imageURL, c.description, c.status, c.roleInCombo, (SELECT COUNT(*) from products p WHERE p.categoryID=c.categoryID) AS productsCount FROM categories c WHERE c.categoryID='$categoryID'")->first_row();
	}

	public function viewAllAvailableProducts(){
		return $this->db->query("SELECT * FROM products WHERE status='ACTIVE' ORDER BY productName")->result();	
	}
}