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
$scores = isset($_SESSION['difficulty']) ? score_board($dbh, $_SESSION['difficulty'], $_SESSION['theme']) : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scores</title>
    <style>
        @media (max-width: 1024px){
            main{
                max-width: 100%;
                padding: 0.75rem;
            }

            main > form > div{
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            table{
                width: 100%;
                max-width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
            }

            th,
            td{
                padding: 0.5rem;
                overflow-wrap: anywhere;
            }
        }
    </style>
</head>
<body>
    <main>
        <form method="post">
            <div>
                <button name="retour">Retour</button>
                <button name="easy">Facile</button>
                <button name="medium">Moyen</button>
                <button name="hard">Difficile</button>
            </div>
          
        </form>

        <?php if (isset($_SESSION['difficulty'])): ?>
    <form method="POST">
        <div>
            <button name="zelda">Theme Zelda</button>
            <button name="minecraft">Theme Minecraft</button>
            <button name="endfield">The Endfield</button>
        </div>
    </form>

    <?php if (isset($_SESSION['theme'])): ?>
        <h2>Scores en <?= htmlspecialchars($_SESSION['difficulty']) ?></h2>
        <table>
            <tr><th>Joueur</th><th>Points</th></tr>
            <?php foreach ($scores as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['pseudo']) ?></td>
                    <td><?= (int) $s['points'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
<?php endif; ?>
    </main>
    <footer></footer>
</body>
</html>