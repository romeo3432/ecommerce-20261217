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
    public function trouver_categorie(int $id): array|false
{
    $q = $this->db->prepare('SELECT * FROM categorie WHERE id = ?');
    $q->execute([$id]);
    return $q->fetch(PDO::FETCH_ASSOC);
}
}