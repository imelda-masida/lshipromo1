<?php $header = "Bienvenue sur L'shi Promo"; // Titre plus court = plus premium ?>
<?php require 'portions/header.php'; ?>

<main class="max-w-6xl mx-auto px-4 py-8 bg-gray-50/50">
    <header class="mb-10 border-b border-gray-200 pb-6">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            Offres exclusives <span class="text-indigo-600">.</span>
        </h1>
        <p class="mt-2 text-sm text-gray-500 uppercase tracking-widest font-semibold">Lubumbashi Selection</p>
    </header>

    <?php require 'models/promotions-data.php'; ?>

    <div class="space-y-16">
        <?php foreach($promotions as $magasin => $produits) : ?>
            <section>
                <div class="flex items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800 whitespace-nowrap mr-4 italic">
                        <?php echo $magasin; ?>
                    </h2>
                    <div class="h-px w-full bg-gray-200"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach($produits as $produit => $details): ?>
                        <div class="transform transition duration-300 hover:-translate-y-1">
                            <?php require 'Composants/Offre-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</main>

<?php require 'portions/footer.php'; ?>