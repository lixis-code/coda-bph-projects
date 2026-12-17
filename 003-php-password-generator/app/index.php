<?php
const DEFAULT_PASSWORD_SIZE = 10;
const MIN_PASSWORD_SIZE = 8;
const MAX_PASSWORD_SIZE = 42;

/**
 * Retourne un caractère choisi au hasard dans une chaîne.
 * 
 * @param string $characters Chaîne dans laquelle choisir le caractère.
 *               Elle ne doit pas être vide.
 *
 * @return string Un caractère de $characters, choisi au hasard.
 */
function generateRandomCharacter(string $characters): string
{
    $randomIndex = random_int(0, strlen($characters) - 1);
    return $characters[$randomIndex];
}

/**
 * Génère un mot de passe aléatoire selon les types de caractères demandés.
 *
 * @param int $size         Longueur du mot de passe. Doit être supérieure ou égale
 *                          au nombre de types activés, sinon le mot de passe
 *                          sera plus long que demandé.
 * @param int $hasUpperCase 1 pour inclure des majuscules (A-Z), 0 sinon.
 * @param int $hasLowerCase 1 pour inclure des minuscules (a-z), 0 sinon.
 * @param int $hasNumbers   1 pour inclure des chiffres (0-9), 0 sinon.
 * @param int $hasSymbols   1 pour inclure des symboles (!@#$%...), 0 sinon.
 *
 * @return string Le mot de passe généré, non échappé : il faut appliquer
 *                htmlspecialchars() avant de l'afficher dans du HTML.
 */
function generatePassword(int $size, int $hasUpperCase, int $hasLowerCase, int $hasNumbers, int $hasSymbols): string
{
    $password = "";

    // Tableau des séquences de caractères autorisées
    $sequences = [];

    if ($hasUpperCase === 1) {
        $sequences[] = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    }
    if ($hasLowerCase === 1) {
        $sequences[] = "abcdefghijklmnopqrstuvwxyz";
    }
    if ($hasNumbers === 1) {
        $sequences[] = "0123456789";
    }
    if ($hasSymbols === 1) {
        $sequences[] = '!@#$%^&*()-_=+[]{};:,.<>?/';
    }

    // Au moins un caractère de chaque type coché
    foreach ($sequences as $sequence) {
        $password .= generateRandomCharacter($sequence);
    }

    // On complète jusqu'à la taille demandée
    $loopLimit = $size - count($sequences);
    for ($i = 1; $i <= $loopLimit; $i++) {
        $randomSequence = $sequences[random_int(0, count($sequences) - 1)];
        $password .= generateRandomCharacter($randomSequence);
    }

    // On mélange pour que les caractères obligatoires ne soient pas toujours au début
    return str_shuffle($password);
}

$hasLowerCase = 1;
$hasUpperCase = 1;
$hasNumbers = 1;
$hasSymbols = 1;
$size = DEFAULT_PASSWORD_SIZE;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasLowerCase = (int) htmlspecialchars($_POST["hasLowerCase"] ?? "0");
    $hasUpperCase = (int) htmlspecialchars($_POST["hasUpperCase"] ?? "0");
    $hasNumbers = (int) htmlspecialchars($_POST["hasNumbers"] ?? "0");
    $hasSymbols = (int) htmlspecialchars($_POST["hasSymbols"] ?? "0");
    $size = (int) htmlspecialchars($_POST["size"] ?? DEFAULT_PASSWORD_SIZE);
}

$size = max(MIN_PASSWORD_SIZE, min(MAX_PASSWORD_SIZE, $size));

$password = "";
$errorMessage = "";

if ($hasUpperCase === 0 && $hasLowerCase === 0 && $hasNumbers === 0 && $hasSymbols === 0) {
    $errorMessage = "Veuillez cocher au moins un type de caractères.";
} else {
    $password = generatePassword($size, $hasUpperCase, $hasLowerCase, $hasNumbers, $hasSymbols);
}

// Échappement : le mot de passe peut contenir < > & "
$safePassword = htmlspecialchars($password);

$errorHtml = $errorMessage !== "" ? "<p class=\"error\">{$errorMessage}</p>" : "";

$lowerCaseChecked = $hasLowerCase === 1 ? "checked" : "";
$upperCaseChecked = $hasUpperCase === 1 ? "checked" : "";
$numbersChecked = $hasNumbers === 1 ? "checked" : "";
$symbolsChecked = $hasSymbols === 1 ? "checked" : "";

$minSize = MIN_PASSWORD_SIZE;
$maxSize = MAX_PASSWORD_SIZE;

$html = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de mot de passe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Générateur de mot de passe</h1>

        <form class="options" action="/" method="post" autocomplete="off">

            <!-- Résultat -->
            <div class="result">
                <input type="text" id="password" value="{$safePassword}" placeholder="Votre mot de passe" readonly>
                <button type="button" id="btn-copy" class="btn-copy" title="Copier">Copier</button>
            </div>
            {$errorHtml}

            <!-- Longueur -->
            <div class="field">
                <label for="size">Longueur</label>
                <div class="range">
                    <input type="range" id="size" name="size" min="{$minSize}" max="{$maxSize}" value="{$size}" oninput="this.nextElementSibling.value = this.value">
                    <input type="number" min="{$minSize}" max="{$maxSize}" value="{$size}" oninput="this.previousElementSibling.value = this.value">
                </div>
            </div>

            <!-- Types de caractères -->
            <fieldset>
                <legend>Caractères à inclure</legend>

                <label class="check">
                    <input type="checkbox" name="hasUpperCase" value="1" {$upperCaseChecked}>
                    <span>Majuscules (A-Z)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="hasLowerCase" value="1" {$lowerCaseChecked}>
                    <span>Minuscules (a-z)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="hasNumbers" value="1" {$numbersChecked}>
                    <span>Chiffres (0-9)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="hasSymbols" value="1" {$symbolsChecked}>
                    <span>Symboles (!@#$%)</span>
                </label>
            </fieldset>

            <button type="submit" name="generate" class="btn-generate">Générer</button>
        </form>
    </main>
    <script>
        const copyButton = document.getElementById('btn-copy');
        const passwordInput = document.getElementById('password');

        copyButton.addEventListener('click', function () {
            // Rien à copier (par exemple quand aucune case n'est cochée)
            if (passwordInput.value === '') {
                return;
            }

            navigator.clipboard.writeText(passwordInput.value)
                .then(function () {
                    copyButton.textContent = 'Copié !';
                    setTimeout(function () {
                        copyButton.textContent = 'Copier';
                    }, 1500);
                })
                .catch(function () {
                    copyButton.textContent = 'Erreur';
                });
        });
    </script>
</body>
</html>
HTML;

echo $html;