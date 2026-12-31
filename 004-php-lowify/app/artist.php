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
    handleError("L'identifiant de l'artiste est absent ou invalide");
}

$artistId= validateIntInput($_GET["id"]);

$artists = [];
try{
    $artists=$db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE id=:id
    SQL, ['id'=> $artistId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération de l'artiste");
}

if(1!== count($artists)){
    handleError("Cet artiste n'existe pas");
}

$artist = $artists[0];

$songs = [];
try{
    $songs=$db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, song.note, album.cover
        FROM song
        INNER JOIN album on album.id=song.album_id
        WHERE song.artist_id = :id
        ORDER BY song.note DESC
        LIMIT 5
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les titres de l'artiste");
}

$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
        SELECT id, name, cover, release_date
        FROM album
        WHERE artist_id = :id
        ORDER BY release_date DESC
        SQL, ['id' => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums de l'artiste");
}

$name = htmlspecialchars($artist["name"]);
$cover = htmlspecialchars($artist["cover"] ?? "");
$biography = htmlspecialchars($artist["biography"] ?? "");
$listeners = formatListeners((int) $artist["monthly_listeners"]);

$songList = "";
foreach ($songs as $song) {
    $songList .= renderSongCard($song);
}
if ($songList === "") {
    $songList = "<p>Aucun titre</p>";
}

$albumList = "";
foreach ($albums as $album) {
    $albumList .= renderAlbumCard($album);
}
if ($albumList === "") {
    $albumList = "<p>Aucun album</p>";
}

$html = <<<HTML
    <div class="page">
        <div class="hero hero-artist">
            <h1>$name</h1>
            <img src="$cover" alt="cover"/>
            <p>$listeners auditeurs mensuels</p>
            <p>$biography</p>
        </div>
        <h2>Top titres</h2>
        <div class="song-list">
            $songList
        </div>
        <h2>Albums</h2>
        <div class="card-grid">
            $albumList
        </div>
    </div>
HTML;

echo new HTMLPage("Lowify - " . $artist["name"])
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();