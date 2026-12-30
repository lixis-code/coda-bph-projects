<?php
session_start();

require_once "inc/page.inc.php";
require_once "inc/components.inc.php";

$message = $_GET["message"] ?? "";
if (!is_string($message) || trim($message) === "") {
    $message = "Une erreur est survenue";
}

$safeMessage = htmlspecialchars($message);

$html = <<<HTML
    <div>
        <h1>Erreur</h1>
        <p>$safeMessage</p>
        <a href="index.php">Retour à l'accueil</a>
    </div>
HTML;

echo new HTMLPage("Lowify - Erreur")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();