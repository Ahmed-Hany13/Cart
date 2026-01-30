<?php

namespace Eraasoft331\Pms;

use Eraasoft331\Pms\Traits\ManageFile;
use \PDO;

class Product
{
    private int $id;
    private string $name;
    private float $price;
    private  ?string $image ;

    public function __construct(int $id, string $name, float $price, $image = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->image = $image;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getImage()  : ?string
    {
        return $this->image;
    }
    public static function create(PDO $pdo, string $name, float $price, $image=null): ?Product
    {   
        $imageName = null ;
        if($image && is_array($image)){
        $imageName = ManageFile::uploadFile($image ,"products");

        }
            
        $stmt = $pdo->prepare("INSERT INTO products (name, price ,image) VALUES (?, ?, ?)");
        $success = $stmt->execute([
            $name,
            $price,
            $imageName
        ]);
        if ($success) {
            $id = (int)$pdo->lastInsertId();
            return new self($id, $name, $price);
        }
        return null;
    }
    public static function getAll(PDO $pdo): array
    {
        $stmt = $pdo->query("SELECT * FROM products");
        $products = [];
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $products[] = new self(
                (int)$row['id'],
                (string)$row['name'],
                (float)$row['price'],
                $row['image'] ?? null
            );
        }
        return $products;
    }
    public static function getById(PDO $pdo, int $id): ?Product
    {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new self(
                (int)$row['id'],
                (string)$row['name'],
                (float)$row['price'],
                $row['image'] ?? null
            );
        }
        return null;
    }
    
    
}
