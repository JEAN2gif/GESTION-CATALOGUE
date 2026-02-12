<?php
require "../database.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Gestion Livres</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h3>Gestion des livres</h3>
<a class="btn btn-success mb-3" href="ajouter_livre.php">+ Ajouter un livre</a>

<table class="table table-bordered">
<tr>
<th>ID</th><th>Titre</th><th>Catégorie</th><th>Statut</th><th>Actions</th>
</tr>

<?php
$sql = "SELECT books.*, categories.libelle 
        FROM books JOIN categories ON books.id_category = categories.id_category";

foreach ($pdo->query($sql) as $b) {
    echo "<tr>
        <td>{$b['id_book']}</td>
        <td>{$b['titre']}</td>
        <td>{$b['libelle']}</td>
        <td>{$b['statut']}</td>
        <td>
        <a class='btn btn-info btn-sm' href='lier_auteurs.php?id_book=<?= $b['id_book'] ?>'>Auteurs</a>
            <a class='btn btn-warning btn-sm' href='modifier_livre.php?id={$b['id_book']}'>Modifier</a>
            <a class='btn btn-danger btn-sm' href='supprimer_livre.php?id={$b['id_book']}'>Supprimer</a>
        </td>
    </tr>";
}
?>

</table>
</div>
</body>
</html>
