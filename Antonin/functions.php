<?php

  function theme(){
            if (isset($_POST['Zelda'])){
                $_SESSION['theme'] = 'zelda';
                header('Location: pendu_matis.php');
            }elseif(isset($_POST['Minecraft'])){
                $_SESSION['theme'] = 'minecraft';
                header('Location: pendu_matis.php');           
            }elseif(isset($_POST['Endfield'])){
                $_SESSION['theme'] = 'endfield';
                header('Location: pendu_matis.php');    
            }elseif(isset($_POST['retour'])){
                header('Location: index.php');
            }
          }
    function connect(){
        if(isset($_POST['connect'])){
        header('Location: Connexion.php');
    }
    }
    function choix_de_jeu($games) {
    if (!empty($games)) {
        if (!isset($_SESSION['id_games'])) {
            $_SESSION['id_games'] = (int) $games[0]['id_games'];
        }
        if (isset($_POST['bouton'])) {
            $_SESSION['id_games'] = ($_SESSION['id_games'] % count($games)) + 1;
        }
    }
}

function game($games) {
    if (isset($_POST['pendu']) && isset($_SESSION['id_games'])) {
        foreach ($games as $game) {
            if ($game['id_games'] == $_SESSION['id_games']) {
                header('Location: ' . $game['page_link']);
                exit;
            }
        }
    }
}
    

    function register(){
        if(isset($_POST['register'])){
        header('Location: Register.php');
    }
    }
    function deconnect(){
       if(isset($_POST['deco'])){
        unset($_SESSION['pseudo']);
    }
    }
    function hello_user($dbh){
        if (!isset($_SESSION['pseudo'])) {
        return false;
    }
        $query = $dbh->prepare("SELECT admin FROM users WHERE pseudo = ?");
        $query->execute([$_SESSION['pseudo']]);
        return $query->fetch();
    }
    function difficulty_img(){
        if(isset($_SESSION['theme'])){
            ?>
            <div class="difficulties-container <?= "theme-" . $_SESSION['theme']?>" >
                <form method="POST" name="diff">
                    <button name="Easy" class="difficulty difficulty-easy">
                        <img src="<?= img_check("images/" . $_SESSION['theme'] . "_easy")?>" width=18.125rem class="imgg">
                        <h2>Difficulty Easy</h2>
                    </button>
                    <button name="Medium" class="difficulty difficulty-medium">
                        <img src="<?= img_check("images/" . $_SESSION['theme'] . "_medium")?>" width=8.125rem class="imgg">
                        <h2>Difficulty Medium</h2>
                    </button>
                    <button name="Hard" class="difficulty difficulty-hard">
                        <img src="<?= img_check("images/" . $_SESSION['theme'] . "_hard")?>" width=8.125rem class="imgg">
                        <h2>Difficulty Hard</h2>
                    </button>
                </form>
            </div>
            <?php
        }
    }
    function img_check($chemin){
        if(is_file($chemin . '.png')){
            return $chemin . '.png';
        }elseif(is_file($chemin . '.jpg')){
            return $chemin . '.jpg';
        }else{
            echo "L'image donnée en argument n'existe ni en .png ni en .jpg";
        }
    }

    function arrow(){
        if(isset($_POST['arrow'])){

        }
    }
    function game_list(PDO $dbh){
                        $query = $dbh->prepare("SELECT name, description, page_link, id_games, image_link FROM list_of_game");
                        $query->execute();
                        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    function word_recup(PDO $dbh){
            try{
            $query = $dbh->query("SELECT id, word, difficulty, theme, word_point FROM words");
            $parties = $query->fetchAll(PDO::FETCH_ASSOC);
            }catch (PDOException $e) {
            die("Erreur lors de la récupération des données : " . $e->getMessage());
            }
    }
    

    function save_game(PDO $dbh, bool $victory) {
    $userId = $_SESSION['id'] ?? $_SESSION['user_id'] ?? null;
    if (!$userId || !isset($_SESSION['word']) || !empty($_SESSION['game_saved'])) {
        return;
    }

    $word = interrogation_bdd($dbh, 'id, word_point', 'words', 'word', $_SESSION['word']);
    if (!$word) {
        return;
    }

    $points   = $victory ? (int) $word['word_point'] : -5;
    $attempts = 7 - (int) ($_SESSION['tries_remaining'] ?? 7);

    export_bdd(
        $dbh,
        (int) $userId,
        (int) $word['id'],
        $_SESSION['difficulty'] ?? 'easy',
        $attempts,
        $victory ? 1 : 0,
        $points
    );

    $_SESSION['game_saved'] = true;
}


    function interrogation_bdd($dbh, $select, $table, $where, $arg){
    try{
        $query = $dbh->prepare("SELECT $select FROM $table WHERE $where = ?");
        $query->execute([$arg]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }catch (PDOException $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
    }
}

function score_board($dbh, string $difficulty, string $theme) {
    $query = $dbh->prepare("
        SELECT
            users.id AS user_id,
            users.pseudo,
            games.difficulty,
            words.theme,
            SUM(games.points) AS points
        FROM games
        JOIN users ON users.id = games.user_id
        JOIN words ON words.id = games.word_id
        WHERE games.difficulty = ? AND words.theme = ?
        GROUP BY users.id, users.pseudo, games.difficulty, words.theme
        ORDER BY points DESC
    ");
    $query->execute([$difficulty, $theme]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function new_word_board($dbh) {
    $query = $dbh->prepare("
        SELECT
            id,
            word_waiting,
            theme_waiting,
            difficulty_waiting
        FROM words_in_waiting
        ORDER BY id DESC
    ");
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}


function init($dbh){
   
    if (!isset($_SESSION['tries_remaining'])) {
        $_SESSION['tries_remaining'] = 7;
    }

    if ($_SESSION['difficulty'] === 'easy'){
        $_SESSION['reveal_letter'] = 2;
    }elseif ($_SESSION['difficulty'] === 'medium'){
        $_SESSION['reveal_letter'] = 1;
    }else{
        $_SESSION['reveal_letter'] = null;
    }
    if(isset($_SESSION['difficulty'])){
       if (!isset($_SESSION['previous_difficulty']) || !isset($_SESSION['previous_theme'])) {
            $_SESSION['list_words'] = null;
        } elseif ($_SESSION['previous_difficulty'] !== $_SESSION['difficulty'] || $_SESSION['previous_theme'] !== $_SESSION['theme']) {
            $_SESSION['list_words'] = null;
        }

$_SESSION['previous_difficulty'] = $_SESSION['difficulty'];
$_SESSION['previous_theme'] = $_SESSION['theme'];
    }
    if(!isset($_SESSION['list_words'])){
        $query = $dbh->prepare("SELECT word FROM words WHERE difficulty = ? AND theme = ?");
        $query->execute([$_SESSION['difficulty'], $_SESSION['theme']]);
        $_SESSION['list_words'] = $query->fetchAll(PDO::FETCH_COLUMN);
    }
    
}


function new_game($words, $reveal_letter){
    if (count($words) > 0) {
        $_SESSION['word'] = $words[random_int(0, count($words) - 1)];
        $word_decomposition = mb_str_split(mb_strtolower($_SESSION['word'], 'UTF-8'));
        $_SESSION['letters_found'] = [];
        $_SESSION['alphabet'] = array_fill_keys(range('a', 'z'), null);
        $_SESSION['tries'] = [];
        $_SESSION['tries_remaining'] = 7;
        $_SESSION['victory'] = null;
        $_SESSION['wordId'] = null;
        $_SESSION['wordPoint'] = null;

        // On révèle ou non des lettres
        
        if ($reveal_letter !== null){
            $wd = $word_decomposition;
            for ($i = 0; $i < $reveal_letter; $i++){
                $l = $wd[array_rand($wd)];
                $wd = array_values(array_filter($wd, fn($element) => $element !== $l)); //On enlève les occurences de la lettre du tableau
                $_SESSION['letters_found'][] = $l;
                $_SESSION['alphabet'][$l] = "green";
            }
        }
    }
}

function end_game($tries){
    if($tries <= 0){
        $_SESSION['victory'] = 0;
        $_SESSION['wordPoint'] = -5;
    }
}

function export_bdd($dbh, $user_id, $word_id, $difficulty, $attemps, $victory, $points){
    try{
        $query = $dbh->prepare("INSERT INTO games(user_id, word_id, difficulty, attempts, victory, points, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $query->execute([
            $user_id,
            $word_id,
            $difficulty,
            $attemps,
            $victory,
            $points
        ]);
    }catch (PDOException $e) {
    die("Erreur lors de l'exportation des données : " . $e->getMessage());
    
    }
    $_SESSION['list_words'] = null;
}







function coeur(){
     if(isset($_SESSION['theme']) && $_SESSION['theme'] == 'zelda'){
                            for ($i=0; $i < $_SESSION['tries_remaining'] ; $i++) { 
                            ?>
                            <img src="heart_zelda.png" alt="zelda coeur de l'infinie UwU" width=4%> 
                        <?php }}
                        
                        if(isset($_SESSION['theme']) && $_SESSION['theme'] == 'minecraft'){
                            for ($i=0; $i < $_SESSION['tries_remaining'] ; $i++) { 
                            ?>
                            <img src="Mineraft_heart.png" alt="zelda coeur de l'infinie UwU" width=4%>
                             
                        <?php }}

                        if(isset($_SESSION['theme']) && $_SESSION['theme'] == 'endfield'){
                            for ($i=0; $i < $_SESSION['tries_remaining'] ; $i++) { 
                            ?>
                            <img src="hearth AKE.png" alt="endfield coeur de l'infinie UwU" width=4%>
                             
                        <?php }}
}

function test_letter($word_decomposition){
    $letter = mb_strtolower(trim($_POST['letter_test']), 'UTF-8'); // Met l'entrée en minuscule
    if (mb_strlen($letter, 'UTF-8') === 1) { // On vérifie qu'il y a qu'une seule lettre
        if(in_array($letter, $word_decomposition, true)){ // On vérifie que cette lettre est présente dans le tableau qui décompose le mot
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
    }else{
        echo "Il faut mettre qu'une seule lettre";
    }
}
function test_word($word_decomposition){
    $guess = mb_strtolower(trim($_POST['word_test']), 'UTF-8');
    $secret_word = mb_strtolower(trim($_SESSION['word']), 'UTF-8');

    if($guess === $secret_word){
        $_SESSION['letters_found'] = array_values(array_unique($word_decomposition));
        $_SESSION['tries'][$guess] = "green";
        $_SESSION['victory'] = 1;
        $_SESSION['wordPoint'] += 5; // Valeur arbitraire à changer
    }else{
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

function affichage($word_decomposition, $dbh){
    
    $word_found = [];

    foreach ($word_decomposition as $character) {
        if (in_array($character, $_SESSION['letters_found'], true)) {
            $word_found[] = $character;
        } else {
            $word_found[] = '_';
        }
    }?>
    <div class="hearts">
    <?php
    coeur();
    echo "<br>";
    ?>
    </div>
    <div class="mot-pendu">
    <?php
    echo implode(' ', $word_found) . '<br>'; // Affichage du mot
    ?>
    </div>
    <div>
    <?php
    echo '<br>';
    foreach($_SESSION['alphabet'] as $letter => $couleur){
        echo '<span class="letter_' . ($couleur ?? 'black') . '">' . htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') . ' </span>';
    }?>
    </div>
    <div>
    <?php
    echo '<h4> Tries : </h4>';
    foreach($_SESSION['tries'] as $letter => $couleur){
        echo '<span class="letter_' . ($couleur ?? 'black') . '">' . htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') . ' </span>';
    }?>
    </div>
    <div>
    <?php
    if(isset($_POST['show_word'])){
        echo '<h3 class="game_text">' . $_SESSION['word'];
    }?>
    </div>
    <div class="game-result">
    <?php
    
    end_game($_SESSION['tries_remaining']);
    if(isset($_SESSION['victory'])){
        export_bdd($dbh, $_SESSION['id'], $_SESSION['wordId'], $_SESSION['difficulty'], count($_SESSION['tries']), $_SESSION['victory'], $_SESSION['wordPoint']);
    }
    
    if (!in_array('_', $word_found, true)) {
        echo "<br>Congrats, you found the word !";
    }elseif ($_SESSION['tries_remaining'] == 0){ // Si on a plus de vie on perd la partie    
        echo "<br>You lose !";
    }
    ?>
    </div>
    <?php
}

?>