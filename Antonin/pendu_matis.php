<?php
    require '../Antonin/config.php';
    require 'functions.php';
   
    difficulty();
    new_word();
    select_word($dbh);
        
                                     
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Hangman</title>
</head>
<body>
    <main>
        <form method="POST">
            <button name="retour" class="connect_btn">Return</button>
        </form>
        
        <?php if(!isset($_SESSION['difficulty']) || isset($_POST['new_word'])){
            difficulty_img();
        }?>
        
        <?php
        if(isset($_SESSION['difficulty'])){
            ?>
            <div class="game-container <?= "theme-" . $_SESSION['theme']?>" >
            <?php

            init($dbh);
            
            if(!isset($_SESSION['word']) || isset($_POST['new_word'])){
                new_game($_SESSION['list_words'], $_SESSION['reveal_letter']);
            }
            // On définit l'id du mot ainsi que les points pour l'export ed fin de partie
            if(!isset($_SESSION['wordId']) or !isset($_SESSION['wordPoint'])){
                $word_param = interrogation_bdd($dbh, 'id, word_point', 'words', 'word', $_SESSION['word']);
                if ($word_param !== false){
                    $_SESSION['wordId'] = $word_param['id'];
                    $_SESSION['wordPoint'] = $word_param['word_point'];
                }
            }

            $word_decomposition = mb_str_split(mb_strtolower($_SESSION['word'], 'UTF-8')); // Tableau lettre du mot
            $_SESSION['word_found'] = array_fill(0, count($word_decomposition), '_'); // Tableau des lettres devinées (affichage)

            if (!isset($_SESSION['letters_found'])) {
                $_SESSION['letters_found'] = [];
            }
            // Si on a submit une lettre : 
            if (isset($_POST['letter_test']) && trim($_POST['letter_test']) !== '') {
                test_letter($word_decomposition);
            }
            // Si on a submit un mot :  
            if(isset($_POST['word_test']) && trim($_POST['word_test']) !== ''){
                test_word($word_decomposition);
            }
            affichage($word_decomposition, $dbh);
        ?>
                        

            <span class="btn_game">
                <form method="POST">
                    <?php if (!isset($_SESSION['victory'])): ?>
                        <div class="input-button">
                            <input type="text" placeholder="pamplemousse" name="word_test">
                            <button name="word_button" class="connect_btn" autocomplete="off">Test the word</button>
                        </div>
                        <div class="input-button">
                            <input type="text" placeholder="A, a, ..." name="letter_test">
                            <button name="letter_button" class="connect_btn" autocomplete="off">Test a letter</button>
                        </div>
                    <?php endif; ?>
                    <div class="game-actions">
                        <button name="new_word" class="connect_btn">New word</button>
                        <?php
                        $user = hello_user($dbh);
                            if ($user && $user['admin'] == 1) {
                        ?>
                        <button name="show_word" class="connect_btn">Show the word</button>
                        <?php }?>
                  </div>
                </form>
                
            </span>
            </div>
        </main>
        <footer>

        </footer>
        
    </body>
    <?php }?> 
</html>