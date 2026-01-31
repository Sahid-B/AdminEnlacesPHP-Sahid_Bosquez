   <?php require __DIR__ . '/partials/header.php'; ?>
   <div class="border-b border-gray-200 pb-8 mb-8">
      <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Mis proyectos recientes</h2>

      <p class="text-lg text-gray-600 w-full max-w-4xl">
         Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque suscipit qui necessitatibus officiis soluta voluptatum numquam a aperiam quasi nemo quas ullam eaque, optio modi nam ut odit dolore. Impedit.
      </p>
   </div>

   <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-16">

      <!-- Recorremos el arreglo asociativo de categorías -->
      <?php ?>
      <?php foreach ($enlacesCategorizados as $categoria => $enlaces): ?>
         <section>
            <h3 class="text-2xl font-semibold text-gray-900 mb-3"><?= $categoria; ?></h3>

            <ul class="mt-2 list-disc list-inside">
               <?php foreach ($enlaces as $enlace): ?>
                  <li class="mb-2">
                     <a href="<?= $enlace['url']; ?>" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">
                        <?= $enlace['descripcion']; ?>
                     </a>
                  </li>
               <?php endforeach; ?>
            </ul>
         </section>
      <?php endforeach; ?>

<div class="my-16">
    <a href="/links/create" class="text-sm font-semibold text-gray-900">
        Registrar &rarr;
    </a>
</div>

   </div>
   <?php require __DIR__ . '/partials/footer.php'; ?>