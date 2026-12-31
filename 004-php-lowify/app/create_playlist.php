<?php
session_start();

require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";

requireLogin();

// on verifie que la requête est bien en POST, sinon on redirige vers index.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = is_string($_POST["name"] ?? null) ? trim($_POST["name"]) : "";

if ($name === "" || iconv_strlen($name) > 255) {
    handleError("Nom de playlist invalide");
}

$db=null;
try{
    $db=new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e){
    handleError("Impossible de se connecter à la base de données");
}

try{
    $db->executeUpdate(<<<SQL
        INSERT INTO playlist (user_id, name)
        VALUES (:userId, :name)
    SQL, ['userId' => $_SESSION['user_id'], 'name' => $name]);
} catch (PDOException $e) {
    handleError("Erreur lors de la création de la playlist");
}

header("Location: playlists.php");
exit;
