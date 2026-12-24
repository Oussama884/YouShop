
<?php include 'includes/header.php';
  include '/database.php'
 ?>

<h1 class="text-2xl font-bold mb-4">Ajouter / modifier un produit</h1>
<form method="post" enctype="multipart/form-data" class="grid gap-3 max-w-lg mb-6 bg-white rounded-lg border p-5">
  <input name="nom" placeholder="Nom"  class="rounded border px-3 py-2">
  <input name="prix" type="number" step="0.01" min="0" placeholder="Prix (DH)"  class="rounded border px-3 py-2">
  <select name="categorie_id"  class="rounded border px-3 py-2">
    <option value="">Choisir une catégorie</option>
    <option value="1">Informatique</option><option value="2">Telephonie</option><option value="3">Electromenager</option>
    <option value="4">Vetements</option><option value="5">Sport</option><option value="6">Maison</option>
  </select>
  <div class="flex gap-4">
    <label><input type="checkbox" name="tags[]" value="1"> Nouveau</label>
    <label><input type="checkbox" name="tags[]" value="2"> Promo</label>
    <label><input type="checkbox" name="tags[]" value="3"> Sans fil</label>
  </div>

  <input type="file" name="image" accept="image/*">
  <button name="save" class="rounded bg-orange-500 text-white py-2">Enregistrer</button>
</form>
<h1 class="text-3xl font-bold mb-4">Produits</h1>
<?php
  $dsn='mysql:host=localhost;dbname=youshop';
  $user='root';
  $pass='';
  $pdo=new PDO($dsn,$user,$pass);
  if(isset($_POST['save'])===true){
    $dsn='mysql:host=localhost;dbname=youshop';
    $user='root';
    $pass='';
    $pdo=new PDO($dsn,$user,$pass);
    echo"oui";
    echo"<br>";
    $name=$_POST['nom'];
    $prix=$_POST['prix'];
    $categorie=$_POST['categorie_id'];
    $tags=$_POST['tags'];
    $image=$_POST['image'];
    echo"<br>";
    echo"$image";

 
    $sql = 'INSERT IGNORE INTO produits(nom,prix,imag,id_categorie) VALUES (?,?,?,?)';
    $praration_sql=$pdo->prepare($sql);
    $ajoute=$praration_sql->execute([$name,$prix,$imag,$categorie]);

  
    echo"$name";
    echo"<br>";
    echo"$prix";
    echo"<br>";
    echo"$categorie";
    echo"<br>";
    echo"$tags";


  }
?>

// include '/produit.php';
// var_dump($php);


  
  
 
    <div class="overflow-x-auto bg-white rounded-lg border">
    <table class="w-full text-left">
        <tr class="border-b">
            <th class="p-3">Nom</th>
            <th>Prix</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>


        <?php   $sql='SELECT produits.nom ,produits.id , produits.prix,categorie.nom as categorie FROM produits
    LEFT JOIN categorie ON categorie.id=produits.id_categorie';
  
    $query=$pdo->query($sql);
  
    $res = $query->fetchAll();
         foreach ($res as $produit): ?>
            <tr class="border-b">
                <td class="p-3"><?= $produit['nom'] ?></td>
                <td><?= $produit['prix'] ?></td>
                <td><?= $produit['categorie'] ?></td>

                <td class="flex gap-3 py-3">
                    <a href="produit.php?id=<?= $produit['id'] ?>"
                       class="text-orange-600">
                        Modifier
                    </a>

                    <form method="post">
                        <input type="hidden" name="id"
                               value="<?= $produit['id'] ?>">

                        <button type="submit" name="delete"
                                class="text-red-600">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>
 
<?php
$id=$_POST['id'];
echo"nom:$id";
$sql='DELETE FROM produits WHERE id=?';
$stm=$pdo->prepare($sql);
$stm->execute([$id]);

?>
    
      
    


<?php include 'includes/footer.php'; ?>