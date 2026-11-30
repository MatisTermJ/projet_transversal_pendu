<?php
require 'config.php';
require 'functions.php';
theme()
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <head></head>
    <main>
        <?php
           
             if(isset($_POST['Easy'])){
                save_game($dbh);      
            }
        ?>
        <form method="post">
            <button name="retour">Retour</button>
            <button type="submit" name="Easy">Tableau des scores facile</button>
       
        </form>
    </main>
    <footer></footer>
</body>
</html>