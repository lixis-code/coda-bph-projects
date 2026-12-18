<?php
require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

$db=null;
try{
    $db=new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e){
    handleError("impossible de se connecter a la base de donner");
}

$artists = [];
try{
    $artists=$db->executeQuery(<<<SQL
        SELECT *
        FROM artist
    SQL);
} catch (PDOException $e) {
    handleError("erreur lors de la recuperation des artistes");
}

$artistList="";
foreach($artists as $artist){
    $artistList .= renderArtistCard($artist);
}

$html = <<<HTML
    <div class="container mt-2">
        <h1>artistes</h1>
        <ul>
            $artirtsList
        </ul>
    </div>
HTML;

echo new HTMLpage("Lowify - Artistes")
    ->addContent($html)
    ->render();