<?php
require "../database.php";
$id = $_GET['id'];

$livre = $pdo->query("SELECT * FROM books WHERE id_book=$id")->fetch();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">

<h3><?= $livre['titre'] ?></h3>
<p><?= $livre['resume'] ?></p>

<h5>Auteurs :</h5>
<?php
$sql = "SELECT a.* FROM authors a
JOIN book_author ba ON a.id_author=ba.id_author
WHERE ba.id_book=?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

foreach ($stmt as $a) {
    echo "- ".$a['nom']." ".$a['prenom']."<br>";
}
?>

</div>
