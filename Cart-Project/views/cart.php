<?php
namespace  Eraasoft331\Pms;
use Eraasoft331\Pms\Cart;
$cart = new Cart();
$items = $cart->getItems();
$total = $cart->getTotal();

?>



<h1 class="mb-4">Shopping Cart</h1>

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th style="width: 150px;">Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($items as $item): ?>
        <tr>
            <td><?= $item->getProduct()->getName() ?></td>
            <td><?= $item->getProduct()->getPrice() ?></td>
            <td class="text-center">
                <div class="d-flex justify-content-center align-items-center gap-2">
                    <a href="" class="btn btn-sm btn-outline-secondary">-</a>
                    <span class="px-2"><?= $item->getQuantity() ?></span>
                    <a href="" class="btn btn-sm btn-outline-secondary">+</a>
                </div>
            </td>
            <td><?= $item->getSubtotal() ?></td>
            <td>
                <a href="index.php?page=cart-action&action=remove&id=<?= $item->getProduct()->getId() ?>" class="btn btn-sm btn-danger">Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" class="text-end"><strong>Total:</strong></td>
            <td colspan="2"><strong><?= $total ?></strong></td>
        </tr>
    </tbody>
</table>
<div class="d-flex justify-content-between">
    <a href="index.php?page=cart-action&action=clear" class="btn btn-outline-danger">Clear Cart</a>
</div>