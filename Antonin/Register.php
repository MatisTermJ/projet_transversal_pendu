<?php
require 'config.php';
$errors = array();

if(isset($_POST['envoie'])){
    $pseudo = isset($_POST['pseudo']) ? trim($_POST['pseudo']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if($pseudo === '' || $email === '' || $password === ''){
        $errors[] = "Vous n'avez pas tout renseigné.";
    } else {
        if(!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/\.[a-z]{2,}$/i', $email)){
            $errors[] = "Adresse email invalide.";
        }

        #RGPD MDP
        if(preg_match('/^.{8,}$/us', $password) !== 1
            || preg_match('/[A-Z]/', $password) !== 1
            || preg_match('/[a-z]/', $password) !== 1
            || preg_match('/[0-9]/', $password) !== 1
            || preg_match('/[^a-zA-Z0-9]/', $password) !== 1){
            $errors[] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";
        }
        #----------------------------------------------------------------------------------------------------------------------


        #anti doublon pseudo et email
        if(empty($errors)){
            $checkPseudo = $dbh->prepare('SELECT 1 FROM users WHERE pseudo = ? LIMIT 1');
            $checkPseudo->execute(array($pseudo));
            if($checkPseudo->fetchColumn()){
                $errors[] = "Ce pseudo est déjà pris.";
            }

            $checkEmail = $dbh->prepare('SELECT 1 FROM users WHERE email = ? LIMIT 1');
            $checkEmail->execute(array($email));
            if($checkEmail->fetchColumn()){
                $errors[] = "Cette adresse email est déjà utilisée.";
            }
        }
        #----------------------------------------------------------------------------------------------------------------------

        if(empty($errors)){
            $mdp = password_hash($password, PASSWORD_DEFAULT);
            $insert = $dbh->prepare('INSERT INTO users(pseudo, email, password) VALUES(?, ?, ?)');
            $insert->execute(array($pseudo, $email, $mdp));

            $_SESSION['pseudo'] = $pseudo;
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $mdp;
            $_SESSION['id'] = (int) $dbh->lastInsertId();

            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body >
    <header>
    </header>
    <main>
        <button>
            <a href="homepage.php">Retourner a la home page</a>
        </button>
        <div class="register">
            <form method="POST" align="center">
                <?php foreach($errors as $error): ?>
                    <p role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endforeach; ?>
                <label for="pseudo">Pseudo : </label>
                <input type="text" id="pseudo" name="pseudo" placeholder="Ex: Tyché" autocomplete="off" value="<?php echo isset($_POST['pseudo']) ? htmlspecialchars($_POST['pseudo'], ENT_QUOTES, 'UTF-8') : ''; ?>" required><br>
                <label for="email">Email : </label>
                <input type="email" id="email" name="email" placeholder="Ex: Tyché@gmail.com" autocomplete="off" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" required><br>
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" placeholder="Mot de passe" autocomplete="new-password" minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}" title="8 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial." required><br>
                <input type="submit" name="envoie"value="Créer le compte">
            </form>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>