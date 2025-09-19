<?php

namespace App\Repository;

use PDO;

class PathologieRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /* ===========================
       FRONT (site public)
       =========================== */

    // Pour la liste publique (les vues attendent nom/slug/introduction/image)
    public function findAll(): array
    {
        $sql = "SELECT id_pathologie, nom, slug, introduction, image
                FROM pathologies
                ORDER BY nom ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Pour la page détail publique (show)
    public function findBySlug(string $slug): ?array
    {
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

    /** Aliments liés (front) */
    public function findAliments(int $idPathologie, string $statut): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id_aliment,
                    a.nom,
                    a.image,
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
        $stmt->execute(['id' => $idPathologie, 'statut' => $statut]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Recettes liées (front) */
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
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Remèdes liés (front) */
    public function findRemedes(int $idPathologie): array
    {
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

    /** (Optionnel) Aliments + catégories (front) */
    public function findAlimentsAvecCategories(int $idPathologie, string $statut): array
    {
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

    /* ===========================
       ADMIN (alias titre/description)
       =========================== */

    public function findAllForAdmin(): array
    {
        $sql = "SELECT id_pathologie AS id,
                       nom AS titre,
                       slug,
                       introduction AS description,
                       image
                FROM pathologies
                ORDER BY nom ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findBySlugForAdmin(string $slug): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id_pathologie AS id,
                    nom AS titre,
                    slug,
                    introduction AS description,
                    image
             FROM pathologies
             WHERE slug = :slug
             LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // ➕ Créer
    public function insert(array $data): void
    {
        $sql = "INSERT INTO pathologies (nom, slug, introduction, image)
                VALUES (:nom, :slug, :intro, :image)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nom'   => $data['titre'],
            ':slug'  => $data['slug'],
            ':intro' => $data['description'],
            ':image' => $data['image'] ?? null,
        ]);
    }

    // ✏️ Mettre à jour par slug
    public function updateBySlug(string $slug, array $data): void
    {
        $sql = "UPDATE pathologies
                   SET nom = :nom,
                       introduction = :intro,
                       image = :image
                 WHERE slug = :slug";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nom'   => $data['titre'],
            ':intro' => $data['description'],
            ':image' => $data['image'] ?? null,
            ':slug'  => $slug,
        ]);
    }

    // 🗑️ Supprimer par slug
    public function deleteBySlug(string $slug): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM pathologies WHERE slug = ?");
        $stmt->execute([$slug]);
    }

    /* ===========================
       ASSOCIATIONS (admin)
       =========================== */

    // Tous les aliments + lien éventuel pour une pathologie
    public function getAllAlimentsWithLink(int $idPathologie): array
    {
        $sql = "SELECT a.id_aliment,
                       a.nom,
                       a.image,
                       a.description_courte,
                       pa.statut,
                       pa.impact_score,
                       pa.raison
                FROM aliments a
                LEFT JOIN pathologie_aliment pa
                  ON pa.id_aliment = a.id_aliment
                 AND pa.id_pathologie = :idp
                ORDER BY a.nom ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['idp' => $idPathologie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Upsert lien aliment
    public function linkAliment(int $idPathologie, int $idAliment, string $statut, ?int $impact, ?string $raison): void
    {
        $sql = "INSERT INTO pathologie_aliment (id_pathologie, id_aliment, statut, impact_score, raison)
                VALUES (:p, :a, :s, :i, :r)
                ON DUPLICATE KEY UPDATE
                    statut = VALUES(statut),
                    impact_score = VALUES(impact_score),
                    raison = VALUES(raison)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'p' => $idPathologie,
            'a' => $idAliment,
            's' => $statut,
            'i' => $impact,
            'r' => $raison,
        ]);
    }

    public function unlinkAliment(int $idPathologie, int $idAliment): void
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM pathologie_aliment
             WHERE id_pathologie = ? AND id_aliment = ?"
        );
        $stmt->execute([$idPathologie, $idAliment]);
    }

    // Toutes les recettes + bool de lien
    public function getAllRecettesWithLink(int $idPathologie): array
    {
        $sql = "SELECT r.id_recette,
                       r.titre,
                       r.slug,
                       r.description,
                       (pr.id_recette IS NOT NULL) AS linked
                FROM recettes r
                LEFT JOIN pathologie_recette pr
                  ON pr.id_recette = r.id_recette
                 AND pr.id_pathologie = :p
                ORDER BY r.titre ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['p' => $idPathologie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Remplace l’ensemble des liens recettes
    public function replaceRecettesLinks(int $idPathologie, array $recetteIds): void
    {
        $this->pdo->beginTransaction();
        try {
            $del = $this->pdo->prepare("DELETE FROM pathologie_recette WHERE id_pathologie = ?");
            $del->execute([$idPathologie]);

            if (!empty($recetteIds)) {
                $ins = $this->pdo->prepare(
                    "INSERT INTO pathologie_recette (id_pathologie, id_recette) VALUES (?, ?)"
                );
                foreach ($recetteIds as $idRecette) {
                    $ins->execute([$idPathologie, (int)$idRecette]);
                }
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
