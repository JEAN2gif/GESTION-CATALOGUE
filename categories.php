<?php
require "../database.php";

$parPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$debut = ($page - 1) * $parPage;

$cat = $_GET['cat'] ?? "";
$q = $_GET['q'] ?? "";

/* Construction dynamique SQL */
$where = " WHERE 1 ";
$params = [];

if ($cat != "") {
    $where .= " AND books.id_category = ? ";
    $params[] = $cat;
}

if ($q != "") {
    $where .= " AND books.titre LIKE ? ";
    $params[] = "%$q%";
}

/* Total */
$stmt = $pdo->prepare("SELECT COUNT(*) FROM books $where");
$stmt->execute($params);
$total = $stmt->fetchColumn();
$nbPages = ceil($total / $parPage);

/* Données */
$sql = "SELECT books.*, categories.libelle 
        FROM books 
        JOIN categories ON books.id_category = categories.id_category
        $where
        LIMIT $debut, $parPage";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$livres = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Catalogue</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>📚 Catalogue des livres</h3>

<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Rechercher...">
    </div>

    <div class="col-md-4">
        <select class="form-control" name="cat">
            <option value="">-- Toutes les catégories --</option>
            <?php
            foreach ($pdo->query("SELECT * FROM categories") as $c) {
                $sel = ($cat == $c['id_category']) ? "selected" : "";
                echo "<option $sel value='{$c['id_category']}'>{$c['libelle']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-4">
        <button class="btn btn-primary w-100">Filtrer</button>
    </div>
</form>

<div class="row">

<?php foreach ($livres as $b): ?>
<div class="col-md-4 mb-3">
    <div class="card p-3 h-100">
        <h5><?= $b['titre'] ?></h5>
        <small class="text-muted"><?= $b['libelle'] ?></small>
        <p><?= substr($b['resume'],0,100) ?>...</p>
        <a class="btn btn-sm btn-primary" href="detail_livre.php?id=<?= $b['id_book'] ?>">Voir détail</a>
    </div>
</div>
<?php endforeach; ?>

</div>

<!-- PAGINATION -->

<nav>
<ul class="pagination justify-content-center mt-4">
<?php for ($i=1; $i <= $nbPages; $i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
    <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($q) ?>&cat=<?= urlencode($cat) ?>">
        <?= $i ?>
    </a>
</li>
<?php endfor; ?>
</ul>
</nav>

</div>
</body>
</html>
