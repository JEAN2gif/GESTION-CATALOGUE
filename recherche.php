<?php
require "../database.php";

$q = $_GET['q'] ?? "";

$sql = "SELECT books.*, categories.libelle 
        FROM books 
        JOIN categories ON books.id_category = categories.id_category
        WHERE books.titre LIKE ?";

$stmt = $pdo->prepare($sql);
$stmt->execute(["%$q%"]);

foreach ($stmt as $b) {
    echo "<div class='card p-2 mb-2'>
        <b>{$b['titre']}</b> - {$b['libelle']}
        <a class='btn btn-sm btn-primary float-end' href='detail_livre.php?id={$b['id_book']}'>Voir</a>
    </div>";
}
