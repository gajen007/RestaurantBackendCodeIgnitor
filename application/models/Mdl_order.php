<?php
if (!defined('BASEPATH'))
exit('No direct script access allowed');

class Mdl_order extends CI_Model {
	public function __construct() {
		parent::__construct();
	}
	
	public function rateOrder($orderID,$rating){
		if ($this->db->query("UPDATE orders SET rating='$rating' WHERE orderID='$orderID'")) {
			return array("message"=>"Thanks for your rating..!","result"=>true);
		}
		else{
			return array("message"=>"Database Error; Failed to rate! Please try again...","result"=>false);
		}
	}
	
	public function markAsSeenByCustomer($orderID){
		if ($this->db->query("SELECT * FROM orders WHERE orderID='$orderID'")->first_row()->notified=="customerUnseen") {
			if ($this->db->query("UPDATE orders SET notified='customerSeen' WHERE orderID='$orderID'")) {
				return array("message"=>"Customer has been notified","result"=>true);
			}
			else{
				return array("message"=>"Database Error! Unable to set prepared-order's tatus as 'seen' by customer!","result"=>false);	
			}		
		}
		else{
			return array("message"=>"Nothing happened","result"=>true);
		}
	}
	
	public function markAsSeenByMerchant($orderID){
		if ($this->db->query("SELECT * FROM orders WHERE orderID='$orderID'")->first_row()->notified=="merchantUnseen") {
			if ($this->db->query("UPDATE orders SET notified='merchantSeen' WHERE orderID='$orderID'")) {
				return array("message"=>"Merchant seen the order","result"=>true);
			}
			else{
				return array("message"=>"Database Error! Unable to set order-status as 'seen' by merchant!","result"=>false);	
			}
		}
		else{
			return array("message"=>"Nothing happened","result"=>true);
		}
	}
	
	public function getOrderNotificationsForCustomer($customerUserName){
		return $this->db->query("SELECT st.name as storeName, o.status, o.orderID FROM orders o JOIN stores st ON st.storeID=o.storeID JOIN customers c ON c.customerID=o.customerID JOIN users u ON u.userID=c.userID WHERE u.userEMail='$customerUserName' AND o.notified='customerUnseen'")->result();
	}
	
	public function getNewOrdersForMerchant($merchantUserName){
		return $this->db->query("SELECT * FROM orders o JOIN stores st ON st.storeID=o.storeID JOIN merchants m ON m.merchantID=st.merchantID JOIN users u ON u.userID=m.userID WHERE u.userEMail='$merchantUserName' AND o.notified='merchantUnseen'")->result();
	}
	
	public function receivedOrder($orderID){
		if ($this->db->query("UPDATE orders SET status='Received' WHERE orderID='$orderID'")) {
			//inform the Merchant as Customer has received the order
			return array("message"=>"Merchant has been informed successfully..!","result"=>true);
		}
		else{
			return array("message"=>"Database Error! Please try again..!","result"=>false);
		}
	}
	
	public function cancelOrder($orderID){
		if ($this->db->query("UPDATE orders SET status='Cancelled' WHERE orderID='$orderID'")) {
			//inform the Merchant as Customer has cancelled the order
			return array("message"=>"Order has been cancelled successfully..!","result"=>true);
		}
		else{
			return array("message"=>"Database Error! Please try again..!","result"=>false);
		}
	}
	
