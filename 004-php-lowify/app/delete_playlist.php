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

$playlistId = getValidPlaylistId($db, $_POST["playlist_id"] ?? null);
$params = ['playlistId' => $playlistId];

// on vide la playlist avant de la supprimer
try{
    $db->executeUpdate(<<<SQL
        DELETE FROM playlist_song
        WHERE playlist_id = :playlistId
    SQL, $params);

    $db->executeUpdate(<<<SQL
        DELETE FROM playlist
        WHERE id = :playlistId
    SQL, $params);
} catch (PDOException $e) {
    handleError("Erreur lors de la suppression de la playlist");
}

header("Location: playlists.php");
exit;