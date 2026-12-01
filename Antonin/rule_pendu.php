<?php
    require '../Antonin/config.php';
    require 'functions.php';


session_start();

if (isset($_POST['retour'])) {
    header('Location: choix_theme_pendu.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Règles du Pendu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <form method="POST">
            <button name="retour" class="connect_btn">Retour</button>
        </form>
    </header>
    <main>
        <div class="container" style="max-width: 800px; margin: 50px auto; color: white;">
            <h1 style="text-align: center; color: white;">Règles du Jeu du Pendu</h1>
            <br>
            <h2 style="color: white;">Objectif</h2>
            <p>Le but du jeu est de deviner un mot caché lettre par lettre avant d'épuiser toutes vos tentatives.</p>
            <br>
            <h2 style="color: white;">Déroulement du jeu</h2>
            <ul>
                <li>Un mot est choisi aléatoirement selon le thème sélectionné.</li>
                <li>Le mot est affiché sous forme de tirets, chaque tiret représentant une lettre.</li>
                <li>Le joueur propose une lettre à chaque tour.</li>
                <li>Si la lettre est présente dans le mot, elle est révélée à sa/ses position(s).</li>
                <li>Si la lettre n'est pas dans le mot, le joueur perd <strong>1 point de vie</strong>.</li>
                <li>Si le joueur propose un mot complet, et qu'il est faut, il perd <strong>2 points de vie</strong>.</li>
                <li>Si le joueur propose un mot du premier et qu'il est juste, il gagne <strong>5 points bonus</strong>.</li>
                <li>Le joueur a <strong>7 tentatives</strong> avant de perdre.</li>
            </ul>
            <br>
            <h2 style="color: white;">Conditions de victoire</h2>
            <p>Le joueur gagne s'il devine toutes les lettres du mot avant d'épuiser ses 7 tentatives.</p>
            <br>
            <h2 style="color: white;">Conditions de défaite</h2>
            <p>Le joueur perd si le dessin du pendu est complété (7 erreurs).</p>
            <br>
            <h2 style="color: white;">Thèmes disponibles</h2>
            <ul>
                <li><strong>Zelda</strong> : Mots liés à l'univers de The Legend of Zelda.</li>
                <li><strong>Minecraft</strong> : Mots liés à l'univers de Minecraft.</li>
                <li><strong>Endfield</strong> : Mots liés à l'univers d'Arknights: Endfield.</li>
            </ul>
            <br>
            <div style="text-align: center;">
                <form method="POST" action="choix_theme_pendu.php">
                    <button name="jouer" class="connect_btn" style="padding: 15px 30px; font-size: 18px;">Jouer !</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
