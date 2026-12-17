<?php
namespace App\Models;

use DomainException;
use PDO;

/** Accès à la table intervention : tout le SQL des interventions est ici. */
class CategorieModel
{
    public function __construct(private PDO $db) {}

    public function liste_categories(): array
    {
        $sql = "SELECT * FROM categorie ORDER BY id ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}