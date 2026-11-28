<?php
require 'config.php';
require 'functions.php';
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
                 $recupScore = $dbh->prepare('SELECT * FROM scoreboard WHERE difficulty = "facile"');
                 $recupScore -> execute();
                while($score = $recupScore->fetch()){
                
                    {echo "Le pseudo = " . $score['pseudo'] . "/";
                    echo "Les points =" . $score['points'] . "/";
                    echo "La difficulté = " . $score['difficulty'] . "<br>"; }       
            }}

        ?>
            
   
        <form method="post">
            <button type="submit"><a href="Choix_Jeu.php">Retour</a></button>
            <button type="submit" name="Easy">Tableau des scores facile</button>
       
        </form>
    </main>
    <footer></footer>
</body>
</html>