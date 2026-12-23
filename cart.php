<?php include 'includes/header.php'; ?>
<h1 class="text-3xl font-bold mb-4">Panier (1 article)</h1>
<!-- PHP : répéter ce formulaire pour chaque ligne du panier -->
<form method="post" class="flex flex-wrap items-center gap-3 bg-white border rounded p-3">
  <input type="hidden" name="id" value="1">
  <b class="flex-1">Casque Bluetooth</b><span>449,00 DH</span>
  <input type="number" name="qte" value="1" min="1" class="w-20 rounded border px-2 py-1">
  <button name="action" value="update">Modifier</button>
  <span>Sous-total : 449,00 DH</span>
  <button name="action" value="remove" class="text-red-600">Retirer</button>
</form>
<p class="text-2xl font-bold my-4">Total : 449,00 DH</p>
<form method="post"><button name="action" value="clear" class="text-red-600">Vider le panier</button></form>
<?php include 'includes/footer.php'; ?>