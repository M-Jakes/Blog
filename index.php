<?php
require_once "functions.php";
require_once "posts.php";
include "header.php";


?>

<h1 class="mb-4">Přehled příspěvků</h1>

<div class="row">
    <?php foreach ($posts as $post): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($post["title"]) ?></h5>
                    <p class="card-text">
                        <?= htmlspecialchars(excerpt($post["content"], 150)) ?>
                    </p>
                    <p class="text-muted">Autor: <?= htmlspecialchars($post["author"]) ?></p>

                    <a href="post.php?id=<?= $post["id"] ?>" class="btn btn-primary mt-auto">
                        Číst dál
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include "footer.php"; ?>

