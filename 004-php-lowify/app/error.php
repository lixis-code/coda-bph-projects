<?php
require_once "inc/page.inc.php";

$message = $_GET["message"] ?? "";
if (!is_string($message) || trim($message) === "") {
    $message = "Une erreur est survenue";
}

$safeMessage = htmlspecialchars($message);

$html = <<<HTML
    <div>
        <h1>Erreur</h1>
        <p>$safeMessage</p>
        <a href="artists.php">Retour à la liste des artistes</a>
    </div>
HTML;

echo new HTMLPage("Lowify - Erreur")
    ->addContent($html)
    ->render();
