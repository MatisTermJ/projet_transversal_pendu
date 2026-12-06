
<?php
    require 'config.php';   
    require 'functions.php';
    connect();
    register();
    deconnect();
    $games = game_list($dbh);
    $user = hello_user(  $dbh);

        if (!isset($_SESSION['id_games']) || $_SESSION['id_games'] < 1 || $_SESSION['id_games'] > count($games)) {
            $_SESSION['id_games'] = 1;
        }
    game($games);
    choix_de_jeu($games);  
    

    
                                 if(isset($_POST['new_game'])){
                                    $_SESSION['show_form_new_game'] = true;
                                }elseif(isset($_POST['new_game_confirm'])){
                                    $_SESSION['show_form_new_game'] = false;
                                }else{
                                    $_SESSION['show_form_new_game'] = false;
                                }
                                $show_form = $_SESSION['show_form_new_game'] ?? false;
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
                                        
                                        <?php
                                                foreach($games as $game){
                                                        if($game['id_games'] == $_SESSION['id_games']){?>        
                                                        <img class="image_games" src="<?= htmlspecialchars($game['image_link']) ?>" alt="<?= htmlspecialchars($game['name']) ?>">
                                                         <?php
                                                    }
                                                }
                                        ?>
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
<<<<<<< HEAD
                            <button name="bouton" class="arrow"><img src="fleche.png" alt="arrow"class="arrow"></button>  
=======
                            <button name="bouton" class="arrow_btn">
                                <img src="Arrow.png" alt="Flèche" width=50%>
                            </button>  
>>>>>>> 9ed16f0fec06626cc39e668caddcda8f9a0fa243
                        </form>
                    
                </div>  
                  
    </main>
    <footer class="foter">
            <?php
                    if ($user && $user['admin'] == 1) {         
                ?>
<<<<<<< HEAD
                <div class="admin_things">
                    <div class="all_admin_things_for_this_page">
                        <div class="btn_for_admin">
                            <div class="admin_text">
                                <p>All button for admin, hello you !!</p>
                            </div>
                            <div>
                                <form method="POST">
                                    <button class="new_game_btn" name="new_game">Ajouter un jeu !</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                                    
                        <?php if($show_form):?>
                        <div class="admin_btn">
                            <form method="POST">
                                <div>
                                    <button class="close_btn">close</button>
                                </div>
                                <div class="name__page_link">
                                    <input type="text" name="name_game" placeholder="Name of new game" autocomplete="off">
                                    <input type="text" name="page_link" placeholder="Link to the page of new game" autocomplete="off"></br>
                                    <input type="text" name="image_link" placeholder="Link of image">
                                </div>
                                <div >
                                <input class="description_new_game" type="text" name="description" placeholder="Description du jeu" autocomplete="off"></br>
                                </div>
                                <div class="btn_for_new_game">
                                <button name="new_game_confirm" class="new_game_btn"> Confirmer le nouveau jeu !</button> 
                                </div>           
                            </form>
                        </div>
                    <?php endif;?>
=======
                <div class="game_button">
                    <form method="POST">
                        <button class="connect_btn">Add a game</button>
                    </form>
>>>>>>> 9ed16f0fec06626cc39e668caddcda8f9a0fa243
                </div>
                <?php 
                if(isset($_POST['new_game_confirm'])){
                if(!empty($_POST['name_game']) AND !empty($_POST['description']) AND !empty($_POST['page_link']) AND !empty($_POST['image_link'])){
                    $name_game = htmlspecialchars($_POST['name_game']);
                    $description = htmlspecialchars($_POST['description']);
                    $page_link = htmlspecialchars($_POST['page_link']);
                    $image_link =  htmlspecialchars($_POST['image_link']);   

                    $insert = $dbh->prepare('INSERT INTO list_of_game(name, description, page_link, image_link)VALUES(?, ?, ?, ?)');
                    $insert->execute(array($name_game, $description, $page_link, $image_link));                
               }

               }
               ?>
            <?php }?>
            <?php }?>
            
    </footer>
    
    
</body>

</html>
