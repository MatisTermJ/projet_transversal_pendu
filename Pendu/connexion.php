<?php
    require 'config.php';
    require 'functions.php';
    connexion($dbh);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Register page</title>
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
            
                <label for="pseudo">Email : </label>
                <input type="email" name="email" placeholder="Tanoxy@gmail.com" autocomplete="off"><br>
                <label for="pseudo">Password : </label>
                <input type="password" name="password" placeholder="Password" autocomplete="off"><br>
                <input type="submit" name="envoie" value="Submit">
            </form>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>