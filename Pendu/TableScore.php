<?php
require 'config.php';
require 'functions.php';
theme();
difficulty_theme_btn();
// on charge les scores APRÈS avoir lu la difficulté cliquée
$scores = isset($_SESSION['difficulty'], $_SESSION['theme'])
    ? score_board($dbh, $_SESSION['difficulty'], $_SESSION['theme'])
    : [];


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scores</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="score-page">
    <main class="score-page__main">
        <form method="post" class="score-page__filter-form">
            <div class="score-page__controls">
                <button name="retour" class="connect_btn score-page__button">Return</button>
                <button name="easy" class="connect_btn score-page__button score-page__button--easy">Easy</button>
                <button name="medium" class="connect_btn score-page__button score-page__button--medium">Medium</button>
                <button name="hard" class="connect_btn score-page__button score-page__button--hard">Hard</button>
            </div>
          
        </form>

        <?php if (isset($_SESSION['difficulty'])): ?>
        <form method="POST" class="score-page__filter-form">
            <div class="score-page__controls">
                <button name="zelda" class="connect_btn theme-zelda score-page__button">Theme Zelda</button>
                <button name="minecraft" class="connect_btn theme-minecraft score-page__button">Theme Minecraft</button>
                <button name="endfield" class="connect_btn theme-endfield score-page__button">Theme Endfield</button>
            </div>
        </form>

        <?php if (isset($_SESSION['theme'])): ?>
            <h2 class="score-page__title"><?= htmlspecialchars(mb_convert_case($_SESSION['difficulty'], MB_CASE_TITLE, 'UTF-8')) ?></h2>
            <div class="score-page__table-wrap">
                <table class="score-page__table">
                    <thead>
                        <tr><th>Player</th><th>Points</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($scores as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['pseudo']) ?></td>
                                <td><?= (int) $s['points'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <?php endif; ?>
    </main>
    <footer></footer>
</body>
</html>