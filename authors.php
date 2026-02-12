<?php require "../database.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">

<h3>Auteurs</h3>

<form method="POST">
<input class="form-control mb-2" name="nom" placeholder="Nom" required>
<input class="form-control mb-2" name="prenom" placeholder="Prénom">
<button class="btn btn-primary">Ajouter</button>
</form>

<hr>

<?php
if ($_POST) {
    $pdo->prepare("INSERT INTO authors(nom,prenom") VALUES (?,?)")
        ->execute([$_POST['nom'], $_POST['prenom']]);
    header("Location: auteurs.php");
}

if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM authors WHERE id_author=?")->execute([$_GET['del']]);
    header("Location: auteurs.php");
}

foreach ($pdo->query("SELECT * FROM authors") as $a) {
    echo $a['nom']." ".$a['prenom']."
    <a class='btn btn-danger btn-sm' href='?del=".$a['id_author']."'>Supprimer</a><br><br>";
}
?>
</div>
