<?php 
session_start();
$header = 'Publier une offre';
require 'portions/header.php';

// Configuration des champs pour réduire la répétition (DRY)
$magasins = ['Top Market', 'Kin marché', 'Jambo', 'Rocheio', 'Hyper psaro'];
$devises = ['FC', '$'];
?>

<section class="max-w-2xl mx-auto my-10 p-6 bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-800 dark:border-gray-700">
    <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900 dark:text-white text-center">
        Nouvelle offre promotionnelle
    </h1>

    <?php foreach(['Succes' => 'green', 'Error' => 'red'] as $key => $color): ?>
        <?php if (isset($_SESSION[$key])): ?>
            <div class="p-4 mb-6 text-sm text-<?= $color ?>-800 rounded-lg bg-<?= $color ?>-50 dark:bg-gray-700 dark:text-<?= $color ?>-400 border border-<?= $color ?>-200" role="alert">
                <span class="font-medium"><?= ($key === 'Succes' ? 'Succès :' : 'Erreur :') ?></span> <?= htmlspecialchars($_SESSION[$key]); unset($_SESSION[$key]); ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <form action="controllers/creer-offre.php" method="POST" enctype="multipart/form-data" class="grid gap-6 md:grid-cols-2">
        
        <div class="md:col-span-2">
            <?php $phpMax = ini_get('upload_max_filesize');
                  // convert PHP format (e.g. 2M) to bytes if needed for hidden field
                  function phpSizeToBytes($size) {
                      if (is_numeric($size)) return (int)$size;
                      $unit = strtoupper(substr($size, -1));
                      $bytes = (int)substr($size, 0, -1);
                      switch ($unit) {
                          case 'G': $bytes *= 1024;
                          case 'M': $bytes *= 1024;
                          case 'K': $bytes *= 1024;
                      }
                      return $bytes;
                  }
                  $maxBytes = phpSizeToBytes($phpMax);
            ?>
            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300" for="image">Image du produit</label>
            <input type="hidden" name="MAX_FILE_SIZE" value="<?= $maxBytes ?>">
            <input name="image" id="image" type="file" required class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
            <p class="mt-1 text-xs text-gray-500">Taille maximale autorisée&nbsp;: <?= htmlspecialchars($phpMax) ?> (<?php echo $maxBytes; ?> octets).</p>
        </div>

        <div class="md:col-span-2">
            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Nom du produit</label>
            <input type="text" name="nom_produit" placeholder="Ex: Sac de Riz 25kg" required class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div>
            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Prix initial</label>
            <input type="number" step="0.01" name="prix_initial" placeholder="0.00" required class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div>
            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Prix promo</label>
            <input type="number" step="0.01" name="prix_promo" placeholder="0.00" required class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div>
            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Devise</label>
            <select name="devise" class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <?php foreach($devises as $d): ?> <option value="<?= $d ?>"><?= $d ?></option> <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Magasin</label>
            <select name="magasin" class="w-full p-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <?php foreach($magasins as $m): ?> <option value="<?= $m ?>"><?= $m ?></option> <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="md:col-span-2 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-bold rounded-lg text-sm px-5 py-3 text-center transition duration-200">
            PUBLIER L'OFFRE MAINTENANT
        </button>
    </form>
    <script>
        // prevent submitting a file larger than the PHP limit
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const max = <?= $maxBytes ?>; // from PHP above
            if (file.size > max) {
                alert('Le fichier sélectionné dépasse la taille maximale de <?= htmlspecialchars($phpMax) ?>.\nVeuillez choisir un fichier plus petit.');
                e.target.value = '';
            }
        });
    </script>
</section>

<?php require 'portions/footer.php'; ?>