<?php
require "config.php";
require "functions.php";
theme(); 
$user = hello_user(  $dbh);
$word_error = '';
form_for_new_word();
$show_form = $_SESSION['show_form_new_word'] ?? false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theme selection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <header>
        <form method="POST">
             <button name="retour" class="connect_btn">Return</button>
        </form>
     </header>
     <main>
        <form method="POST">
           <br>
                <div class="theme_bouton">
                    <button name="Zelda" class="connect_btn theme-zelda"><img src="images/mojo.jpg" alt="mojo" width="180" class="imgg">Zelda Theme</button><br>
                    <button name="Minecraft" class="connect_btn theme-minecraft"><img src="images/minecraft.jpg" alt="minecraft" width="180" class="imgg">Minecraft Theme</button><br>
                    <button name="Endfield" class="connect_btn theme-endfield"><img src="images/endfield1.jpg" alt="endfield" width="180" class="imgg">Arknight : Endfield Theme</button><br>
                </div>
                <br>
                <div class="rule_bouton">
                    <button name="Règles" formaction="rule_pendu.php" class="connect_btn">Game rules</button><br>
                </div>

                <?php if ($user && $user['admin'] == 1): ?>
        
                <div>
                    <button name="new_word_add" class="connect_btn new_btn_word">Add new world</button>
                </div>
                <?php endif;?>
                <div class="new_word_btn">
                <?php 
                    if(isset($_POST['new_word_send'])){
                  
                        add_new_word_btn($dbh);
                    }
                    

                    if($show_form){
                    ?>
                    
                    <nav class="add_word">
                        <form method="POST">
                                    <button class="connect_btn" name="close_btn">close</button>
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
                            
                            <input type="text" placeholder="Word right here" name="new_word" class="new_word_string">
                            <?php if ($word_error !== ''): ?>
                                <p role="alert"><?= htmlspecialchars($word_error, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                            <button name="new_word_send" class="connect_btn">Send</button>
                        </form>
                    </nav>
                
                <?php
                if ($user && $user['admin'] == 1):
                ?>
                <form method="POST">
                    <button name="table_demand_visual" class="connect_btn">See the new ask for new words !</button>
                </form>
                <?php endif;
                }?>
        </form>
    </div>
    </main>
</body>
</html>