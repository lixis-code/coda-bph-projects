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
        $errors[] = "Le mot de passe doit contenir au moins 12 caractères.";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une lettre majuscule.";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une lettre minuscule.";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre.";
    }
    if (!preg_match('/[\W_]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un caractère spécial.";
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