	public function addNewOrder($customerName, $customerPhone, $customerAddress, $customerEmail, $encodedData,$serveType,$serveTime){
		$totalValue=0.00;
		$entriesPro=json_decode($encodedData);
		foreach ($entriesPro as $entry) {
			if ($entry->entryType==="ownPizza"){ $spec=$entry->specification; $totalValue+=floatval($spec->calculatedPrice); }
			else if($entry->entryType==="product"){ $totalValue+=((floatval($entry->unitPrice))*(intval($entry->quantity))); }
			else if($entry->entryType==="combo"){ $totalValue+=((floatval($entry->comboPrice))*(intval($entry->quantity))); }
			else if($entry->entryType==="ownCombo"||$entry->entryType==="ownTacos"){ $totalValue+=(floatval($entry->calculatedPrice)); }
		}

		$dateWithTime=date("Y-m-d")." ".$serveTime;
		if ($this->db->query("INSERT INTO orders (customerName, customerPhone, customerAddress, customerEmail,totalValue,serveType,serveTime) VALUES ('$customerName', '$customerPhone', '$customerAddress', '$customerEmail', '$totalValue','$serveType', '$dateWithTime')")) {
			$insertedOrderID=$this->db->insert_id();
			$entries=json_decode($encodedData);
			foreach ($entries as $entry) {
				if ($entry->entryType==="ownPizza") {
					if ($this->db->query("INSERT INTO orderedProducts (orderid,productID,quantity,customized) 
						VALUES('$insertedOrderID','-1','$entry->quantity','Own Pizza')")){
						$spec=$entry->specification;
						if ($this->db->query("INSERT INTO customizedPizza (orderedProductID,size,crust,cheese,sauce,remarks)
						VALUES ('$insertedOrderID','$spec->selectedSize','$spec->selectedCrust','$spec->selectedCheese','$spec->selectedSauce','$spec->remarks')")) {
							$customizedPizzaEntryID=$this->db->insert_id();
							$ToppingIDs=$spec->selectedToppingIDs;
							foreach ($ToppingIDs as $toppingID) {
								$this->db->query("INSERT INTO chosenToppings (customizedPizzaEntryID,toppingID) VALUES ('$customizedPizzaEntryID','$toppingID')");
							}
						}
					}
				}
				else if($entry->entryType==="product"){
					$this->db->query("INSERT INTO orderedProducts (orderid,productID,quantity,customized) 
					VALUES('$insertedOrderID','$entry->productID','$entry->quantity','$entry->productName')");
				}
				else if($entry->entryType==="combo"){
					$this->db->query("INSERT INTO orderedProducts (orderid,productID,quantity,customized) 
					VALUES('$insertedOrderID','$entry->comboID','$entry->quantity','Combo')");
				}
				else if($entry->entryType==="ownCombo"){
					$customComboUnitPrice=floatval($entry->calculatedPrice)/intval($entry->quantity);
					if ($this->db->query("INSERT INTO combos (comboName,comboPrice,description,addedBy) VALUES ('Customized','$customComboUnitPrice','$entry->remarks','Customer')")) {
						$insertedComboID=$this->db->insert_id();
						$products=$entry->products;
						foreach ($products as $product) {
							$this->db->query("INSERT INTO productsInCombo (comboID,productID,productCount) VALUES ('$insertedComboID','$product->productID','$product->productCount')");
						}
						$this->db->query("INSERT INTO orderedProducts (orderid,productID,quantity,customized) VALUES('$insertedOrderID','$insertedComboID','$entry->quantity','Own Combo')");
					}
				}
				else if($entry->entryType==="ownTacos"){
					$this->db->query("INSERT INTO orderedProducts (orderid,productID,quantity,customized) VALUES('$insertedOrderID','-2','$entry->quantity','Own Tacos')");
					$insertedTacosID=$this->db->insert_id();
					$this->db->query("INSERT INTO customizedTacos (orderedProductID,size,remarks) VALUES ('$insertedTacosID','$entry->size','$entry->remarks')");
					$insertedCustomizedTacosID=$this->db->insert_id();
					$ingredients=$entry->ingredients;
					foreach ($ingredients as $ing) {
						$this->db->query("INSERT INTO tacosIngredients (customizedTacosID,productID,quantity) VALUES('$insertedCustomizedTacosID','$ing->productID','$ing->quantity')");
					}
				}
			}
			return array("message"=>"Order placed successfully!","result"=>true);
		}
		else{ return array("message"=>"Database Error..!","result"=>false); }
	}
	
	public function getOrdersForCustomer($cusEmail){
		return $this->db->query("SELECT 
		o.orderID, 
		o.totalValue, 
		o.createdOn as arrivedAt, 
		o.status, 
		COUNT(op.entryid) as itemsCount 
		FROM orders o 
		INNER JOIN orderedProducts op ON op.orderid=o.orderID
		WHERE o.customerEmail='$cusEmail' GROUP BY o.orderID")->result();
	}
	
	public function getOrdersForMerchant(){
		return $this->db->query("SELECT 
		o.orderID, 
		o.customerName,
		o.customerPhone,
		o.customerAddress,
		o.customerEmail,
		o.totalValue,
		o.serveType,
		DATE_FORMAT(o.serveTime,'%H:%i') as serveTime,
		TIME(o.createdOn) as arrivedAt, 
		o.status, 
		COUNT(op.entryid) as itemsCount
		FROM orders o
		INNER JOIN orderedProducts op ON op.orderid=o.orderID
		GROUP BY o.orderID ORDER BY o.createdOn DESC")->result();
	}

	public function getUnAcceptedOrdersForMerchant(){
		return $this->db->query("SELECT o.orderID FROM orders o WHERE status='New'")->num_rows();
	}

	public function getUpdatesFromOrdersForCustomer(){
		return $this->db->query("SELECT o.orderID FROM orders o WHERE status='Accepted' OR status='Ready'")->num_rows();
	}
	
	public function getOrderForCustomer($orderID){
		return $this->db->query("SELECT 
		o.orderID, 
		o.customerID, 
		o.storeID, 
		o.rating,
		o.feedback,
		p.productID,
		p.productName,
		p.unitPrice,
		p.imageURL,
		p.measuredBy,
		op.quantity,
		op.customizedID,
		pc.brandName,
		pc.price,
		o.totalValue, 
		o.createdOn, 
		o.status as orderStatus, 
		op.remarks, 
		u.username as customerName,
		s.name as storeName,
		cp.entryID as customizedPizzaID,
		cp.size,
		cp.crust,
		cp.cheese,
		cp.sauce,
		cp.remarks as pizzaRemarks,
		ct.entryID as chosenToppingID,
		ct.toppingID,
		ct.presence, 
		t.toppingName,
		t.addedPrice
		FROM orderedProducts op
		LEFT JOIN productscustomized pc ON op.customizedID=pc.customizedID
		JOIN orders o ON o.orderID=op.orderID
		LEFT JOIN products p ON op.productID=p.productID
		LEFT JOIN customizedPizza cp ON op.entryid=cp.orderedProductID
		LEFT JOIN chosenToppings ct ON cp.entryid=ct.customizedPizzaEntryID
		LEFT JOIN toppings t ON ct.toppingID=t.toppingID
		JOIN customers c ON c.customerID=o.customerID 
		JOIN users u ON u.userID=c.userID
		JOIN stores s ON s.storeID=o.storeID
		WHERE op.orderID='$orderID' ORDER BY op.entryid")->result();
	}
	
	public function getSingleOrder($orderID){
		$order=$this->db->query("SELECT 
		o.customerName,
		o.customerPhone,
		o.customerAddress,
		o.customerEmail,
		o.totalValue, 
		o.status 
		FROM orders o 
		WHERE o.orderID='$orderID'")->first_row();
		
		$order->{'listedProducts'}=$this->db->query("SELECT p.productName, p.imageURL, p.description, p.unitPrice, op.quantity, op.customized
			FROM orderedProducts op
			JOIN products p ON p.productID=op.productID
			WHERE op.orderid='$orderID' AND op.productID!='-1' AND op.customized!='Combo' AND op.customized!='Own Combo'
		")->result();
		
		$customizedPizzas=$this->db->query("SELECT cp.entryID, cp.size, cp.crust, cp.cheese, cp.sauce, cp.remarks, op.quantity FROM customizedPizza cp JOIN orderedProducts op ON op.entryid=cp.orderedProductID WHERE op.orderid='$orderID'")->result();
		
		foreach ($customizedPizzas as $cp) {
			$cp->{'toppings'}=$this->db->query("SELECT t.toppingID, t.toppingName, t.addedPrice, t.imageURL FROM toppings t JOIN chosenToppings ct ON ct.toppingID=t.toppingID WHERE ct.customizedPizzaEntryID='$cp->entryID'")->result();
		}
		$order->{'customizedPizzas'}=$customizedPizzas;
		
		$order->{'combos'}=$this->db->query("SELECT c.comboName, c.imageURL, c.description, c.comboPrice, op.quantity, op.customized
			FROM orderedProducts op
			JOIN combos c ON c.comboID=op.productID
			WHERE op.orderid='$orderID' AND op.customized='Combo'
			")->result();
		
		$ownCombos=$this->db->query("SELECT c.comboID, c.description, c.comboPrice, op.quantity, op.customized
		FROM orderedProducts op
		JOIN combos c ON c.comboID=op.productID
		WHERE op.orderid='$orderID' AND op.customized='Own Combo'
		")->result();

		foreach ($ownCombos as $ownCombo) {
			$ownCombo->{'products'}=$this->db->query("SELECT p.productName, p.imageURL, pc.productCount FROM productsInCombo pc JOIN products p ON p.productID=pc.productID WHERE pc.comboID='$ownCombo->comboID'")->result();
		}

		$order->{'ownCombos'}=$ownCombos;

		$ownTacoses=$this->db->query("SELECT ct.entryID, op.quantity, ct.size, ct.remarks FROM customizedTacos ct JOIN orderedProducts op ON op.entryid=ct.orderedProductID WHERE op.orderid='$orderID'")->result();
		foreach ($ownTacoses as $ownTacos) {
			$ownTacos->{'ingredients'}=$this->db->query("SELECT p.productID,p.productName,ti.quantity FROM tacosIngredients ti JOIN products p ON p.productID=ti.productID WHERE ti.customizedTacosID='$ownTacos->entryID'")->result();
		}
		$order->{'ownTacos'}=$ownTacoses;
		return $order;
	}
	
	public function responseOrder($orderID,$action){
		switch ($action) {
			case 'Accepted': $msg="Order Accepted"; break;
			case 'Denied': $msg="Order Denied"; break;
			case 'Ready': $msg="Order is Ready Now..!"; break;
		}
		if ($this->db->query("UPDATE orders SET status='$action' WHERE orderID='$orderID'")) {
			if ($action=="Accepted") {
				return array("message"=>"Done; Please prepare the items as soon as possible!", "result"=>true);
			}
			else if ($action=="Ready") {
				return array("message"=>"Done; A notification has been sent to Customer!", "result"=>true);
			}
			else if ($action=="Received") {
				return array("message"=>"Thanks! The merchant has been notified!", "result"=>true);
			}
			else if ($action=="Decliend") {
				return array("message"=>"Order decliend; Customer has been notified!", "result"=>true);
			}
			else if ($action=="Cancelled") {
				return array("message"=>"Order cancelled; The merchant has been notified!", "result"=>true);
			}
			else{
				return array("message"=>"", "result"=>true);
			}			
		}
		else{
			return array("message"=>"Database Error", "result"=>false);
		}
	}
}