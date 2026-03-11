<?php
session_start();
$header = 'Dashboard';
require 'portions/header.php';
require 'models/promotions-data.php';
?>

<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Liste de toutes les offres</h1>
            
            <?php if (isset($_SESSION['message'])): ?>
                <div class="mt-4 md:mt-0 bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-md shadow-sm">
                    <p class="text-sm text-indigo-700 font-medium"><?php echo $_SESSION['message']; ?></p>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>
        </div>

        <?php foreach($promotions as $magasin => $produits): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-10">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                    <h2 class="text-lg font-semibold text-gray-800 italic uppercase tracking-wider"><?php echo $magasin; ?></h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white text-gray-400 uppercase text-[11px] font-bold tracking-widest">
                                <th class="px-6 py-4"></th>
                                <th class="px-6 py-4">Produit</th>
                                <th class="px-6 py-4">Prix Initial</th>
                                <th class="px-6 py-4">Promotion</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $i = 1; ?>
                            <?php foreach ($produits as $produit => $details): ?>
                                <tr class="hover:bg-gray-50/80 transition-colors duration-200">
                                    <td class="px-6 py-4 text-sm text-gray-400 font-mono"><?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="h-12 w-12 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden border border-gray-200">
                                                <img src="<?php echo $details['image']; ?>" alt="<?php echo $produit; ?>" class="h-full w-full object-cover">
                                            </div>
                                            <span class="font-semibold text-gray-700"><?php echo $produit; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 line-through decoration-gray-300">
                                        <?php echo $details['prix-initial'].' '.$details['devise']; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                            <?php echo $details['prix-promo'].' '.$details['devise']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-3">
                                        <a href="controllers/modifier-offre.php?id=<?php echo $details['id']; ?>" 
                                           class="text-indigo-600 hover:text-indigo-900 text-sm font-medium transition-colors">
                                           Modifier
                                        </a>
                                        <span class="text-gray-300">|</span>
                                        <a href="controllers/supprimer-offre.php?id=<?php echo $details['id']; ?>" 
                                           class="text-red-500 hover:text-red-700 text-sm font-medium transition-colors">
                                           Supprimer
                                        </a>
                                    </td>
                                </tr>
                                <?php $i++; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<?php require 'portions/footer.php'; ?>