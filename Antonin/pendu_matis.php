<?php
    require '../Antonin/config.php';
    require 'functions.php';
    try{
        $query = $dbh->query("SELECT id, word, difficulty, theme FROM words");
        $parties = $query->fetchAll(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
    }


    //Bouton de choix de thèmes
        if(isset($_POST['Easy'])){
            $_SESSION['difficulty'] = 'easy';
        }elseif(isset($_POST['Medium'])){
            $_SESSION['difficulty'] = 'medium';
        }elseif(isset($_POST['Hard'])){
            $_SESSION['difficulty'] = 'hard';
        }
        if(isset($_POST['retour'])){
            unset($_SESSION['difficulty'], $_SESSION['word']);
            header('Location: choix_theme_pendu.php');
        }
        if(isset($_POST['new_word'])){
            unset($_SESSION['difficulty'], $_SESSION['word']);
        }
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>jean du jeu</title>
</head>
<body>
    <main>
        <form method="POST">
            <button name="retour" class="connect_btn">Retour</button>
        </form>

        <?php if(!isset($_SESSION['difficulty']) || isset($_POST['new_word'])){
            difficulty_img();
          }
        
        
        // Voir pour les caractères spéciaux, pour les points, pour le message de fin, pour le début en révélant X lettres, garder l'historique de parties en insérant chaque parties dans la base de données...  
        if(isset($_SESSION['difficulty'])){
                        if ($_SESSION['difficulty'] === 'Easy'){
                            $reveal_letter = 2;
                        }elseif ($_SESSION['difficulty'] === 'Medium'){
                            $reveal_letter = 1;
                        }else{
                            $reveal_letter = null;
                        }
                        
                        if (!isset($_SESSION['theme'])){
                            $_SESSION['theme'] = 'Zelda';
                        }
                        if (!isset($_SESSION['tries_remaining'])) {
                            $_SESSION['tries_remaining'] = 7;
                        }
                        
                        // On récupère la liste des mots pour faire un tirage aléatoire

                        if(!isset($_SESSION['userId'])){    
            $users = interrogation_bdd($dbh, 'id', 'users', 'pseudo', $_SESSION['pseudo']);
            if ($users !== false) {
                $_SESSION['userId'] = $users['id'];
            }}

        init($dbh);
        
        if(!isset($_SESSION['word']) || isset($_POST['new_word'])){
            new_game($_SESSION['list_words'], $_SESSION['reveal_letter']);
        }
        if(!isset($_SESSION['wordId']) or !isset($_SESSION['wordPoint'])){
            $word_param = interrogation_bdd($dbh, 'id, word_point', 'words', 'word', $_SESSION['word']);
            if ($word_param !== false){
                $_SESSION['wordId'] = $word_param['id'];
                $_SESSION['wordPoint'] = $word_param['word_point'];
            }
        }

        $word_decomposition = mb_str_split(mb_strtolower($_SESSION['word'], 'UTF-8'));
        $_SESSION['word_found'] = array_fill(0, count($word_decomposition), '_');

        if (!isset($_SESSION['letters_found'])) {
            $_SESSION['letters_found'] = [];
        }

        if (isset($_POST['letter_test'])) {
            $letter = mb_strtolower(trim($_POST['letter_test']), 'UTF-8');

            if (mb_strlen($letter, 'UTF-8') === 1) {
                if(in_array($letter, $word_decomposition, true)){
                    if(!in_array($letter, $_SESSION['letters_found'], true)) {
                        $_SESSION['letters_found'][] = $letter;
                        $_SESSION['alphabet'][$letter] = "green";
                        $_SESSION['tries'][$letter] = "green";
                    }
                }else{
                    if (!isset($_SESSION['tries'][$letter])) {
                        $_SESSION['tries'][$letter] = 'red';
                        $_SESSION['tries_remaining'] -= 1;
                    }
                    $_SESSION['alphabet'][$letter] = 'red';
                }  
            }
        }
        if (isset($_POST['word_test']) && trim($_POST['word_test']) !== ''){
            $guess = mb_strtolower(trim($_POST['word_test']), 'UTF-8');
            $secret_word = mb_strtolower(trim($_SESSION['word']), 'UTF-8');

            if ($guess === $secret_word){
                $_SESSION['letters_found'] = array_values(array_unique($word_decomposition));
                echo "Bravo, tu as trouvé le mot !<br>";
                $_SESSION['tries'][$guess] = "green";
                $_SESSION['victory'] = 1;
                $_SESSION['wordPoint'] += 5; // Valeur arbitraire à changer
            } else {
                echo "Ce n'est pas le bon mot.<br>";
                if (!isset($_SESSION['tries'][$guess])){
                    $_SESSION['tries'][$guess] = "red";
                    if ($_SESSION['tries_remaining'] - 2 <= 0){
                        $_SESSION['tries_remaining'] = 0;
                    }else{
                        $_SESSION['tries_remaining'] -= 2;
                    }
                }
            }
        }

        $word_found = [];

        foreach ($word_decomposition as $character) {
            if (in_array($character, $_SESSION['letters_found'], true)) {
                $word_found[] = $character;
            } else {
                $word_found[] = '_';
            }
        }

        echo implode(' ', $word_found) . '<br>';
        if (!in_array('_', $word_found, true)) {
            echo "Bravo, tu as trouvé le mot !";
        }
        if ($_SESSION['tries_remaining'] == 0){
            echo "Vous avez perdu !";
        }
        foreach($_SESSION['alphabet'] as $letter => $couleur){
            echo '<span class="letter_' . ($couleur ?? 'black') . '">' . htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') . ' </span>';
        }
        echo '<h4> Essais restant : ' . $_SESSION['tries_remaining'] . '/7</h4>';
        echo '<h4> Essais : </h4>';
        foreach($_SESSION['tries'] as $letter => $couleur){
            echo '<span class="letter_' . ($couleur ?? 'black') . '">' . htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') . ' </span>';
        }
        if(isset($_SESSION['victory'])){
            echo count($_SESSION['tries']);
            export_bdd($dbh, $_SESSION['userId'], $_SESSION['wordId'], $_SESSION['difficulty'], count($_SESSION['tries']), $_SESSION['victory'], $_SESSION['wordPoint']);
        }else{
            end_game($_SESSION['tries_remaining']);
        }

                        if(isset($_POST['show_word'])){
                            echo '<h3 class="game_text">' . $_SESSION['word'];
                        }
                        ?>
                        

                        <span class="btn_game">
                            <form method="POST">
                                <?php if ($_SESSION['tries_remaining'] > 0): ?>
                                    <input type="text" placeholder="pamplemousse" name="word_test">
                                    <button name="word_button" class="connect_btn">Tester le mot</button><br>

                                    <input type="text" placeholder="A, a, ..." name="letter_test">
                                    <button name="letter_button" class="connect_btn">Tester la lettre</button><br>
                                <?php endif; ?>
                                <form method="POST">
                                    <button name="new_word" class="connect_btn">Nouveau mot</button>
                                </form>
                            </form>
                            

                            <?php
                            $user = hello_user($dbh);
                                if ($user && $user['admin'] == 1) {
                            ?>
                                <form method="POST">
                                    <button name="show_word" class="connect_btn">Montrer le mot</button>
                                </form>
                            <?php }?>
                        </span>
                    </main>
                    <footer>

                    </footer>
                    
                </body>
    <?php }?> 
</html>