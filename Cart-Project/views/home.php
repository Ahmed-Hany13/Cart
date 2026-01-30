<?php 
use Eraasoft331\Pms\Product; 

$products = Product::getAll($pdo);

?>


<h1 class="mb-4">Product List</h1>
<div class="row g-4">
    <?php foreach($products as $product): ?>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?= $product->getName() ?></h5>
                <p class="card-text">Price: <strong>$<?= $product->getPrice() ?></strong></p>
                <form method="POST" action="index.php?page=cart-action&action=add">
                    <input type="hidden" name="product_id" value="<?= $product->getId() ?>">
                    <button type="submit" class="btn btn-primary mt-3 w-100">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

