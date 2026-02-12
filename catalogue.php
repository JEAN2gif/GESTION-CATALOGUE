<?php require "../database.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">

<h3>Catalogue des livres</h3>

<input id="search" class="form-control mb-3" placeholder="Rechercher un livre...">

<div id="resultats"></div>

<script>
document.getElementById("search").addEventListener("keyup", function() {
    fetch("rechercher.php?q=" + this.value)
    .then(r => r.text())
    .then(data => document.getElementById("resultats").innerHTML = data);
}
);
</script>

</div>
