<?php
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
    // on nettoie l'input
    $sanitized = htmlspecialchars($input ?? "");

    // on valide que c'est un entier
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