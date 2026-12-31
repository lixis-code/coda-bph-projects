<?php
session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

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

if (!isset($_GET["id"]) || !is_string($_GET["id"])) {
    handleError("L'identifiant de l'album est absent ou invalide");
}

$albumId = validateIntInput($_GET["id"]);

if ($albumId === null) {
    handleError("L'identifiant de l'album est absent ou invalide");
}

$albums = [];
try{
    $albums=$db->executeQuery(<<<SQL
        SELECT id, name, cover, release_date, artist_id
        FROM album
        WHERE id = :id
    SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération de l'album");
}

if(1 !== count($albums)){
    handleError("Cet album n'existe pas");
}

$album = $albums[0];

$artists = [];
try{
    $artists=$db->executeQuery(<<<SQL
        SELECT id, name, cover
        FROM artist
        WHERE id = :id
    SQL, ['id' => $album["artist_id"]]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération de l'artiste");
}

if(1 !== count($artists)){
    handleError("L'artiste de cet album est introuvable");
}

$artist = $artists[0];

$songs = [];
try{
    $songs=$db->executeQuery(<<<SQL
        SELECT id, name, duration, note
        FROM song
        WHERE album_id = :id
        ORDER BY id ASC
    SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des titres de l'album");
}

// identifiants des chansons likées, seulement pour un utilisateur connecté
$isLoggedIn = isset($_SESSION['user_id']);
$likedSongIds = [];
if ($isLoggedIn) {
    try{
        $likes=$db->executeQuery(<<<SQL
            SELECT song_id
            FROM song_like
            WHERE user_id = :userId
        SQL, ['userId' => $_SESSION['user_id']]);
        $likedSongIds = array_column($likes, "song_id");
    } catch (PDOException $e) {
        handleError("Erreur lors de la récupération des likes");
    }
}

$albumName = htmlspecialchars($album["name"]);
$albumCover = htmlspecialchars($album["cover"] ?? "");
$albumYear = $album["release_date"]
    ? date("Y", strtotime($album["release_date"]))
    : "année inconnue";

$artistId = (int) $artist["id"];
$artistName = htmlspecialchars($artist["name"]);

$songList = "";
foreach ($songs as $song) {
    $likeButton = $isLoggedIn
        ? renderLikeButton((int) $song["id"], in_array($song["id"], $likedSongIds))
        : "";
    $songList .= renderAlbumSong($song, $likeButton);
}
if ($songList === "") {
    $songList = "<li>Aucun titre</li>";
}

$html = <<<HTML
    <div class="page">
        <div class="hero">
            <h1>$albumName</h1>
            <img src="$albumCover" alt="cover"/>
            <p>Artiste : <a href="artist.php?id=$artistId">$artistName</a></p>
            <p>Sortie : $albumYear</p>
        </div>
        <h2>Titres</h2>
        <ol class="song-list">
            $songList
        </ol>
    </div>
HTML;

echo new HTMLPage("Lowify - ". $album["name"])
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();