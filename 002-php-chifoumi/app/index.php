<?php
$choix = ["pierre", "feuille", "ciseaux", "lezard", "spock"];
$regles = [
    "pierre"  => ["ciseaux", "lezard"],
    "feuille" => ["pierre", "spock"],
    "ciseaux" => ["feuille", "lezard"],
    "lezard"  => ["feuille", "spock"],
    "spock"   => ["pierre", "ciseaux"],
];
$choixJoueur = htmlspecialchars($_GET["player"] ?? "");
$choixPHP = "";
$resultat = "";
$error="";
$inviteJoueur="";
$winJoueur=(int)htmlspecialchars($_GET["winJ"] ?? 0);
$winPHP=(int)htmlspecialchars($_GET["winP"] ?? 0);
$egaliter=(int)htmlspecialchars($_GET["draw"] ?? 0);
$nbPartie=(int)htmlspecialchars($_GET["nbP"] ?? 0);

if($choixJoueur!=="" && false===in_array($choixJoueur, $choix)){
    $error="<p>Une erreur est survenu</p>";
}

if($choixJoueur===""){
    $inviteJoueur="<p>Choississez une option</p>";
} else {
    $choixPHP=$choix[array_rand($choix)];
    $resultat = match (true) {
        $choixJoueur===$choixPHP=> "egaliter",
        in_array($choixPHP, $regles[$choixJoueur], true) => "gagné",
        default => "perdu",
    };
    $nbPartie+=1; 
    switch($resultat){
        case "egaliter" : $egaliter+=1; break;
        case "gagné" : $winJoueur+=1; break;
        case "perdu" : $winPHP+=1; break;
        default : break;
    }
}
$stats = htmlspecialchars(http_build_query([
    "nbP"  => $nbPartie,
    "winJ" => $winJoueur,
    "winP" => $winPHP,
    "draw" => $egaliter,
]));

$html = <<<HTML
<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pierre, Feuille, Ciseaux</title>
        <style> 
            body {
                font-family: Arial, sans-serif;
                text-align: center;
                background-color: #f4f4f4;
                margin: 40px;
            }
            .zones {
                display: flex;
                justify-content: center;
                gap: 30px;
                margin: 30px 0;
            }
            .zone {
                background: #fff;
                border: 2px solid #333;
                border-radius: 8px;
                padding: 20px;
                width: 200px;
                min-height: 60px;
            }
            #resultat {
                font-size: 1.5em;
                font-weight: bold;
                margin: 20px 0;
                min-height: 1.5em;
            }
            .choix {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .choix div {
                display: inline-block;
            }

            .choix a {
                display: inline-block;
                font-family: Arial, sans-serif;
                font-size: 1em;
                padding: 10px 20px;
                margin: 5px;
                background-color: #efefef;
                color: #000;
                text-decoration: none;
                border: 1px solid #333;
                border-radius: 5px;
                cursor: pointer;
            }

            .choix a:hover {
                background-color: #e0e0e0;
            }

            .choix a:active {
                background-color: #d0d0d0;
            }
            .reset {
                background-color: #c0392b;
                color: #fff;
                border: none;
            }
            .choix a.reset {
                background-color: #c0392b;
                color: #fff;
                border: none;
                padding: 11px 21px;
            }

            .choix a.reset:hover {
                background-color: #a93226;
            }

            .choix a.reset:active {
                background-color: #922b21;
            }
        </style>
    </head>
    <body>
        <h1>Jeu Pierre, Feuille, Ciseaux</h1>
        $error
        <div class="zones">
            <div class="zone" id="choix-joueur">
                <h2>Joueur</h2>
                <p>$choixJoueur</p>
                <p>victoire : $winJoueur</p>
            </div>
            <div class="zone" id="stat">
                <h2>Stats</h2>
                <p>nombre de parti jouer : $nbPartie</p>
                <p>nombre d'egaliter : $egaliter</p>
            </div>
            <div class="zone" id="choix-php">
                <h2>PHP</h2>
                <p>$choixPHP</p>
                <p>victoire : $winPHP</p>
            </div>
        </div>
        $inviteJoueur

        <!-- Zone du résultat -->
        <div id="resultat">$resultat</div>

        <!-- Boutons de choix -->
        <div class="choix">
            <div><a href="/?player=pierre&$stats">✊ Pierre</a></div>
            <div><a href="/?player=feuille&$stats">✋ Feuille</a></div>
            <div><a href="/?player=ciseaux&$stats">✌️ Ciseaux</a></div>
            <div><a href="/?player=lezard&$stats">🦎 Lézard</a></div>
            <div><a href="/?player=spock&$stats">🖖 Spock</a></div>
        </div>
        <!-- Bouton de réinitialisation -->
        <div class="choix">
            <div>
                <a href="/" class="reset">Reset</a>
            </div>
        </div>

    </body>
</html>
HTML;
echo $html;