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
    <div class="page">
        <h1>Erreur</h1>
        <p>$safeMessage</p>
        <a href="index.php">Retour à l'accueil</a>
    </div>
HTML;

echo new HTMLPage("Lowify - Erreur")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();