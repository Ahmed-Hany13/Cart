<?php

use Eraasoft331\Pms\Product;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = (string)$_POST['name'] ;
    $price = (float)$_POST['price'] ;
    $image = $_FILES['image'] ;


    $newProduct = Product::create($pdo, $name, $price, $image);
    

}