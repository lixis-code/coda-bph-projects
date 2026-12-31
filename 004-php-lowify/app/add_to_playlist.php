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

// ajoute la chanson à la playlist
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $songId = getValidSongId($db, $_POST["song_id"] ?? null);
    $playlistId = getValidPlaylistId($db, $_POST["playlist_id"] ?? null);
    $params = ['playlistId' => $playlistId, 'songId' => $songId];

    $existingSongs = [];
    try{
        $existingSongs=$db->executeQuery(<<<SQL
            SELECT song_id
            FROM playlist_song
            WHERE playlist_id = :playlistId AND song_id = :songId
        SQL, $params);
    } catch (PDOException $e) {
        handleError("Erreur lors de la vérification de la playlist");
    }

    if (count($existingSongs) > 0) {
        handleError("Cette chanson est déjà dans la playlist");
    }

    try{
        $db->executeUpdate(<<<SQL
            INSERT INTO playlist_song (playlist_id, song_id)
            VALUES (:playlistId, :songId)
        SQL, $params);
    } catch (PDOException $e) {
        handleError("Erreur lors de l'ajout à la playlist");
    }

    header("Location: playlist.php?id=" . $playlistId);
    exit;
}

$songId = getValidSongId($db, $_GET["id"] ?? null);

$songs = [];
$playlists = [];
try{
    $songs=$db->executeQuery(<<<SQL
        SELECT name
        FROM song
        WHERE id = :id
    SQL, ['id' => $songId]);

    $playlists=$db->executeQuery(<<<SQL
        SELECT id, name
        FROM playlist
        WHERE user_id = :userId
        ORDER BY name ASC
    SQL, ['userId' => $_SESSION['user_id']]);
} catch (PDOException $e) {
    handleError("Erreur lors de la préparation du formulaire");
}

if (count($songs) !== 1) {
    handleError("Chanson non trouvée");
}

$songName = htmlspecialchars($songs[0]["name"]);

$playlistOptions = "";
foreach ($playlists as $playlist) {
    $optionId = (int) $playlist["id"];
    $optionName = htmlspecialchars($playlist["name"]);
    $playlistOptions .= "<option value=\"$optionId\">$optionName</option>\n";
}

if ($playlistOptions === "") {
    $content = <<<HTML
        <p>Vous n'avez encore aucune playlist</p>
        <a href="playlists.php">Créer une playlist</a>
    HTML;
} else {
    $content = <<<HTML
        <form action="add_to_playlist.php" method="post" class="form">
            <input type="hidden" name="song_id" value="$songId">
            <label for="playlist_id">Playlist</label>
            <select id="playlist_id" name="playlist_id" required>
                $playlistOptions
            </select>
            <button type="submit">Ajouter</button>
        </form>
    HTML;
}

$html = <<<HTML
    <div class="page page-form">
        <h1>Ajouter à une playlist</h1>
        <p>Chanson : $songName</p>
        $content
    </div>
HTML;

echo new HTMLPage("Lowify - Ajouter à une playlist")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();