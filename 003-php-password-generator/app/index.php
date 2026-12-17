<?php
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

        <!-- Résultat -->
        <div class="result">
            <input type="text" id="password" name="password" value="Xk9#mP2!vL7q" readonly>
            <button type="button" class="btn-copy" title="Copier">Copier</button>
        </div>

        <!-- Options -->
        <form class="options" action="" method="post">
            <div class="field">
                <label for="length">Longueur</label>
                <div class="range">
                    <input type="range" id="length" name="length" min="6" max="64" value="16">
                    <input type="number" name="length_value" min="6" max="64" value="16">
                </div>
            </div>

            <fieldset>
                <legend>Caractères à inclure</legend>

                <label class="check">
                    <input type="checkbox" name="uppercase" checked>
                    <span>Majuscules (A-Z)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="lowercase" checked>
                    <span>Minuscules (a-z)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="numbers" checked>
                    <span>Chiffres (0-9)</span>
                </label>
                <label class="check">
                    <input type="checkbox" name="symbols">
                    <span>Symboles (!@#$%)</span>
                </label>
            </fieldset>

            <!-- Indicateur de force (statique pour l'instant) -->
            <div class="strength">
                <span>Force :</span>
                <div class="bar"><div class="bar-fill strong"></div></div>
                <span class="label">Fort</span>
            </div>

            <button type="submit" class="btn-generate">Générer</button>
        </form>
    </main>
</body>
</html>
HTML;

echo $html;