<?php
session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

// si un utilisateur est déjà connecté, on le redirige vers index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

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

$error="";
$email="";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email= is_string($_POST["email"] ?? null) ? $_POST["email"] : "";
    $canonicalEmail= strtolower(trim($email));
    $password= is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    $users=[];
    try{
        $users=$db->executeQuery(<<<SQL
            SELECT id, email, password
            FROM user
            WHERE email = :email
        SQL, ['email'=> $canonicalEmail]);
    } catch (PDOException $e){
        handleError("Erreur lors de la recherche de l'utilisateur");
    }

    if(count($users) !== 1 || !password_verify($password, $users[0]["password"])){
        $error="Email ou mot de passe incorrect";
    } else {
        // nouvel identifiant de session
        session_regenerate_id(true);
        $_SESSION['user_id']= $users[0]["id"];
        $_SESSION['user_email']= $users[0]["email"];
        header("Location: index.php");
        exit;
    }
}

// message après une inscription réussie
$successMessage = "";
if (($_GET["registered"] ?? "") === "1") {
    $successMessage = "<p class=\"success-message\">Votre compte a été créé, vous pouvez vous connecter</p>\n";
}

$errorMessage = "";
if ($error !== "") {
    $errorMessage = "<p class=\"error-message\">" . htmlspecialchars($error) . "</p>\n";
}

// ne sert qu'à l'affichage de l'email
$safeEmail = htmlspecialchars($email);

$html = <<<HTML
    <div class="page page-form">
        <h1>Se connecter</h1>
        $successMessage
        $errorMessage
        <form action="login.php" method="post" class="form">
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="$safeEmail" autocomplete="email" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </div>
HTML;

echo new HTMLPage("Lowify - Connexion")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();