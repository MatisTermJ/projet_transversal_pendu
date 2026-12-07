<?php 
require '../Antonin/config.php'; 
require 'functions.php';


if (isset($_POST['return'])) { 
header('Location: choice_theme_pendu.php'); 
exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hangman Rules</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<form method="POST">
<button name="retour" class="connect_btn">Back</button>
</form>
</header>
<main>
<div class="container" style="max-width: 50rem; margin: 3.125rem auto; color: white;">
<h1 style="text-align: center; color: white;">Hangman Game Rules</h1>
<br>
<h2 style="color: white;">Objective</h2>
<p>The goal of the game is to guess a hidden word, letter by letter, before running out of attempts.</p>
<br>
<h2 style="color: white;">How to Play</h2>
<ul>
<li>A word is chosen at random based on the selected theme.</li>
<li>The word is displayed as a series of dashes, with each dash representing a letter.</li>
<li>The player suggests one letter per turn.</li>
<li>If the letter is in the word, it is revealed in its correct position(s).</li>
<li>If the letter is not in the word, the player loses <strong>1 life point</strong>.</li>
<li>If the player guesses the entire word incorrectly, they lose <strong>2 life points</strong>.</li>
<li>If the player guesses the entire word correctly on their first attempt, they earn <strong>5 bonus points</strong>.</li>
<li>The player has <strong>7 attempts</strong> before losing the game.</li>
</ul>
<br> <h2 style="color: white;">Winning Conditions</h2>
<p>The player wins if they guess all the letters in the word before running out of their 7 attempts.</p>
<br>
<h2 style="color: white;">Losing Conditions</h2>
<p>The player loses if the drawing of the hangman is completed (7 mistakes).</p>
<br>
<h2 style="color: white;">Available Themes</h2>
<ul>
<li><strong>Zelda</strong>: Words related to the world of The Legend of Zelda.</li>
<li><strong>Minecraft</strong>: Words related to the world of Minecraft.</li>
<li><strong>Endfield</strong>: Words related to the world of Arknights: Endfield.</li>
</ul>
<br>
<div style="text-align: center;">
<form method="POST" action="choix_theme_pendu.php">
<button name="jouer" class="connect_btn" style="padding: 0.938rem 1.875rem; font-size: 1.125rem;">Play!</button>
</form>
</div>
</div>
</main>
</body>
</html>