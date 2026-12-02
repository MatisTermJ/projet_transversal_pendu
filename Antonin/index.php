
<?php
    require 'config.php';   
    require 'functions.php';
    connect();
    register();
    deconnect();

    
    $games = game_list($dbh);
    $user = hello_user($dbh);  

        if (!isset($_SESSION['id_games']) || $_SESSION['id_games'] < 1 || $_SESSION['id_games'] > count($games)) {
            $_SESSION['id_games'] = 1;
        }
    game($games);
    choix_de_jeu($games);

    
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
        <div class="game_choice">
            <div class="Title">
                <h1> Bienvenue sur le site de jeu vidéo Tyché !</h1>
            </div>
            <div class="bouton_connection">
                <?php if(!isset($_SESSION['pseudo'])){?>
                <form method="POST">
                    <button name="connect"  class="connect_btn">Se connecter</button>
                    <button name="register" class="connect_btn">S'enregistrer</button>
                <?php }?>
                    
                </form>
                <?php if(isset($_SESSION['pseudo'])){?>
                <form method="POST">
                    <button name="deco"  class="connect_btn">Déconnexion</button>
                </form>
                <?php }?>
            
            <?php 
                
            if(isset($_SESSION['pseudo'])){


                        if(isset($_POST['scored'])){
                        ?>
                        <div class="scoreTable">
                            <form method="POST">
                                <button><a href="TableScore.php" class="connect_btn">Pendu score</a></button>
                                <button class="connect_btn">Star wars score</button>
                                <button class="connect_btn">Diddy score</button>
                            </form>
                        </div>
                        <?php
                        }
                        ?>                  
                    <form method="POST">
                            <button name="scored" class="connect_btn">Voir les scores !</button>
                    </form>
            </div>        

        </div>       
    </header>
    <main>                  
                <div class="Test_css">
                    <?php echo "Bonjour " . htmlspecialchars($_SESSION['pseudo']) . "<br>";?>  
                    <h2 class="title">Catalogue de jeu !</h2>
                </div>
                
                <div class="game">
                        <form method="POST">
                            <button name="pendu" class="game_btn">
                                    <div>
                                        <img src="Pendu.jpg" alt="zizou" class="imgg">
                                    </div>
                                    <div class="choice">  
                                        <span>
                                            <?php
                                                foreach($games as $game){
                                                    if($game['id_games'] == $_SESSION['id_games']){
                                                    echo htmlspecialchars($game['name']) . "<br>";          
                                                    echo htmlspecialchars($game['description']);
                                                    }
                                                } 
                                            ?>
                                        </span>
                                    </div> 
                            </button>
                            
                        </form>
                        <form method="POST">
                            <button name="bouton">flèche</button>  
                        </form>
                    
                </div>  
                  
    </main>
    <footer class="foter">
            <?php
                    if ($user && $user['admin'] == 1) {         
                ?>
                <div class="game_button">
                    <form method="POST">
                        <button class="connect_btn">Ajouter un jeu !</button>
                    </form>
                </div>
                <?php }?>
            <?php }?>
    </footer>
    
    
</body>

</html>
<!--
<div class="game_button">
                        <a href="super_game.php"><img src="images.jpg" alt="zizou" class="img2">
                        <p>Game : The legend of Star Wars</p>
                        <p>Uwu Kawai</p>
                        </a>
                    </div>
                    <div class="game_button">
                        <a href="super_game.php"><img src="diddy.jpg" alt="zizou" class="img2">
                        <p>Game : Five nights at diddy's</p>
                        <p>Tro drol mdéair</p>
                        </a>
                    </div>
                    -->