<?php
require 'config.php';
if(isset($_POST['envoie'])){
    if(!empty($_POST['pseudo']) AND !empty($_POST['email']) AND !empty($_POST['password'])){
            $pseudo = htmlspecialchars($_POST['pseudo']);
            $email = htmlspecialchars($_POST['email']);
if(filter_var($email, FILTER_VALIDATE_EMAIL) &&
   preg_match('/\.[a-z]{2,}$/i', $email)){

    echo "Email valide";

} else {

    die("Adresse email invalide");

}

            $mdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $insert = $dbh->prepare('INSERT INTO users(pseudo, email, password)VALUES(?, ?, ?)');
            $insert->execute(array($pseudo, $email, $mdp));
            
            $recupUser = $dbh->prepare('SELECT * FROM users WHERE pseudo = ? AND email = ? AND password = ? ');
            $recupUser->execute(array($pseudo, $email, $mdp));
            if($recupUser->rowCount() > 0 ){
                $_SESSION['pseudo'] = $pseudo;
                $_SESSION['email'] = $email;
                $_SESSION['password'] = $mdp;
                $_SESSION['id'] = $recupUser->fetch()['id'];        
            }
            header('Location: index.php');    
                }else{
                            echo "Vous n'avez pas tout renseigné.";
                    }   
    }
            
?>
<!DOCTYPE html>
<html lang="en">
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
        <button class="connect_btn">
            <a href="index.php" >Return to the principal page</a>
        </button>
        <div class="register">
            <form method="POST" align="center">
                <label for="pseudo">Pseudo : </label>
                <input type="text" name="pseudo" placeholder="Tanoxy" autocomplete="off"></br>
                <label for="pseudo">Email : </label>
                <input type="email" name="email" placeholder="Tanoxy@gmail.com" autocomplete="off"></br>
                <label for="pseudo">Password : </label>
                <input type="password" name="password" placeholder="Password" autocomplete="off"></br>

                <input type="submit" name="envoie">
            </form>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>