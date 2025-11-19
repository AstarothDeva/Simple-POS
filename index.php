<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php
        require_once __DIR__ . '/Product.php';

        //Array of Products
        $inventory = [
            $p1 = new Product("Laptop", 20000, "Electronics", 4),
            $p2 = new Product("Ballpen", 30, "School Supplies", 1000),
            $p3 = new Product("Underwear", 200, "Garments", 500),
        ];
        echo "<h2>Available Products</h2></br>";
        //Iterate through products and display info --- gi lista ang tanan nga products naa sa Array, gi call ang displayInfo method
        //nga naa sa Product class or Product.php
        foreach($inventory as $item){
            $item->displayInfo();
            echo "</br>";
        }
        ?>
        </div>
    <div class="container">
        <?php
        //Generate Receipt for a specific product--gi specify ang product nga gusto nimo kuhaon ang receipt
        //Ang scenario is, isa ka costumer ni palit ug duha ka Laptop ug nag hatag siya ug cash nga 25000
        //then gi generate ang receipt gamit ang Receipt class or Receipt.php
        $product = $p1;
        $quantity = 3;
        $cash = 100000;
        require_once __DIR__ . '/Receipt.php';
        $receipt = new Receipt($product->item, $product->getPrice(), $product->getCategories(), $product->stock);
        echo $receipt->generateReceipt($product, $quantity, $cash);
        ?>
        </div>
</body>
</html>