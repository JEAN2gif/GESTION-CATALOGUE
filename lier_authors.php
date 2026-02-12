<?php
require "../database.php";

$id_book = $_GET['id_book'];
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">

<h3>Lier auteurs au livre</h3>

<form method="POST">
<select class="form-control mb-2" name="id_author">
<?php
foreach ($pdo->query("SELECT * FROM authors") as $a) {
    echo "<option value='{$a['id_author']}'>{$a['nom']} {$a['prenom']}</option>";
}
?>
</select>
<button class="btn btn-primary">Lier</button>
</form>

<?php
if ($_POST) {
    $pdo->prepare("INSERT IGNORE INTO book_author(id_book,id_author) VALUES (?,?)")
        ->execute([$id_book, $_POST['id_author']]);
    echo "<div class='alert alert-success'>Auteur lié</div>";
}
?>

<hr>
<h5>Auteurs actuels :</h5>

<?php
$sql = "SELECT a.* FROM authors a
JOIN book_author ba ON a.id_author=ba.id_author
WHERE ba.id_book=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_book]);

foreach ($stmt as $a) {
    echo "- ".$a['nom']." ".$a['prenom']."<br>";
}
?>

</div>
