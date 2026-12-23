<?php include 'includes/header.php'; ?>
<p class="text-sm text-slate-500 mb-3"><a href="index.php">Catalogue</a> / Telephonie</p>
<div class="grid gap-6 md:grid-cols-2 bg-white rounded-lg shadow p-5">
  <div class="aspect-square bg-slate-200 rounded grid place-items-center">Image</div>
  <div class="space-y-3">
    <h1 class="text-2xl font-bold">Casque Bluetooth</h1>
    <span class="text-xs bg-orange-100 text-orange-700 rounded px-2 py-1">Nouveau</span>
    <p class="text-3xl font-bold text-orange-600">449,00 DH</p>
    <form method="post" action="cart.php">
      <input type="hidden" name="id" value="1">
      <button name="action" value="add" class="w-full rounded bg-orange-500 text-white py-3">Ajouter au panier</button>
    </form>
  </div>
</div>
<section class="bg-white rounded-lg shadow p-5 mt-4">
  <h2 class="font-bold text-lg mb-2">Description</h2>
  <p>Casque pliable, 30 h d’autonomie.</p>
</section>
<?php include 'includes/footer.php'; ?>