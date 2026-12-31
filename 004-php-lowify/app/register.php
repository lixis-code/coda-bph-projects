<?php
session_start();

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

// si un utilisateur est déjà connecté, on le sort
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

$error=[];
$email="";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Email : validé par filter_var, sans htmlspecialchars
    // $email garde la saisie pour l'affichage, $canonicalEmail sert à la vérification et à la base
    $email= is_string($_POST["email"] ?? null) ? $_POST["email"] : "";
    $canonicalEmail= strtolower(trim($email));

    // Mot de passe : jamais affiché, donc pas de htmlspecialchars
    // Il est seulement haché ici, puis comparé avec password_verify à la connexion
    $password= is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $confirm= is_string($_POST["confirm"] ?? null) ? $_POST["confirm"] : "";

    if(filter_var($canonicalEmail, FILTER_VALIDATE_EMAIL) === false){
        $error[]="L'adresse email est invalide";
    } else {
        $userExists=[];
        try{
            $userExists = $db->executeQuery(<<<SQL
                SELECT id
                FROM user
                WHERE email = :email
            SQL, ['email'=> $canonicalEmail]);
        } catch (PDOException $e){
            handleError("Erreur lors de la vérification de l'utilisateur");
        }
        
        if(count($userExists) > 0){
            $error[]="Un utilisateur avec cette adresse email existe déjà";
        }
    }
    if($password === ""){
        $error[]="Le mot de passe est obligatoire";
    } else {
        $error= array_merge($error, validatePassword($password));
    }
    if($confirm === "" || $confirm !== $password){
        $error[]="Confirmation du mot de passe invalide";
    }

    if(count($error) === 0){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try{
            $db->executeUpdate(<<<SQL
                INSERT INTO user (email, password)
                VALUES (:email, :password)
            SQL, ['email'=> $canonicalEmail, 'password'=> $hashedPassword]);
        } catch (PDOException $e){
            handleError("Erreur lors de la création de l'utilisateur");
        }
        header("Location: login.php?registered=1");
        exit;
    }
}

$errorList = "";
foreach ($error as $message) {
    $errorList .= "<li>" . htmlspecialchars($message) . "</li>\n";
}
if ($errorList !== "") {
    $errorList = "<ul class=\"error-list\">\n$errorList</ul>\n";
}

// ne sert qu'à l'affichage de l'email
$safeEmail = htmlspecialchars($email);

$html = <<<HTML
    <div class="page page-form">
        <h1>Créer un compte</h1>
        $errorList
        <form action="register.php" method="post" class="form">
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="$safeEmail" autocomplete="email" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
            </div>
            <div>
                <label for="confirm">Confirmer le mot de passe</label>
                <input type="password" id="confirm" name="confirm" autocomplete="new-password" required>
            </div>
            <button type="submit">Créer mon compte</button>
        </form>
    </div>
HTML;

echo new HTMLPage("Lowify - Inscription")
    ->addStylesheet("css/style.css")
    ->addContent(renderNavbar())
    ->addContent($html)
    ->render();