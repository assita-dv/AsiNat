<?php
namespace App\Repository;

use PDO;

class PathologieRepository {
    public function __construct(private PDO $pdo) {}

    public function findAll(): array {
        $sql = "SELECT id_pathologie, nom, slug, introduction, image
                FROM pathologies
                ORDER BY nom ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
