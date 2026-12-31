<?php
/**
 * Génère la carte HTML d'un artiste, avec un lien vers sa page
 * @param array $artistData Les données de l'artiste (id, name, cover)
 * @return string Le code HTML de la carte
 */
function renderArtistCard(array $artistData): string {
    $id = (int) $artistData["id"];
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"] ?? "");
    return <<<HTML
        <div class="card card-artist">
            <a href="artist.php?id=$id">
                <img src="$cover" alt="cover" loading="lazy"/>
                <div class="card-title">$name</div>
            </a>
        </div>
    HTML;
}

/**
 * Génère la carte HTML d'un titre
 * @param array $song Les données du titre (id, name, cover, duration, note)
 * @return string Le code HTML de la carte
 */
function renderSongCard(array $song): string {
    $name = htmlspecialchars($song["name"]);
    $cover = htmlspecialchars($song["cover"] ?? "");
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    $playlistLink = renderAddToPlaylistLink((int) $song["id"]);
    return <<<HTML
        <div class="song-row">
            <img src="$cover" alt="cover" loading="lazy"/>
            <div class="song-text">
                <div class="song-name">$name</div>
                <div class="song-info">$duration - note : $note</div>
            </div>
            $playlistLink
        </div>
    HTML;
}

/**
 * Génère la carte HTML d'un album, avec un lien vers sa page
 * @param array $album Les données de l'album (id, name, cover, release_date)
 * @return string Le code HTML de la carte
 */
function renderAlbumCard(array $album): string {
    $id = (int) $album["id"];
    $name = htmlspecialchars($album["name"]);
    $cover = htmlspecialchars($album["cover"] ?? "");
    $year = $album["release_date"]
        ? date("Y", strtotime($album["release_date"]))
        : "année inconnue";
    return <<<HTML
        <div class="card">
            <a href="album.php?id=$id">
                <img src="$cover" alt="cover" loading="lazy"/>
                <div class="card-title">$name ($year)</div>
            </a>
        </div>
    HTML;
}

/**
 * Génère la ligne HTML d'un titre dans la liste d'un album
 * @param array $song Les données du titre (id, name, duration, note)
 * @param string $likeButton Le code HTML du bouton de like, vide pour un visiteur non connecté
 * @return string Le code HTML de la ligne
 */
function renderAlbumSong(array $song, string $likeButton = ""): string {
    $name = htmlspecialchars($song["name"]);
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    $playlistLink = renderAddToPlaylistLink((int) $song["id"]);
    return <<<HTML
        <li class="song-row">
            <div class="song-text">
                <div class="song-name">$name</div>
                <div class="song-info">$duration - note : $note</div>
            </div>
            $likeButton
            $playlistLink
        </li>
    HTML;
}

/**
 * Génère le formulaire du bouton qui ajoute ou retire un like
 * @param int $songId L'identifiant de la chanson
 * @param bool $isLiked Indique si l'utilisateur like déjà la chanson
 * @return string Le code HTML du formulaire
 */
function renderLikeButton(int $songId, bool $isLiked): string {
    $label = $isLiked ? "Ne plus liker" : "Liker";
    return <<<HTML
        <form action="like_song.php" method="post">
            <input type="hidden" name="song_id" value="$songId">
            <button type="submit" class="btn-secondary">$label</button>
        </form>
    HTML;
}

/**
 * Génère la ligne HTML d'un titre liké, avec le bouton pour retirer le like
 * @param array $song Les données du titre (id, name, duration, album_name, artist_name)
 * @return string Le code HTML de la ligne
 */
function renderLikedSong(array $song): string {
    $name = htmlspecialchars($song["name"]);
    $duration = formatDuration((int) $song["duration"]);
    $albumName = htmlspecialchars($song["album_name"]);
    $artistName = htmlspecialchars($song["artist_name"]);
    $likeButton = renderLikeButton((int) $song["id"], true);
    $playlistLink = renderAddToPlaylistLink((int) $song["id"]);
    return <<<HTML
        <li class="song-row">
            <div class="song-text">
                <div class="song-name">$name - $duration</div>
                <div class="song-info">Album : $albumName - Artiste : $artistName</div>
            </div>
            $likeButton
            $playlistLink
        </li>
    HTML;
}

/**
 * Génère la carte HTML d'un album trouvé par la recherche, avec le nom de son artiste
 * @param array $album Les données de l'album (id, name, cover, release_date, artist_name)
 * @return string Le code HTML de la carte
 */
