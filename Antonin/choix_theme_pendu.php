<?php
require "config.php";
require "functions.php";
theme(); 
$user = hello_user(  $dbh);

if(isset($_POST['table_demand_visual'])){
    header('Location:new_word_visual_table_for_admin.php');
}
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
                    <button  name="Zelda" class="connect_btn"><img src="mojo.jpg" alt="mojo" width=100px class="imgg">Thème mot Zelda</button><br>
                    <button  name="Minecraft" class="connect_btn"> <img src="minecraft.jpg" alt="minecraft"width=100px class="imgg">Thème mot Minecraft</button><br>
                    <button  name="Endfield" class="connect_btn"><img src="endfield1.jpg" alt="endfield"width=100px class="imgg">Thème mot endfield</button><br>
                </div>
                <br>
                <div class="rule_bouton">
                    <button name="Règles" formaction="rule_pendu.php" class="connect_btn"><img src="logo-regles-de-jeux.jpg" alt="logo-regles-de-jeux" width=100px class="imgg">Règles du jeu du pendu</button><br>
                </div>

                <?php if ($user && $user['admin'] == 1): ?>
        
                <div>
                    <button name="new_word" class="connect_btn new_btn_word">Add new world</button>
                </div>
                <?php endif;?>
                <div class="new_word_btn">
                <?php 
                    if(isset($_POST['new_word_send'])){
                   //bouton ajouter un mot
                        $theme_for_new_word = $_POST['new_word_in_theme'] ?? '';
                        $new_word_in_theme = '';
                            switch ($theme_for_new_word){
                                case "zelda_new_word":
                                    $new_word_in_theme = "zelda";
                                    break;
                                case "minecraft_new_word":
                                    $new_word_in_theme = "minecraft";
                                    break;
                                case "endfield_new_word":
                                    $new_word_in_theme = "endfield";
                                    break;
                            }
                        $difficulty_for_new_word = $_POST['new_word_in_difficulty'] ?? '';
                        $new_word_in_difficulty = '';
                            switch ($difficulty_for_new_word){
                                case "easy_new_word":
                                    $new_word_in_difficulty = "easy";
                                    $points_for_new_word = "3";
                                    break;
                                case "medium_new_word":
                                    $new_word_in_difficulty = "medium";
                                    $points_for_new_word = "5";
                                    break;
                                case "hard_new_word":
                                    $new_word_in_difficulty = "hard";
                                    $points_for_new_word = "10";
                                    break;
                            }                      
                            
                     $new_word = trim($_POST['new_word'] ?? '');      
                    if ($new_word_in_theme !== '' && $new_word_in_difficulty !== '' && $new_word !== '') {
                            $insert = $dbh->prepare('INSERT INTO words_in_waiting(word_waiting, theme_waiting, difficulty_waiting, points_waiting)VALUES(?, ?, ?, ?)');
                            $insert->execute(array($new_word, $new_word_in_theme, $new_word_in_difficulty, $points_for_new_word));                               
                    }
                    }
                    //fin ajout de mot

                    
                    ?>
        
                    <nav class="add_word">
                        <form method="POST">
                                    <button class="connect_btn">close</button>
                                <select name="new_word_in_theme" class="choose_for_new_word">
                                    <option>-----Choice the theme of your new word !-------</option>
                                    <option value="zelda_new_word">Zelda</option>
                                    <option value="minecraft_new_word">Minecraft</option>
                                    <option value="endfield_new_word">Endfield</option>
                                </select>
                                <select name="new_word_in_difficulty" class="choose_for_new_word">
                                    <option>-----Choice the difficulty of your new word !-------</option>
                                    <option value="easy_new_word">facile</option>
                                    <option value="medium_new_word">moyen</option>
                                    <option value="hard_new_word">difficile</option>
                                </select>
                            
                            <input type="text" placeholder="Mot a injecter" name="new_word" class="new_word_string">
                            <button name="new_word_send" class="connect_btn">Send</button>
                        </form>
                    </nav>
                
                <?php
                if ($user && $user['admin'] == 1):
                ?>
                <form method="POST">
                    <button name="table_demand_visual" class="connect_btn">See the new ask for new words !</button>
                </form>
                <?php endif;?>
        </form>
    </div>
    </main>
</body>
</html>