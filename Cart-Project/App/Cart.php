<?php

namespace Eraasoft331\Pms;
use Eraasoft331\Pms\Product;
use Eraasoft331\Pms\CartItems;
class Cart
{
    protected array $items = [];

    private const SESSION_KEY = 'cart_items';

    public function __construct()
    {
        session_start();
        if (isset($_SESSION[self::SESSION_KEY])) {
            $this->loadFromSession($_SESSION[self::SESSION_KEY]);
        }
    }
    private function loadFromSession(array $data)
    {
        foreach ($data as $itemData) {
            $this->items[] = CartItems::fromArray($itemData);
        }
    }
    public function saveToSession()
    {
        $data = [];
        foreach ($this->items as $item) {
            $data[] = $item->toArray();
        }
        $_SESSION[self::SESSION_KEY] = $data ?? [];
    }

    public function addItem(Product $product, int $quantity)
    {
        foreach ($this->items as $item) {
            if ($item->getProduct()->getId() === $product->getId()) {
                $item->setQuantity($item->getQuantity() + $quantity);
                $this->saveToSession();
                return;
            }
        }
        $this->items[] = new CartItems($product, $quantity);
        $this->saveToSession();
    }

    public function removeItem(Product $product)
    {
        for($i = 0; $i < count($this->items); $i++) {
            if ($this->items[$i]->getProduct()->getId() === $product->getId()) {
                unset($this->items[$i]);
                $this->items = array_values($this->items);
                $this->saveToSession();
                return;
            }
        }
    }

    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->items as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }
    public function getItems()
    {
        return $this->items;
    }

    public function clear()
    {
        $this->items = [];
        unset($_SESSION[self::SESSION_KEY]);
    }
}
