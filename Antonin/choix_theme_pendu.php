<?php
require "config.php";
require "functions.php";
theme(); 


?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <header>
        <form method="POST">
             <button name="retour" class="connect_btn">Retour</button>
        </form>
     </header>
     <main>
        <form method="POST">
           <br>
                <div class="theme_bouton">
                    <button name="Zelda" class="connect_btn theme-zelda"><img src="mojo.jpg" alt="mojo" width=6.25rem class="imgg">Zelda Theme</button><br>
                    <button name="Minecraft" class="connect_btn theme-minecraft"><img src="minecraft.jpg" alt="minecraft" width=6.25rem class="imgg">Minecraft Theme</button><br>
                    <button name="Endfield" class="connect_btn theme-endfield"><img src="endfield1.jpg" alt="endfield" width=6.25rem class="imgg">Arknight : Endfield Theme</button><br>
                </div>
                <br>
                <div class="rule_bouton">
                    <button name="Règles" formaction="rule_pendu.php" class="connect_btn">Game rules</button><br>
                </div>
        </form>
    </main>
</body>
</html>