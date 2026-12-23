<?php include 'includes/header.php'; ?>
<h1 class="text-3xl font-bold mb-4">Catalogue</h1>
<form method="get" class="flex flex-wrap gap-3 mb-6">
  <input name="q" placeholder="Rechercher un produit" class="flex-1 rounded border px-3 py-2">
  <select name="categorie" class="rounded border px-3 py-2">
    <option value="">Toutes les catégories</option>
    <option value="1">Informatique</option><option value="2">Telephonie</option><option value="3">Electromenager</option>
    <option value="4">Vetements</option><option value="5">Sport</option><option value="6">Maison</option>
  </select>
  <select name="tag" class="rounded border px-3 py-2"><option value="">Tous les tags</option><option value="1">Nouveau</option><option value="2">Promo</option><option value="3">Sans fil</option></select>
  <button class="rounded bg-orange-500 text-white px-4 py-2">Filtrer</button>
</form>
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
  <!-- PHP : répéter cette carte pour chaque produit -->
  <article class="bg-white rounded-lg border p-4 hover:shadow-lg">
    <a href="details.php?id=1">
      <div class="aspect-video bg-slate-200 rounded grid place-items-center">Image</div>
      <h2 class="mt-3 font-semibold">Casque Bluetooth</h2>
    </a>
    <p class="text-sm text-slate-500">Telephonie</p>
    <span class="text-xs bg-orange-100 text-orange-700 rounded px-2 py-1">Nouveau</span>
    <p class="text-xl font-bold text-orange-600 my-2">449,00 DH</p>
    <form method="post" action="cart.php">
      <input type="hidden" name="id" value="1">
      <button name="action" value="add" class="w-full rounded bg-orange-500 text-white py-2">Ajouter au panier</button>
    </form>
  </article>
</div>
<?php include 'includes/footer.php'; ?>