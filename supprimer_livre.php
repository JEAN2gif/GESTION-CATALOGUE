<?php
require "../database.php";
$id = $_GET['id'];

$pdo->prepare("DELETE FROM books WHERE id_book=?")->execute([$id]);

header("Location: livres.php");
