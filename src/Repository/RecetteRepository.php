<?php
// src/Repository/PathologieRepository.php
namespace App\Repository;

use PDO;

class PathologieRepository {
    public function __construct(private PDO $pdo) {}

    public function findAll(): array {
        $sql = "SELECT id_pathologie, nom, slug, introduction
                FROM pathologies ORDER BY nom ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
