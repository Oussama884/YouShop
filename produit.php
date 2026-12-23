<?php include 'includes/header.php'; ?>
<h1 class="text-2xl font-bold mb-4">Ajouter / modifier un produit</h1>
<form method="post" enctype="multipart/form-data" class="grid gap-3 max-w-lg mb-6 bg-white rounded-lg border p-5">
  <input name="nom" placeholder="Nom" required class="rounded border px-3 py-2">
  <input name="prix" type="number" step="0.01" min="0" placeholder="Prix (DH)" required class="rounded border px-3 py-2">
  <select name="categorie_id" required class="rounded border px-3 py-2">
    <option value="">Choisir une catégorie</option>
    <option value="1">Informatique</option><option value="2">Telephonie</option><option value="3">Electromenager</option>
    <option value="4">Vetements</option><option value="5">Sport</option><option value="6">Maison</option>
  </select>
  <div class="flex gap-4">
    <label><input type="checkbox" name="tags[]" value="1"> Nouveau</label>
    <label><input type="checkbox" name="tags[]" value="2"> Promo</label>
    <label><input type="checkbox" name="tags[]" value="3"> Sans fil</label>
  </div>
  <textarea name="description" placeholder="Description" required class="rounded border px-3 py-2"></textarea>
  <input type="file" name="image" accept="image/*">
  <button class="rounded bg-orange-500 text-white py-2">Enregistrer</button>
</form>
<h1 class="text-3xl font-bold mb-4">Produits</h1>
<div class="overflow-x-auto bg-white rounded-lg border">
  <table class="w-full text-left">
    <tr class="border-b"><th class="p-3">Nom</th><th>Prix</th><th>Catégorie</th><th>Actions</th></tr>
    <tr class="border-b">
      <td class="p-3">Casque Bluetooth</td><td>449,00 DH</td><td>Telephonie</td>
      <td class="flex gap-3 py-3">
        <a href="produit.php?id=1" class="text-orange-600">Modifier</a>
        <form method="post" onsubmit="return confirm('Supprimer ?')"><input type="hidden" name="id" value="1"><button name="delete" class="text-red-600">Supprimer</button></form>
      </td>
    </tr>
  </table>
</div>
<?php include 'includes/footer.php'; ?>