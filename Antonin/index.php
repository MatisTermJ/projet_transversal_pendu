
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
    <title>Tyche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header> 
        <div class="game_choice">
            <h1>Welcome on the new gaming platform : Tyche !</h1>
            
            <div class="buttons_connection">
                <?php if(!isset($_SESSION['pseudo'])){?>
                <form method="POST">
                    <button name="register" class="connect_btn">Sign Up</button>
                    <button name="connect"  class="connect_btn">Sign In</button>
                    
                <?php }?>
                    
                </form>
                <?php if(isset($_SESSION['pseudo'])){?>
                <form method="POST">
                    <button name="deco"  class="connect_btn">Sign Out</button>
                </form>
                <?php }?>
            
            <?php 
                
            if(isset($_SESSION['pseudo'])){


                        if(isset($_POST['scored'])){
                        ?>
                        <div class="scoreTable">
                            <form method="POST">
                                <button><a href="TableScore.php" class="connect_btn">Hangman scoreboard</a></button>
                                <button class="connect_btn">Star Wars scoreboard</button>
                                <button class="connect_btn">Diddy scoreboard</button>
                            </form>
                        </div>
                        <?php
                        }
                        ?>                  
                    <form method="POST">
                            <button name="scored" class="connect_btn">Scoreboard</button>
                    </form>
            </div>        

        </div>       
    </header>
    <main>                  
                <div class="Title">
                    <h2 class="title">Our game catalog !</h2>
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
                            <button name="bouton" class="arrow_btn">
                                <img src="Arrow.png" alt="Flèche" width=50%>
                            </button>  
                        </form>
                    
                </div>  
                  
    </main>
    <footer class="foter">
            <?php
                    if ($user && $user['admin'] == 1) {         
                ?>
                <div class="game_button">
                    <form method="POST">
                        <button class="connect_btn">Add a game</button>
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