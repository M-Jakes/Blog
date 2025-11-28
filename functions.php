<?php
function excerpt($text, $limit = 120)
{
    if (strlen($text) <= $limit) {
        return $text;
    }
    return substr($text, 0, $limit) . "...";
}

function showFormData($data)
{
    echo "<div class='alert alert-success'>";
    echo "<h4>Odeslaná data:</h4>";
    echo "<p><strong>Jméno:</strong> " . htmlspecialchars($data['name']) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($data['email']) . "</p>";
    echo "<p><strong>Zpráva:</strong><br>" . nl2br(htmlspecialchars($data['message'])) . "</p>";
    echo "</div>";
}
