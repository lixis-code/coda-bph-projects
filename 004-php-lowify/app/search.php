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

// recherche absente, vide ou qui n'est pas du texte : retour à l'accueil
$query = $_GET["query"] ?? "";
if (!is_string($query) || trim($query) === "") {
    header("Location: index.php");
    exit;
}
$query = trim($query);

// % et _ sont des jokers pour LIKE : on les neutralise pour chercher le texte exact
$searchPattern = "%" . addcslashes($query, "%_\\") . "%";

$artists = [];
try{
    $artists=$db->executeQuery(<<<SQL
        SELECT id, name, cover
        FROM artist
        WHERE name LIKE :search
        ORDER BY name
    SQL, ['search' => $searchPattern]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche des artistes");
}

$albums = [];
try{
    $albums=$db->executeQuery(<<<SQL
        SELECT album.id, album.name, album.cover, album.release_date, artist.name AS artist_name
        FROM album
        INNER JOIN artist ON artist.id = album.artist_id
        WHERE album.name LIKE :search
        ORDER BY album.name
    SQL, ['search' => $searchPattern]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche des albums");
}

$songs = [];
try{
    $songs=$db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, song.note, album.name AS album_name, artist.name AS artist_name
        FROM song
        INNER JOIN album ON album.id = song.album_id
        INNER JOIN artist ON artist.id = song.artist_id
        WHERE song.name LIKE :search
        ORDER BY song.name
    SQL, ['search' => $searchPattern]);
} catch (PDOException $e) {
    handleError("Erreur lors de la recherche des chansons");
}

$artistList = "";
foreach ($artists as $artist) {
    $artistList .= renderArtistCard($artist);
}
if ($artistList === "") {
    $artistList = "<p>Aucun artiste trouvé</p>";
}

$albumList = "";
foreach ($albums as $album) {
    $albumList .= renderAlbumResult($album);
}
if ($albumList === "") {
    $albumList = "<p>Aucun album trouvé</p>";
}

$songList = "";
foreach ($songs as $song) {
    $songList .= renderSongResult($song);
}
if ($songList === "") {
    $songList = "<p>Aucune chanson trouvée</p>";
}

// la recherche vient de l'URL : on l'échappe avant de l'afficher (faille XSS)
$safeQuery = htmlspecialchars($query);

$html = <<<HTML
    <div class="page">
        <h1>Résultats pour « $safeQuery »</h1>
        <a href="index.php">Retour à l'accueil</a>
        <h2>Artistes</h2>
        <div class="card-grid">
            $artistList
        </div>
        <h2>Albums</h2>
        <div class="card-grid">
            $albumList
        </div>
        <h2>Chansons</h2>
        <div class="song-list">
            $songList
        </div>
    </div>
HTML;

echo new HTMLPage("Lowify - Recherche")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();