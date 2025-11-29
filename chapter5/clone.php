<?php 
class Product {
    public $color;

    public function __construct()
    {
        echo "Product was created <br/>";
    }

    public function __clone()
    {
         echo "Product was duplicated <br/>";
    }
}

$tshirt1 = new Product;
$tshirt1->color = "Blue";
echo "Color: {$tshirt1->color} <br/>";

$tshirt2 = clone $tshirt1;
echo "Color: {$tshirt2->color} <br/>";
$tshirt2->color = "Red";

echo "Color: {$tshirt1->color} <br/>";
echo "Color: {$tshirt2->color} <br/>";
