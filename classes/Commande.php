<?php 
declare(strict_types=1);

class Commande 
{
    private int $id;
    private string $status;
    private int $customerId;

    public function __construct(int $id, string $status, int $customerId)
    {
        $this->id = $id;
        $this->status = trim($status);
        $this->customerId = $customerId;
    }

    public function getId(): int 
    {
        return $this->id;
    }

    public function getStatus(): string 
    {
        return $this->status;
    }

    public function getCustomerId(): int 
    {
        return $this->customerId;
    }
}