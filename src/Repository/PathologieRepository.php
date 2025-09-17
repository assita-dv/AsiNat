<?php

namespace App\Repository;

use PDO;

class PathologieRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array {
        $sql = "SELECT id_pathologie, nom, slug, introduction, image
                FROM pathologies
                ORDER BY nom ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findBySlug(string $slug): ?array {
        $stmt = $this->pdo->prepare(
            "SELECT *
             FROM pathologies
             WHERE slug = :slug
             LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Aliments liés */
public function findAliments(int $idPathologie, string $statut): array {
    $stmt = $this->pdo->prepare(
        "SELECT 
            a.id_aliment,
            a.nom,
            a.image,                 -- ✅ IMPORTANT
            a.description_courte,
            pa.statut,
            pa.impact_score,
            pa.raison
         FROM pathologie_aliment pa
         JOIN aliments a ON a.id_aliment = pa.id_aliment
         WHERE pa.id_pathologie = :id
           AND pa.statut = :statut
         ORDER BY a.nom ASC"
    );
    $stmt->execute(['id'=>$idPathologie,'statut'=>$statut]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    /* Remèdes liés */
    public function findRemedes(int $idPathologie): array {
        $stmt = $this->pdo->prepare(
            "SELECT r.id_remede, r.nom, r.description, r.posologie
             FROM pathologie_remede pr
             JOIN remedes r ON r.id_remede = pr.id_remede
             WHERE pr.id_pathologie = :id
             ORDER BY r.nom ASC"
        );
        $stmt->execute(['id' => $idPathologie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } 

    /** Recettes liées */



public function findRecettes(int $idPathologie): array
{
    $stmt = $this->pdo->prepare(
        "SELECT r.id_recette, r.titre, r.slug, r.description, r.etapes
         FROM recettes r
         JOIN pathologie_recette pr
           ON pr.id_recette = r.id_recette
         WHERE pr.id_pathologie = :id
         ORDER BY r.titre ASC"
    );
    $stmt->execute(['id' => $idPathologie]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

    /** Aliments + catégories (optionnel) */
    public function findAlimentsAvecCategories(int $idPathologie, string $statut): array {
        $stmt = $this->pdo->prepare(
            "SELECT a.id_aliment, a.nom,
                    GROUP_CONCAT(c.nom ORDER BY c.nom SEPARATOR ', ') AS categories
             FROM pathologie_aliment pa
             JOIN aliments a ON a.id_aliment = pa.id_aliment
             LEFT JOIN aliment_categorie ac ON ac.id_aliment = a.id_aliment
             LEFT JOIN categories c ON c.id_categorie = ac.id_categorie
             WHERE pa.id_pathologie = :id
               AND pa.statut = :statut
             GROUP BY a.id_aliment, a.nom
             ORDER BY a.nom ASC"
        );
        $stmt->execute(['id' => $idPathologie, 'statut' => $statut]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

