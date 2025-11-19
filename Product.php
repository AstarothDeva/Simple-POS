<?php
class Product{
    //Properties of the Product class
    public $item;
    private $price;
    protected $category;
    public $stock;

    //Constructor to initialize the properties--called when creating an object
    public function __construct($item, $price, $category, $stock){
        $this->item = $item;
        $this->price = $price;
        $this->category = $category;
        $this->stock = $stock;
    }

    //Getter method to access private price property--Gamiton tungod kay naka private ang price
    //if wala ni siya, di ma access ang price property gikan sa gawas sa class
    public function getPrice(){
    return $this->price;
    }

    //Getter method to access protected category property --Gamiton tungod kay naka protected ang category
    //if wala ni siya, di ma access ang category property gikan sa gawas sa class or sa mga dili anak nga class
    public function getCategories(){
    return $this->category;
    }

    //Method to display product information
    //Tawagon ra dayon ni sya didto sa index, para ma display ang info sa product
    public function displayInfo(){
        echo "Product: ".$this->item. " <br>";
        echo "Price: $". $this->price. " <br>";
        echo "Category: ".$this->category." <br>";
        echo "Quantity: ".$this->stock." <br>";
    }
}
?>
