<?php 
declare(strict_types=1);

require_once __DIR__ . '/Utilisateur.php';

class Gestionnaire extends Utilisateur 
{
    public function getMenu(): array 
    {
        return [
            ['label' => 'Catalogue', 'href' => 'catalogue.php'],
            ['label' => 'Gérer les plantes', 'href' => 'gestion-plants.php'],
            ['label' => 'Commandes', 'href' => 'commandes.php'],
            ['label' => 'Déconnexion', 'href' => '../traitements/logout.php'],
        ];
    }
}