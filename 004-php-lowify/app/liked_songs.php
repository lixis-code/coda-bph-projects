<?php
session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

requireLogin();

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

$songs = [];
try{
    $songs=$db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, album.name AS album_name, artist.name AS artist_name
        FROM song_like
        INNER JOIN song ON song.id = song_like.song_id
        INNER JOIN album ON album.id = song.album_id
        INNER JOIN artist ON artist.id = song.artist_id
        WHERE song_like.user_id = :userId
        ORDER BY song_like.liked_at DESC
    SQL, ['userId' => $_SESSION['user_id']]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des titres likés");
}

$songList = "";
foreach ($songs as $song) {
    $songList .= renderLikedSong($song);
}
if ($songList === "") {
    $songList = "<li>Aucun titre liké</li>";
}

$html = <<<HTML
    <div class="page">
        <h1>Titres likés</h1>
        <ul class="song-list">
            $songList
        </ul>
    </div>
HTML;

echo new HTMLPage("Lowify - Titres likés")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();