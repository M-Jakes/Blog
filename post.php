<?php
require_once "posts.php";
require_once "functions.php";
include "header.php";

if (!isset($_GET["id"])) {
    echo "<div class='alert alert-danger'>Příspěvek nenalezen.</div>";
    include "footer.php";
    exit;
}

$id = intval($_GET["id"]);
$found = null;
foreach ($posts as $post) {
    if ($post["id"] === $id) {
        $found = $post;
        break;
    }
}

if (!$found) {
    echo "<div class='alert alert-warning'>Příspěvek s tímto ID neexistuje.</div>";
    include "footer.php";
    exit;
}
?>

<h1><?= htmlspecialchars($found["title"]) ?></h1>
<p class="text-muted">Autor: <?= htmlspecialchars($found["author"]) ?></p>

<p><?= nl2br(htmlspecialchars($found["content"])) ?></p>

<a href="index.php" class="btn btn-outline-primary mt-3">← Zpět na přehled</a>

<?php include "footer.php"; ?>
