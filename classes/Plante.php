<?php 
declare(strict_types=1);

class Plante
{
    private int $id;
    private string $name;
    private float $sellingPrice;
    private int $stock;

    public function __construct(int $id, string $name, float $sellingPrice, int $stock)
    {
        $this->id = $id;
        $this->name = trim($name);
        $this->sellingPrice = $sellingPrice;
        $this->stock = max(0, $stock);
    }

    public function getId(): int 
    {
        return $this->id;
    }

    public function getName(): string 
    {
        return $this->name;
    }

    public function getSellingPrice(): float 
    {
        return $this->selling_price;
    }

    public function getStock(): int 
    {
        return $this->stock;
    }
}