function renderAlbumResult(array $album): string {
    $albumCard = renderAlbumCard($album);
    $artistName = htmlspecialchars($album["artist_name"]);
    return <<<HTML
        <div class="card">
            $albumCard
            <div class="card-subtitle">Artiste : $artistName</div>
        </div>
    HTML;
}

/**
 * Génère la carte HTML d'une chanson trouvée par la recherche
 * @param array $song Les données de la chanson (id, name, duration, note, album_name, artist_name)
 * @return string Le code HTML de la carte
 */
function renderSongResult(array $song): string {
    $name = htmlspecialchars($song["name"]);
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    $albumName = htmlspecialchars($song["album_name"]);
    $artistName = htmlspecialchars($song["artist_name"]);
    $playlistLink = renderAddToPlaylistLink((int) $song["id"]);
    return <<<HTML
        <div class="song-row">
            <div class="song-text">
                <div class="song-name">$name - $duration - note : $note</div>
                <div class="song-info">Album : $albumName - Artiste : $artistName</div>
            </div>
            $playlistLink
        </div>
    HTML;
}

/**
 * Génère la barre de navigation, selon que le visiteur est connecté ou non
 * (la page doit avoir démarré la session)
 * @return string Le code HTML de la barre
 */
function renderNavbar(): string {
    if (isset($_SESSION['user_id'])) {
        $email = htmlspecialchars($_SESSION['user_email'] ?? "");
        $navContent = <<<HTML
            <span class="nav-user">$email</span>
            <a href="liked_songs.php">Titres likés</a>
            <a href="playlists.php">Mes playlists</a>
            <a href="logout.php">Se déconnecter</a>
        HTML;
    } else {
        $navContent = <<<HTML
            <a href="login.php">Se connecter</a>
            <a href="register.php">S'inscrire</a>
        HTML;
    }

    $html = <<<HTML
        <nav class="navbar">
            <a href="index.php" class="nav-home">Accueil</a>
            $navContent
        </nav>
    HTML;

    return $html;
}

/**
 * Génère la ligne HTML d'une playlist, avec un lien vers sa page
 * @param array $playlist Les données de la playlist (id, name, song_count, total_duration)
 * @return string Le code HTML de la ligne
 */
function renderPlaylist(array $playlist): string {
    $id = (int) $playlist["id"];
    $name = htmlspecialchars($playlist["name"]);
    $songCount = (int) $playlist["song_count"];
    $songLabel = $songCount > 1 ? "chansons" : "chanson";
    // si la durée vaut NULL (playlist vide), on la transforme en 0
    $totalDuration = formatTotalDuration((int) $playlist["total_duration"]);
    return <<<HTML
        <li>
            <a href="playlist.php?id=$id">$name</a>
            - $songCount $songLabel - $totalDuration
        </li>
    HTML;
}

/**
 * Génère la ligne HTML d'un titre dans une playlist
 * @param array $song Les données du titre (id, name, duration, note, artist_name)
 * @param int $playlistId L'identifiant de la playlist affichée
 * @return string Le code HTML de la ligne
 */
function renderPlaylistSong(array $song, int $playlistId): string {
    $songId = (int) $song["id"];
    $name = htmlspecialchars($song["name"]);
    $artistName = htmlspecialchars($song["artist_name"]);
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    return <<<HTML
        <li class="song-row">
            <div class="song-text">
                <div class="song-name">$name</div>
                <div class="song-info">$artistName - $duration - note : $note</div>
            </div>
            <form action="remove_from_playlist.php" method="post">
                <input type="hidden" name="playlist_id" value="$playlistId">
                <input type="hidden" name="song_id" value="$songId">
                <button type="submit" class="btn-secondary">Retirer</button>
            </form>
        </li>
    HTML;
}

/**
 * Génère le lien pour ajouter une chanson à une playlist (la page doit avoir démarré la session)
 * @param int $songId L'identifiant de la chanson
 * @return string Le code HTML du lien, vide pour un visiteur non connecté
 */
function renderAddToPlaylistLink(int $songId): string {
    if (!isset($_SESSION['user_id'])) {
        return "";
    } else {
        return <<<HTML
            <a href="add_to_playlist.php?id=$songId" class="playlist-link">Ajouter à une playlist</a>
        HTML;
    }
}