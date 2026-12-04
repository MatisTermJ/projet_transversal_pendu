<<<<<<< HEAD
<?php

    require 'config.php';
    if(isset($_POST['envoie'])){
        if(!empty($_POST['email']) AND !empty($_POST['password'])){
            $email = htmlspecialchars($_POST['email']);
           
            // 1. On cherche l'utilisateur uniquement par son email
            $recupUser = $dbh->prepare('SELECT * FROM users WHERE email = ?');
            $recupUser->execute(array($email));

            $user = $recupUser->fetch();

            // 2. On vérifie le mot de passe avec password_verify
            if($user && password_verify($_POST['password'], $user['password'])){
                
                // 3. On extrait le pseudo directement depuis les données trouvées en base ($user)
                $_SESSION['pseudo'] = $user['pseudo']; 
                $_SESSION['email'] = $email;
                $_SESSION['id'] = (int) $user['id'];
                
                header('Location: index.php');
            }else{
                echo "screugneugneu";
            }
        }else{
            echo "Vous n'avez pas remplie tout les champs.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>tchitcho</title>
</head>
<body >
    <header>
    </header>
    <main>
        <button class="connect_btn">
            <a href="index.php" >Retourner à la home page</a>
        </button>
        <div class="register">
            <form method="POST" align="center">
            
                <label for="pseudo">Email : </label>
                <input type="email" name="email" placeholder="Tanoxy@gmail.com" autocomplete="off"><br>
                <label for="pseudo">Password : </label>
                <input type="password" name="password" placeholder="Password" autocomplete="off"><br>
                <input type="submit" name="envoie">
            </form>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>
=======

<?php

    require 'config.php';
    if(isset($_POST['envoie'])){
        if(!empty($_POST['email']) AND !empty($_POST['password'])){
            $email = htmlspecialchars($_POST['email']);
           
            // 1. On cherche l'utilisateur uniquement par son email
            $recupUser = $dbh->prepare('SELECT * FROM users WHERE email = ?');
            $recupUser->execute(array($email));

            $user = $recupUser->fetch();

            // 2. On vérifie le mot de passe avec password_verify
            if($user && password_verify($_POST['password'], $user['password'])){
                
                // 3. On extrait le pseudo directement depuis les données trouvées en base ($user)
                $_SESSION['pseudo'] = $user['pseudo']; 
                $_SESSION['email'] = $email;
                $_SESSION['id'] = (int) $user['id'];
                
                header('Location: index.php');
            }else{
                echo "screugneugneu";
            }
        }else{
            echo "Vous n'avez pas remplie tout les champs.";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>tchitcho</title>
</head>
<body >
    <header>
    </header>
    <main>
        <button class="connect_btn">
            <a href="index.php" >Retourner à la home page</a>
        </button>
        <div class="register">
            <form method="POST" align="center">
            
                <label for="pseudo">Email : </label>
                <input type="email" name="email" placeholder="Tanoxy@gmail.com" autocomplete="off"><br>
                <label for="pseudo">Password : </label>
                <input type="password" name="password" placeholder="Password" autocomplete="off"><br>
                <input type="submit" name="envoie">
            </form>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>
>>>>>>> 9aa20101e33a03784483e155291b931e81257ea5
