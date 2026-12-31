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

$songId = getValidSongId($db, $_POST["song_id"] ?? null);
$params = ['userId' => $_SESSION['user_id'], 'songId' => $songId];

try{
    // on essaie de retirer le like : si il n'est supprimée, c'est qu'il n'existait pas
    $deletedCount = $db->executeUpdate(<<<SQL
        DELETE FROM song_like
        WHERE user_id = :userId AND song_id = :songId
    SQL, $params);

    if ($deletedCount === 0) {
        $db->executeUpdate(<<<SQL
            INSERT INTO song_like (user_id, song_id)
            VALUES (:userId, :songId)
        SQL, $params);
    }
} catch (PDOException $e) {
    handleError("Erreur lors de la mise à jour du like");
}

redirectBack();