<?php
require 'config.php';
require 'functions.php';
$errors = array();
register_page(PDO $dbh);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
    </header>
    <main>
        <button class="connect_btn">
            <a href="index.php" >Return to the principal page</a>
        </button>
        <div class="register">
            <form method="POST" align="center">
                <?php foreach($errors as $error): ?>
                    <p role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endforeach; ?>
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