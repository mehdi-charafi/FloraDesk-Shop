<?php 
declare(strict_types=1);

require_once __DIR__ . '/Utilisateur.php'; 

class Client extends Utilisateur 
{
    private string $city;
    private string $phone;

    public function __construct(int $id, string $name, string $email, string $city, string $phone)
    {
        parent::__construct($id, $name, $email);
        $this->city = trim($city);
        $this->phone = trim($phone);
    }

    public function getCity(): string 
    {
        return $this->city;
    }

    public function getPhone(): string 
    {
        return $this->city;
    }

    public function getMenu(): array 
    {
        return [
            ['label' => 'Catalogue', 'href' => 'catalogue'],
            ['label' => 'Mes commandes', 'href' => 'mes-commandes.php'],
            ['label' => 'Deconnextion', 'href' => '../traitements/logout.php'],
        ];
    }
}