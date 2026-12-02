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

// on charge les scores APRÈS avoir lu la difficulté cliquée
$scores = isset($_SESSION['difficulty']) ? score_board($dbh, $_SESSION['difficulty']) : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scores</title>
</head>
<body>
    <main>
        <form method="post">
            <button name="retour">Retour</button>
            <button name="easy">Facile</button>
            <button name="medium">Moyen</button>
            <button name="hard">Difficile</button>
        </form>

        <?php if (isset($_SESSION['difficulty'])): ?>
            <h2>Scores en <?= htmlspecialchars($_SESSION['difficulty']) ?></h2>
            <table>
                <tr><th>Joueur</th><th>Points</th></tr>
                <?php foreach ($scores as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['pseudo']) ?></td>
                        <td><?= (int) $s['points']?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </main>
    <footer></footer>
</body>
</html>