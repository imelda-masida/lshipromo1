<div class="w-full max-w-[280px] bg-white border border-gray-100 rounded-2xl shadow-lg transition-hover hover:shadow-xl dark:bg-gray-900 dark:border-gray-800 overflow-hidden group">
    <div class="relative p-3">
        <span class="absolute top-5 left-5 z-10 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-wider">
            <?php echo '-' .round(($details['prix-initial'] - $details['prix-promo'])/$details['prix-initial']*100)?>%
        </span>
        <a href="#" class="block overflow-hidden rounded-xl">
            <img class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110" 
                 src="<?php echo $details['image']; ?>" 
                 alt="product image" />
        </a>
    </div>

    <div class="px-5 pb-5">
        <a href="#">
            <h5 class="text-sm font-medium text-gray-800 dark:text-gray-100 truncate hover:text-green-600 transition-colors">
                <?php echo $produit; ?>
            </h5>
        </a>

        <div class="mt-2 flex flex-col">
            <span class="text-gray-400 line-through text-xs italic">
                <?php echo $details['prix-initial'].' '.$details['devise']; ?>
            </span>
            <span class="text-xl font-black text-gray-900 dark:text-white">
                <?php echo $details['prix-promo'].' '.$details['devise']; ?>
            </span>
        </div>

        <a href="https://wa.me/VOTRE_NUMERO" class="mt-4 flex items-center justify-center gap-2 w-full text-white bg-gray-900 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-semibold rounded-xl text-sm px-4 py-2.5 transition-all duration-300 dark:bg-white dark:text-gray-900 dark:hover:bg-green-500">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.148-.67-1.613-.918-2.213-.242-.584-.487-.506-.67-.516-.174-.008-.373-.01-.572-.01-.197 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.658 1.43 5.63 1.43h.006c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
            Profiter
        </a>
    </div>
</div>