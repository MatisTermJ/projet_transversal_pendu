<?php

  function theme(){
            if (isset($_POST['Zelda'])){
                $_SESSION['theme'] = 'zelda';
                header('Location: pendu_matis.php');
              
                ?>
                <div class ="background">
                </div>
           <?php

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
    };
    function game($games){
    if (isset($_POST['pendu'])) {
        foreach ($games as $game) {
            if ($game['id'] == $_SESSION['id']) {
                header('Location: ' . $game['page_link']);
                exit;
            }
        }
    }
}
    function choix_de_jeu($games){
        if(isset($_POST['bouton'])){
            $_SESSION['id'] = $_SESSION['id'] % count($games) + 1;
        }
    };

    function register(){
        if(isset($_POST['register'])){
        header('Location: Register.php');
    }
    };
    function deconnect(){
       if(isset($_POST['deco'])){
        unset($_SESSION['pseudo']);
    }
    };
    function hello_user($dbh){
        if (!isset($_SESSION['pseudo'])) {
        return false;
    }
        $query = $dbh->prepare("SELECT admin FROM users WHERE pseudo = ?");
        $query->execute([$_SESSION['pseudo']]);
        return $query->fetch();
    }
    function difficulty_img(){
        if(isset($_SESSION['theme']) && $_SESSION['theme']=='zelda'){
             ?>
            <div class="difficulty" >
                <form method="POST" name="diff">
                    <button name="Easy" class="connect_btn"><img src="zelda_peacful.jpg" alt="zelda" width=120px class="imgg"></button>
                    <button name="Medium" class="connect_btn"><img src="medium_zelda.jpg" alt="medium zelda" width=130px class="imgg"></button>
                    <button name="Hard" class="connect_btn"><img src="hard_zelda.jpg" alt="hard zelda" width=70px class="imgg"></button>
                </form>
            </div>
             <?php
        }

        if(isset($_SESSION['theme']) && $_SESSION['theme']=='minecraft'){
             ?>
            <div class="difficulty" >
                <form method="POST" name="diff">
                    <button name="Easy" class="connect_btn"><img src="minecraft_peaceful.jpg" alt="zelda" width=120px class="imgg"></button>
                    <button name="Medium" class="connect_btn"><img src="minecraft_medium.jpg" alt="medium zelda" width=130px class="imgg"></button>
                    <button name="Hard" class="connect_btn"><img src="minecraft_hard.jpg" alt="hard zelda" width=70px class="imgg"></button>
                </form>
            </div>
             <?php
        }

        if(isset($_SESSION['theme']) && $_SESSION['theme']=='endfield'){
             ?>
            <div class="difficulty" >
                <form method="POST" name="diff">
                    <button name="Easy" class="connect_btn"><img src="minecraft_peacful.jpg" alt="zelda" width=120px class="imgg"></button>
                    <button name="Medium" class="connect_btn"><img src="minecraft_medium.jpg" alt="medium zelda" width=130px class="imgg"></button>
                    <button name="Hard" class="connect_btn"><img src="minecraft_hard.jpg" alt="hard zelda" width=70px class="imgg"></button>
                </form>
            </div>
             <?php
        }
    }

    function arrow(){
        if(isset($_POST['arrow'])){

        }
    }
    function game_list(PDO $dbh){
                        $query = $dbh->prepare("SELECT name, description, page_link, id FROM list_of_game");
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
    function save_game(PDO $dbh, bool $victory){
                $query = $dbh->prepare("SELECT id FROM users WHERE pseudo=?");
                $query->execute([$_SESSION['pseudo']]);
                $users = $query->fetchColumn();

                $query = $dbh->prepare("SELECT id, word_point FROM words WHERE word=?");
                $query->execute([$_SESSION['word']]);
                $word = $query->fetch(PDO::FETCH_ASSOC);
                         
                    $points   = $victory ? (int) $word['word_point'] : 0;
                    $attempts = 7 - $_SESSION['tries_remaining'];

                    $q = $dbh->prepare("
                        INSERT INTO games (user_id, word_id, difficulty, attempts, victory, points, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, NOW())
                    ");
                    $q->execute([$users, $word['id'], $_SESSION['difficulty'], $attempts, $victory ? 1 : 0, $points]);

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

function init($dbh){
    if (!isset($_SESSION['difficulty'])){
        $_SESSION['difficulty'] = 'Medium';
    }
    if (!isset($_SESSION['theme'])){
        $_SESSION['theme'] = 'Zelda';
    }
    if (!isset($_SESSION['tries_remaining'])) {
        $_SESSION['tries_remaining'] = 7;
    }

    if ($_SESSION['difficulty'] === 'Easy'){
        $_SESSION['reveal_letter'] = 2;
    }elseif ($_SESSION['difficulty'] === 'Medium'){
        $_SESSION['reveal_letter'] = 1;
    }else{
        $_SESSION['reveal_letter'] = null;
    }
    if(!isset($_SESSION['list_words']) or count($_SESSION['list_words']) <= 0){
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

}

?>