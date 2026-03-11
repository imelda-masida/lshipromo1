<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'shi Promo</title>
</head>
<body>
    <h1>Bienvenue sur L'shi Promo</h1>
    <?php 
    $magasin = "Top Market";
    ?>
    <p>
        <?php echo"Les offres de ".$magasin; ?>
    </p>
    <?php
    $magasin =['Kin Marché', 'Recheio', 'Top Market', 'Jambo'];
    ?>

    <p>Le premier magasin: <?php echo $magasin [0]; ?></p>
    <p>Le dernier magasin: <?php echo $magasin [3]; ?></p>
    <h1>Annuaire de tous les magasins</h1>
    <ul>
        <?php foreach($magasin as $mag) : ?>
        <li><?php echo $mag; ?></li>
        <?php endforeach; ?>
    </ul>
    <?php
    $prix = ['lait'=>22000, 'chocolat'=>5500, 'jus'=>7000];
     ?>
     <p>Le prix du lait : <?php echo $prix['lait']; ?> FC</p>
     <p>Le prix du chocolat : <?php echo $prix['chocolat']; ?> FC</p>
     <h1>Liste de tous les produits evec leurs prix</h1>
     <ul>
        <?php foreach ($prix as $article => $pri) : ?>
        <li><?php echo $article.' : ' .$pri; ?> FC</li>
        <?php endforeach; ?>
    </ul>

</body>
</html>