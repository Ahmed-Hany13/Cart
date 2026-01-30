<?php

namespace Eraasoft331\Pms;
use Eraasoft331\Pms\Product;
use Eraasoft331\Pms\Cart;


class CartController
{
    public static function handleAddToCart($pdo)
    {
        $cart = new Cart();
        $action = $_GET['action'] ?? null;

        switch ($action) {
            case 'add':
                if($_SERVER['REQUEST_METHOD'] == "POST"){
                    $productID = (int) $_POST['product_id'] ?? null;
                    $product = Product::getById($pdo, $productID);
                    if ($product) {
                        $cart->addItem($product, 1);
                    }
                }
                break;
            case 'remove':
                $productID = (int) $_GET['id'] ?? null;
                $product = Product::getById($pdo, $productID);
                if ($product) {
                    $cart->removeItem($product);
                }
                break;
            case 'clear':
                $cart->clear();
                break;

        }
        header("Location: index.php?page=cart");
        exit;
    }
}

CartController::handleAddToCart($pdo);