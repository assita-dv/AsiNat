<?php
// src/Controller/BoutiqueController.php
namespace App\Controller;

use PDO;

class BoutiqueController
{
    public function __construct(private PDO $pdo) {}

    public function index(): void
    {
        // Catégories (exemple) — remplace par ton service/SQL si tu veux
        $categories = [
            ['slug' => '',            'nom' => 'Toutes'],
            ['slug' => 'infusions',   'nom' => 'Infusions'],
            ['slug' => 'epices',      'nom' => 'Épices et superaliments'],
            ['slug' => 'ebooks',      'nom' => 'Livres électroniques'],
        ];

        // Filtre catégorie via ?categorie=
        $slug = $_GET['categorie'] ?? '';

        // Produits (exemple) — à remplacer par ta requête SQL
        $all = [
            [
                'titre' => "Infusion détente nuit",
                'categorie' => 'Infusions',
                'slug_cat' => 'infusions',
                'description_courte' => 'Tilleul, camomille, verveine — rituel relaxant du soir.',
                'prix' => 8.90,
                'image' => 'assets/images/infusions-B.jpg',
                'badge' => '',
                'url_fiche' => '#'
            ],
            [
                'titre' => "Curcuma (poudre premium)",
                'categorie' => 'Épices et superaliments',
                'slug_cat' => 'epices',
                'description_courte' => 'Curcuminoïdes élevées, idéales anti-inflammatoires (avec poivre noir).',
                'prix' => 6.50,
                'image' => 'assets/images/curcuma-B.jpg',
                'badge' => 'Sale',
                'url_fiche' => '#'
            ],
            [
                'titre' => "Graines de lin moulues",
                'categorie' => 'Épices et superaliments',
                'slug_cat' => 'epices',
                'description_courte' => 'Fibres + oméga-3, parfait pour transit et peau.',
                'prix' => 5.20,
                'image' => 'assets/images/grains-lin-B.jpg',
                'badge' => '',
                'url_fiche' => '#'
            ],
            [
                'titre' => "E-book Recettes par pathologie",
                'categorie' => 'Livres électroniques',
                'slug_cat' => 'ebooks',
                'description_courte' => 'Sélection de recettes adaptées (diabète, HTA, etc.).',
                'prix' => 9.90,
                'image' => 'assets/images/ebook-B.jpg',
                'badge' => '',
                'url_fiche' => '#'
            ],
            [
                'titre' => "Infusion détente nuit",
                'categorie' => 'Infusions',
                'slug_cat' => 'infusions',
                'description_courte' => 'Tilleul, camomille, verveine — rituel relaxant du soir.',
                'prix' => 8.90,
                'image' => 'assets/images/infusions-B.jpg',
                'badge' => '',
                'url_fiche' => '#'
            ],
            [
                'titre' => "Curcuma (poudre premium)",
                'categorie' => 'Épices et superaliments',
                'slug_cat' => 'epices',
                'description_courte' => 'Curcuminoïdes élevées, idéales anti-inflammatoires (avec poivre noir).',
                'prix' => 6.50,
                'image' => 'assets/images/curcuma-B.jpg',
                'badge' => 'Sale',
                'url_fiche' => '#'
            ],
            [
                'titre' => "Graines de lin moulues",
                'categorie' => 'Épices et superaliments',
                'slug_cat' => 'epices',
                'description_courte' => 'Fibres + oméga-3, parfait pour transit et peau.',
                'prix' => 5.20,
                'image' => 'assets/images/grains-lin-B.jpg',
                'badge' => '',
                'url_fiche' => '#'
            ],
            [
                'titre' => "E-book Recettes par pathologie",
                'categorie' => 'Livres électroniques',
                'slug_cat' => 'ebooks',
                'description_courte' => 'Sélection de recettes adaptées (diabète, HTA, etc.).',
                'prix' => 9.90,
                'image' => 'assets/images/ebook-B.jpg',
                'badge' => '',
                'url_fiche' => '#'
            ],
        ];

        $produits = array_values(array_filter($all, function ($p) use ($slug) {
            return $slug === '' || $p['slug_cat'] === $slug;
        }));

        // Vue
        $title = 'Boutique (vitrine)';
        require __DIR__ . '/../../views/boutique/index.php';
    }
}
