<?php include 'includes/header.php';


?>
<h1 class="text-3xl font-bold mb-4">Tags</h1>
<form method="post" class="flex gap-3 mb-4">
  <input name="nom" placeholder="Nom du tag" required class="rounded border px-3 py-2">
  <button name="save" class="rounded bg-orange-500 text-white px-4 py-2">Ajouter</button>
</form>
<!-- PHP : répéter cette ligne pour chaque tag -->

<?php
 include './database.php';
var_dump($pdo);
$sql='SELECT * FROM tag';
$pre=$pdo->query($sql);

$res=$pre->fetchALL(PDO::FETCH_ASSOC);
echo($res);

?>
<?php foreach($res as $tags):?>
  <div class="flex items-center gap-4 bg-white border-b p-3">
  <span class="flex-1"><?= $tags['nom']?></span>
  <a href="tag.php?edit=1" class="text-orange-600">Modifier</a>
  <form method="post">
    <input type="hidden" name="id"
      value="<?= $tags['id'] ?>">
      <button type="submit" name="delete"
      class="text-red-600">
        Supprimer
      </button>
  </form>

</div>
<?php endforeach;?>

<?php
//ajouter
  $nom=$_POST['nom'];
  $sql='INSERT INTO tag(nom) VALUES (?)';
  $stm=$pdo->prepare($sql);
  $stm->execute([$nom])
?>
<?php
//suppresion
  $id=$_POST['id'];
  $sql='DELETE FROM tag WHERE id=?';
  $stm=$pdo->prepare($sql);
  $stm->execute([$id])
?>
<?php include 'includes/footer.php'; ?>