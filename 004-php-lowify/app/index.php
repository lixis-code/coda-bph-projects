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

// les 5 artistes les plus écoutés
$trendingArtists = [];
try{
    $trendingArtists=$db->executeQuery(<<<SQL
        SELECT id, name, cover
        FROM artist
        ORDER BY monthly_listeners DESC
        LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes populaires");
}

// les 5 albums les plus récents
$latestAlbums = [];
try{
    $latestAlbums=$db->executeQuery(<<<SQL
        SELECT id, name, cover, release_date
        FROM album
        ORDER BY release_date DESC
        LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des dernières sorties");
}

// les 5 albums les mieux notés : la sous-requête calcule la note moyenne de chaque album
$topAlbums = [];
try{
    $topAlbums=$db->executeQuery(<<<SQL
        SELECT album.id, album.name, album.cover, album.release_date
        FROM album
        INNER JOIN (
            SELECT album_id, AVG(note) AS average_note
            FROM song
            GROUP BY album_id
        ) AS album_rating ON album_rating.album_id = album.id
        ORDER BY album_rating.average_note DESC
        LIMIT 5
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des albums les mieux notés");
}

$trendingList = "";
foreach ($trendingArtists as $artist) {
    $trendingList .= renderArtistCard($artist);
}
if ($trendingList === "") {
    $trendingList = "<p>Aucun artiste</p>";
}

$latestList = "";
foreach ($latestAlbums as $album) {
    $latestList .= renderAlbumCard($album);
}
if ($latestList === "") {
    $latestList = "<p>Aucun album</p>";
}

$topList = "";
foreach ($topAlbums as $album) {
    $topList .= renderAlbumCard($album);
}
if ($topList === "") {
    $topList = "<p>Aucun album</p>";
}

$html = <<<HTML
    <div class="page">
        <h1>Lowify</h1>
        <form action="search.php" method="get" class="inline-form">
            <label for="query">Rechercher</label>
            <input type="search" id="query" name="query" placeholder="Artiste, album ou chanson" required>
            <button type="submit">Rechercher</button>
        </form>
        <a href="artists.php">Voir tous les artistes</a>
        <h2>Top trending</h2>
        <div class="card-grid">
            $trendingList
        </div>
        <h2>Top sorties</h2>
        <div class="card-grid">
            $latestList
        </div>
        <h2>Top albums</h2>
        <div class="card-grid">
            $topList
        </div>
    </div>
HTML;

echo new HTMLPage("Lowify - Accueil")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();