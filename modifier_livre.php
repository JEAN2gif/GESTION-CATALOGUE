<?php
require "../database.php";

$id = $_GET['id'];
$livre = $pdo->query("SELECT * FROM books WHERE id_book=$id")->fetch();
?>

<!DOCTYPE html>
<html>
<head>
<title>Modifier Livre</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h3>Modifier livre</h3>

<form method="POST" enctype="multipart/form-data"
>
    <input class="form-control mb-2" name="titre" value="<?= $livre['titre'] ?>">
    <textarea class="form-control mb-2" name="resume"><?= $livre['resume'] ?></textarea>
<input class="form-control mb-2" type="file" name="image">

    <select class="form-control mb-2" name="id_category">
        <?php
        foreach ($pdo->query("SELECT * FROM categories") as $c) {
            $sel = ($c['id_category'] == $livre['id_category']) ? "selected" : "";
            echo "<option $sel value='{$c['id_category']}'>{$c['libelle']}</option>";
        }
        ?>
    </select>

    <button class="btn btn-primary">Modifier</button>
</form>

if ($_POST) {
    $image = $livre['image'];

    if (!empty($_FILES['image']['name'])) {
        $nom = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $nom);
        $image = $nom;
    }

    $stmt = $pdo->prepare("UPDATE books SET titre=?, resume=?, image=?, id_category=? WHERE id_book=?");
    $stmt->execute([$_POST['titre'], $_POST['resume'], $image, $_POST['id_category'], $id]);

    header("Location: livres.php");
}


</div>
</body>
</html>
