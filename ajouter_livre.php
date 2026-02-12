<?php
require "../database.php";

if ($_POST) {
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $nom = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $nom);
        $image = $nom;
    }

    $stmt = $pdo->prepare("INSERT INTO books(titre,resume,image,id_category) VALUES (?,?,?,?)");
    $stmt->execute([$_POST['titre'], $_POST['resume'], $image, $_POST['id_category']]);

    header("Location: livres.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ajouter Livre</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h3>Ajouter un livre</h3>

<form method="POST" enctype="multipart/form-data">
    <input class="form-control mb-2" name="titre" placeholder="Titre" required>
    <textarea class="form-control mb-2" name="resume" placeholder="Résumé"></textarea>
    <input class="form-control mb-2" type="file" name="image">

    <select class="form-control mb-2" name="id_category">
        <?php
        foreach ($pdo->query("SELECT * FROM categories") as $c) {
            echo "<option value='{$c['id_category']}'>{$c['libelle']}</option>";
        }
        ?>
    </select>

    <button class="btn btn-success">Enregistrer</button>
</form>

</div>
</body>
</html>
