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
$songId = getValidSongId($db, $_POST["song_id"] ?? null);

try{
    $db->executeUpdate(<<<SQL
        DELETE FROM playlist_song
        WHERE playlist_id = :playlistId AND song_id = :songId
    SQL, ['playlistId' => $playlistId, 'songId' => $songId]);
} catch (PDOException $e) {
    handleError("Erreur lors du retrait de la chanson");
}

header("Location: playlist.php?id=" . $playlistId);
exit;