<?php
session_start();

// vide les données de la session puis la détruit coté serveur
$_SESSION = [];
session_destroy();

header("Location: index.php");
exit;