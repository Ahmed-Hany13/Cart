<?php

namespace Eraasoft331\Pms;
use Eraasoft331\Pms\Product;


class CartItems
{
    private Product $product;
    private int $quantity;

    public function __construct(Product $product, int $quantity)
    {
        $this->product = $product;
        $this->quantity = $quantity;
    }
    public function getProduct(): Product
    {
        return $this->product;
    }
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity)
    {
        $this->quantity = $quantity;
    }

    public function getSubtotal(): float
    {
        return $this->product->getPrice() * $this->quantity;
    }

    public function toArray(): array
    {
        return [
            "product" => [
                "id" => $this->product->getId(),
                "name" => $this->product->getName(),
                "price" => $this->product->getPrice()
            ],
            "quantity" => $this->quantity,
            "subtotal" => $this->getSubtotal()
            

        ];
    }
    
    public static function fromArray(array $data): CartItems
    {
        $productData = $data['product'];
        $product = new Product($productData['id'], $productData['name'], $productData['price']);
        $quantity = $data['quantity'];
        return new CartItems($product, $quantity);
    }



}

