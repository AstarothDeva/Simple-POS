<?php
require_once __DIR__ . '/Product.php';

//Receipt class that extends Product class
class Receipt extends Product {
    public static $quantity;
    public static $totalPrice;
    public static $cash;

    //Method to generate receipt
    //Gi generate ang receipt base sa product nga gihatag, quantity nga gipalit, ug cash nga gihatag sa customer na makita didto sa index.php
    public function generateReceipt($product, $quantity, $cash) {
        self::$quantity = $quantity;
        self::$totalPrice = $product->getPrice() * $quantity;

        if($cash < self::$totalPrice){
            echo "Insufficient cash provided.</br>";
        }else{
        echo "<h4>---------- Receipt ----------</h4></br>";
        echo "Item: " . $product->item . "</br>";
        echo "Unit Price: $" . number_format($product->getPrice(), 2) . "</br>";
        echo "Quantity: " . self::$quantity . "</br>";
        echo "Total Price: $" . number_format(self::$totalPrice, 2) . "</br>";
        echo "Cash Given: $" . number_format($cash, 2) . "</br>";
        echo "Change: $" . number_format($cash - self::$totalPrice, 2) . "</br>";
        echo "<h4>---------------------------</h4></br>";
        }
    }
   
}
?>