<?php
require 'config.php';
require 'functions.php';
theme();

if (isset($_POST['easy'])) {
    $_SESSION['difficulty'] = 'easy';
} elseif (isset($_POST['medium'])) {
    $_SESSION['difficulty'] = 'medium';
} elseif (isset($_POST['hard'])) {
    $_SESSION['difficulty'] = 'hard';
}

if (isset($_POST['zelda'])) {
    $_SESSION['theme'] = 'zelda';
} elseif (isset($_POST['minecraft'])) {
    $_SESSION['theme'] = 'minecraft';
} elseif (isset($_POST['endfield'])) {
    $_SESSION['theme'] = 'endfield';
}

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
                <button name="retour" class="connect_btn score-page__button">Retour</button>
                <button name="easy" class="connect_btn score-page__button score-page__button--easy">Facile</button>
                <button name="medium" class="connect_btn score-page__button score-page__button--medium">Moyen</button>
                <button name="hard" class="connect_btn score-page__button score-page__button--hard">Difficile</button>
            </div>
          
        </form>

        <?php if (isset($_SESSION['difficulty'])): ?>
        <form method="POST" class="score-page__filter-form">
            <div class="score-page__controls">
                <button name="zelda" class="connect_btn theme-zelda score-page__button">Theme Zelda</button>
                <button name="minecraft" class="connect_btn theme-minecraft score-page__button">Theme Minecraft</button>
                <button name="endfield" class="connect_btn theme-endfield score-page__button">The Endfield</button>
            </div>
        </form>

        <?php if (isset($_SESSION['theme'])): ?>
            <h2 class="score-page__title">Scores en <?= htmlspecialchars($_SESSION['difficulty']) ?></h2>
            <div class="score-page__table-wrap">
                <table class="score-page__table">
                    <thead>
                        <tr><th>Joueur</th><th>Points</th></tr>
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