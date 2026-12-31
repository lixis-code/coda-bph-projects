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

$playlistId = getValidPlaylistId($db, $_GET["id"] ?? null);

$playlists = [];
try{
    $playlists=$db->executeQuery(<<<SQL
        SELECT playlist.id, playlist.name,
            COUNT(song.id) AS song_count,
            SUM(song.duration) AS total_duration
        FROM playlist
        LEFT JOIN playlist_song ON playlist_song.playlist_id = playlist.id
        LEFT JOIN song ON song.id = playlist_song.song_id
        WHERE playlist.id = :id
        GROUP BY playlist.id
    SQL, ['id' => $playlistId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération de la playlist");
}

if (count($playlists) !== 1) {
    handleError("Playlist non trouvée");
}

$playlist = $playlists[0];

$songs = [];
try{
    $songs=$db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, song.note, artist.name AS artist_name
        FROM playlist_song
        INNER JOIN song ON song.id = playlist_song.song_id
        INNER JOIN artist ON artist.id = song.artist_id
        WHERE playlist_song.playlist_id = :id
        ORDER BY playlist_song.added_at ASC
    SQL, ['id' => $playlistId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des titres de la playlist");
}

$playlistName = htmlspecialchars($playlist["name"]);
$songCount = (int) $playlist["song_count"];
$songLabel = $songCount > 1 ? "chansons" : "chanson";
$totalDuration = formatTotalDuration((int) $playlist["total_duration"]);

$songList = "";
foreach ($songs as $song) {
    $songList .= renderPlaylistSong($song, $playlistId);
}
if ($songList === "") {
    $songList = "<li>Aucun titre</li>";
}

$html = <<<HTML
    <div class="page">
        <h1>$playlistName</h1>
        <p>$songCount $songLabel - $totalDuration</p>
        <ol class="song-list">
            $songList
        </ol>
        <form action="delete_playlist.php" method="post">
            <input type="hidden" name="playlist_id" value="$playlistId">
            <button type="submit" class="btn-danger">Supprimer la playlist</button>
        </form>
        <a href="playlists.php">Retour à mes playlists</a>
    </div>
HTML;

echo new HTMLPage("Lowify - " . $playlist["name"])
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();