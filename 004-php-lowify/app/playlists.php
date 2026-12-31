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

$playlists = [];
try{
    $playlists=$db->executeQuery(<<<SQL
        SELECT playlist.id, playlist.name,
            COUNT(song.id) AS song_count,
            SUM(song.duration) AS total_duration
        FROM playlist
        LEFT JOIN playlist_song ON playlist_song.playlist_id = playlist.id
        LEFT JOIN song ON song.id = playlist_song.song_id
        WHERE playlist.user_id = :userId
        GROUP BY playlist.id
        ORDER BY playlist.created_at DESC, playlist.id DESC
    SQL, ['userId' => $_SESSION['user_id']]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des playlists");
}

$playlistList = "";
foreach ($playlists as $playlist) {
    $playlistList .= renderPlaylist($playlist);
}
if ($playlistList === "") {
    $playlistList = "<li>Aucune playlist</li>";
}

$html = <<<HTML
    <div class="page">
        <h1>Mes playlists</h1>
        <ul class="playlist-list">
            $playlistList
        </ul>
        <h2>Nouvelle playlist</h2>
        <form action="create_playlist.php" method="post" class="inline-form">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" maxlength="255" required>
            <button type="submit">Créer</button>
        </form>
    </div>
HTML;

echo new HTMLPage("Lowify - Mes playlists")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();