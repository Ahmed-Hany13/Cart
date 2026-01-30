<?php

require_once __DIR__ . "/vendor/autoload.php";
require_once __DIR__ . "/config.php";

use Eraasoft331\Pms\Database;
$pdo = Database::getInstance($config)->getConnection();

$page = $_GET['page'] ?? 'home';

$pageTitle = match ($page) {
    'home' => 'Home',
    'create-product' => 'Create Product',
    'cart' => 'Shopping Cart',
    default => 'Page Not Found',
};

include "views/layouts/header.php";

switch ($page) {
    case "home":
        require "views/home.php";
        break;
    case "create-product":
        require "views/product/create.php";
        break;
    case "store-product":
        require "App/Controllers/ProductController.php";
        break;
    case "cart":
        require "views/cart.php";
        break;
    case "cart-action":
        require "App/Controllers/CartController.php";
        break;
}


