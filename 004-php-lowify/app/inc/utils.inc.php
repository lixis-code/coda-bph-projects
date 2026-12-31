<?php
/**
 * Vérifie qu'un mot de passe respecte les règles de sécurité
 * (12 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial)
 * @param string $password Le mot de passe à vérifier
 * @return array La liste des messages d'erreur, vide si le mot de passe est valide
 */
function validatePassword(string $password): array {
    $errors = [];

    if (iconv_strlen($password) < 12) {
        $errors[] = "Le mot de passe doit contenir au moins 12 caractères";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une lettre majuscule";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une lettre minuscule";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre";
    }
    if (!preg_match('/[\W_]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un caractère spécial";
    }

    return $errors;
}

/**
 * Affiche un message d'erreur et arrête le script
 * @param string $message Le message d'erreur à afficher
 */
function handleError(string $message){
    header("Location: error.php?message=" . urlencode($message));
    exit;
}

/**
 * Vérifie qu'une valeur reçue (paramètre d'URL) est un entier
 * @param mixed $input La valeur à vérifier
 * @return int|null L'entier validé, ou null si la valeur n'est pas un entier
 */
function validateIntInput(mixed $input): null|int {
    $sanitized = htmlspecialchars($input ?? "");
    $validatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);

    // si la validation passe, on renvoie l'entier, sinon null
    return $validatedInt !== false ?
        (int) $validatedInt :
        null ;
}

/**
 * Formate un nombre d'auditeurs avec une décimale au plus (1k, 1.5M)
 * @param int $count Le nombre d'auditeurs
 * @return string Le nombre formaté, ou affiché tel quel sous 1000
 */
function formatListeners(int $count): string {
    $thousands=round($count/1000, 1);
    if($thousands>=1000){
        return round($count/1000000, 1).'M';
    }
    if($count>=1000){
        return $thousands.'k';
    }
    return (string)$count;
}

/**
 * Formate une durée en minutes et secondes (mm:ss)
 * @param int $seconde La durée en secondes
 * @return string La durée formatée
 */
function formatDuration(int $seconde): string{
    $minute=intdiv($seconde,60);
    $rest=$seconde%60;
    return sprintf('%02d:%02d', $minute, $rest);
}

/**
 * Formate une durée en heures, minutes et secondes (hh:mm:ss)
 * @param int $seconds La durée en secondes
 * @return string La durée formatée, par exemple 01:02:05
 */
function formatTotalDuration(int $seconds): string {
    $hours = intdiv($seconds, 3600);
    $minutes = intdiv($seconds % 3600, 60);
    $rest = $seconds % 60;
    return sprintf('%02d:%02d:%02d', $hours, $minutes, $rest);
}

/**
 * Vérifie que l'utilisateur est connecté : redirige vers login.php sinon
 */
function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Redirige vers la page d'où vient le formulaire (vers index.php si elle est inconnue)
 */
function redirectBack(): void {
    $referer = $_SERVER['HTTP_REFERER'] ?? "";
    $refererHost = parse_url($referer, PHP_URL_HOST);
    $currentHost = parse_url("http://" . ($_SERVER['HTTP_HOST'] ?? ""), PHP_URL_HOST);

    // on ne revient que sur une page de notre propre site
    if (!is_string($refererHost) || $refererHost !== $currentHost) {
        $referer = "index.php";
    }

    header("Location: " . $referer);
    exit;
}

/**
 * Vérifie l'identifiant d'une chanson reçu d'un formulaire ou de l'URL
 * Redirige vers error.php si l'identifiant est invalide ou si la chanson n'existe pas
 * @param DatabaseManager $db La connexion à la base de données
 * @param mixed $input L'identifiant reçu
 * @return int L'identifiant d'une chanson qui existe
 */
function getValidSongId(DatabaseManager $db, mixed $input): int {
    $songId = is_string($input) ? validateIntInput($input) : null;
    if ($songId === null) {
        handleError("Chanson non trouvée");
    }

    $songs = [];
    try{
        $songs=$db->executeQuery(<<<SQL
            SELECT id
            FROM song
            WHERE id = :id
        SQL, ['id' => $songId]);
    } catch (PDOException $e) {
        handleError("Erreur lors de la recherche de la chanson");
    }

    if (count($songs) !== 1) {
        handleError("Chanson non trouvée");
    }

    return $songId;
}

/**
 * Vérifie l'identifiant d'une playlist reçu d'un formulaire ou de l'URL
 * Redirige vers error.php si l'identifiant est invalide, si la playlist n'existe pas
 * ou si elle n'appartient pas à l'utilisateur connecté
 * @param DatabaseManager $db La connexion à la base de données
 * @param mixed $input L'identifiant reçu
 * @return int L'identifiant d'une playlist de l'utilisateur connecté
 */
function getValidPlaylistId(DatabaseManager $db, mixed $input): int {
    $playlistId = is_string($input) ? validateIntInput($input) : null;
    if ($playlistId === null) {
        handleError("Playlist non trouvée");
    }

    $playlists = [];
    try{
        $playlists=$db->executeQuery(<<<SQL
            SELECT id
            FROM playlist
            WHERE id = :id AND user_id = :userId
        SQL, ['id' => $playlistId, 'userId' => $_SESSION['user_id']]);
    } catch (PDOException $e) {
        handleError("Erreur lors de la recherche de la playlist");
    }

    if (count($playlists) !== 1) {
        handleError("Playlist non trouvée");
    }

    return $playlistId;
}
