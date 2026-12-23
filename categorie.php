<?php include 'includes/header.php'; ?>
<h1 class="text-3xl font-bold mb-4">Catégories</h1>
<form method="post" class="flex gap-3 mb-4">
  <input name="nom" placeholder="Nom de la catégorie" required class="rounded border px-3 py-2">
  <button name="save" class="rounded bg-orange-500 text-white px-4 py-2">Ajouter</button>
<?php
 $dsn = 'mysql:host=localhost;dbname=youshop';
  $user = 'root';
$pass = '';
$pdo = new PDO($dsn, $user, $pass);

if (isset($_POST['save'])) {

    $nom = $_POST['nom'];

    $sql = 'INSERT IGNORE INTO categorie(nom) VALUES (?)';

    $prapre_sql = $pdo->prepare($sql);

    $ajouter = $prapre_sql->execute([$nom]);

    echo "Nom : $nom";
    echo "OK";
}

?>

</form>

<?php
try {
    $dsn = 'mysql:host=localhost;dbname=youshop';
    $user = 'root';
    $pass = '';
    $pdo = new PDO($dsn, $user, $pass);
    echo "Connexion réussie";
    $Select_categories = 'SELECT * FROM categorie';
    $affichage_categories = $pdo->query($Select_categories);
    $res = $affichage_categories->fetchAll(PDO::FETCH_ASSOC);
    foreach ($res as $categoris) {
        echo "
            <div class='flex items-center gap-4 bg-white border-b p-3'>
                <span class='flex-1'>
                    {$categoris['nom']}
                </span>
                <a href='?page=categories&edit={$categoris['id']}'
                   class='text-orange-600'>
                    Modifier
                </a>
                <form method='post'
                      onsubmit=\"return confirm('Supprimer ?')\">
                    <input type='hidden'
                           name='id'
                           value='{$categoris['id']}'>
                    <button name='delete'
                            class='text-red-600'>
                        Supprimer
                    </button>
                </form>
            </div>
        ";
    }
    if(isset($_POST['delete'])){
        $id=$_POST['id'];
        echo "id :$id";
        $sql='DELETE FROM categorie WHERE id=?';
        $prepare_delete=$pdo->prepare($prapre_sql);
        $dele=$prapre_sql->execute([$id]);
        echo"succes";
    
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

<?php include 'includes/footer.php'; ?>