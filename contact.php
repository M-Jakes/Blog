<?php
require_once "functions.php";
include "header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    showFormData($_POST);
}
?>

<h1>Kontakt</h1>
<p>Napište nám zprávu pomocí formuláře.</p>

<form method="post" class="mt-4">
    <div class="mb-3">
        <label class="form-label">Jméno</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Zpráva</label>
        <textarea name="message" class="form-control" rows="5" required></textarea>
    </div>

    <button class="btn btn-success">Odeslat</button>
</form>

<?php include "footer.php"; ?>
