<?php

$dossier_database = __DIR__ . '/../database/';

if (!is_dir($dossier_database)) {
    mkdir($dossier_database, 0755, true);
}

$pdo = new PDO('sqlite:' . $dossier_database . 'lshipromo.sqlite' );

$pdo-> exec("CREATE TABLE IF NOT EXISTS promotions(
id integer primary key autoincrement,
nom_produit text not null,
prix_initial integer not null,
prix_promo integer not null,
devise text not null,
magasin text not null,
chemin_image text not null
)");

$stmt = $pdo->query("SELECT * FROM promotions ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$promotions = [];
foreach($data as $promo) {
    $magasin = $promo['magasin'];
    $nom_produit = $promo['nom_produit'];
    $promotions[$magasin][$nom_produit] = [
        'id' => $promo['id'],
        'prix-initial' => $promo['prix_initial'],
        'prix-promo' => $promo['prix_promo'],
        'devise' => $promo['devise'],
        'image' => $promo['chemin_image']
    ];
}
