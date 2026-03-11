<?php echo '<pre>';
 
 session_start();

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

$nom_produit = $_POST['nom_produit'];
$prix_initial = $_POST['prix_initial'];
$prix_promo = $_POST['prix_promo'];
$devise = $_POST['devise'];
$magasin = $_POST['magasin'];

$dossier_uploads = __DIR__ . '/../uploads/'.$magasin.'/';
if(!is_dir($dossier_uploads)) {
    mkdir($dossier_uploads, 0755, true);
}

// upload handling with diagnostic messages
if (!isset($_FILES['image'])) {
    $_SESSION['Error'] = 'Aucun fichier reçu.';
} else {
    // debug dump (décommentez si nécessaire)
    // var_dump($_FILES);

    $err = $_FILES['image']['error'];
    if ($err !== UPLOAD_ERR_OK) {
        $_SESSION['Error'] = "Problème de téléchargement (code : $err) -- tmp_name='{$_FILES['image']['tmp_name']}'";
    } else {
        $extension   = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $nom_fichier = uniqid() . '.' . $extension;
        $Chemin_complet = $dossier_uploads . $nom_fichier;

        if (!is_uploaded_file($_FILES['image']['tmp_name'])) {
            $_SESSION['Error'] = "Le fichier temporaire n'existe pas ou n'a pas été envoyé correctement ({$_FILES['image']['tmp_name']}).";
        } elseif (move_uploaded_file($_FILES['image']['tmp_name'], $Chemin_complet)) {
            $Chemin_image= 'uploads/'.$magasin.'/'.$nom_fichier;
            $stmt = $pdo->prepare("INSERT INTO promotions(nom_produit, prix_initial, prix_promo, devise, magasin, chemin_image) 
    VALUES (:nom_produit, :prix_initial, :prix_promo, :devise, :magasin, :chemin_image)");
            $stmt->execute([
                ':nom_produit' => $nom_produit,
                ':prix_initial' => $prix_initial,
                ':prix_promo' => $prix_promo,
                ':devise' => $devise,
                ':magasin' => $magasin,
                ':chemin_image' => $Chemin_image,
            ]);
            $_SESSION['Succes'] = "Offre promotionnelle créée avec succès!";
        } else {
            $_SESSION['Error'] = "Impossible de déplacer le fichier vers '{$Chemin_complet}'. Vérifiez les droits d'accès et la configuration upload_max_filesize/post_max_size. (tmp_name='{$_FILES['image']['tmp_name']}')";
        }
    }
}
header("Location: ../publier.php");
exit;
?>