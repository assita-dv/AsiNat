<?php

function findCategories(PDO $db): array {
    $sql = "SELECT slug, nom FROM boutique_categories ORDER BY nom";
    return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function findProduits(PDO $db, ?string $slugCat): array {
    $sql = "SELECT titre, description_courte, image, prix, prix_old,
                   categorie, categorie_slug, url_fiche, badge
            FROM boutique_produits";
    $params = [];
    if ($slugCat) {
        $sql .= " WHERE categorie_slug = :slug";
        $params[':slug'] = $slugCat;
    }
    $sql .= " ORDER BY ordre ASC, titre ASC";
    $st = $db->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}
