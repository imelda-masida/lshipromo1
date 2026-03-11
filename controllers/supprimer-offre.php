<?php

session_start();
$dossier_database = __DIR__ . '/../database/';
$pdo = new PDO('sqlite:' . $dossier_database . 'lshipromo.sqlite' );

 $id = $_GET['id'] ;
 $stmt = $pdo->prepare("DELETE FROM promotions WHERE id = :id");
 $stmt->execute([':id' => $id]);
 header('Location: ../Dashboard.php');
 $_SESSION['message'] = "La promotion $id a été supprimée avec succès.";
  ?>
 /