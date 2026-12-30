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
        <div>
            <a href="artist.php?id=$id">
                <img src="$cover" alt="cover" loading="lazy"/>
                <div>$name</div>
            </a>
        </div>
    HTML;
}

/**
 * Génère la carte HTML d'un titre
 * @param array $song Les données du titre (name, cover, duration, note)
 * @return string Le code HTML de la carte
 */
function renderSongCard(array $song): string {
    $name = htmlspecialchars($song["name"]);
    $cover = htmlspecialchars($song["cover"] ?? "");
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    return <<<HTML
        <div>
            <img src="$cover" alt="cover" loading="lazy"/>
            <div>$name - $duration - note : $note</div>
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
        <div>
            <a href="album.php?id=$id">
                <img src="$cover" alt="cover" loading="lazy"/>
                <div>$name ($year)</div>
            </a>
        </div>
    HTML;
}

/**
 * Génère la ligne HTML d'un titre dans la liste d'un album
 * @param array $song Les données du titre (name, duration, note)
 * @return string Le code HTML de la ligne
 */
function renderAlbumSong(array $song): string {
    $name = htmlspecialchars($song["name"]);
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    return <<<HTML
        <li>$name - $duration - note : $note</li>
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
        <div>
            $albumCard
            <div>Artiste : $artistName</div>
        </div>
    HTML;
}

/**
 * Génère la carte HTML d'une chanson trouvée par la recherche
 * @param array $song Les données de la chanson (name, duration, note, album_name, artist_name)
 * @return string Le code HTML de la carte
 */
function renderSongResult(array $song): string {
    $name = htmlspecialchars($song["name"]);
    $duration = formatDuration((int) $song["duration"]);
    $note = (float) $song["note"];
    $albumName = htmlspecialchars($song["album_name"]);
    $artistName = htmlspecialchars($song["artist_name"]);
    return <<<HTML
        <div>
            <div>$name - $duration - note : $note</div>
            <div>Album : $albumName - Artiste : $artistName</div>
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
            <span>$email</span>
            <a href="logout.php">Se déconnecter</a>
        HTML;
    } else {
        $navContent = <<<HTML
            <a href="login.php">Se connecter</a>
            <a href="register.php">S'inscrire</a>
        HTML;
    }

    $html = <<<HTML
        <nav>
            $navContent
        </nav>
    HTML;

    return $html;
}