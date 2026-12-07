<?php
require 'config.php';
require 'functions.php';
theme();


if (isset($_POST['validate_id'])) {
    $id = (int) $_POST['validate_id'];
    $stmt = $dbh->prepare("SELECT word_waiting, theme_waiting, difficulty_waiting, points_waiting FROM words_in_waiting WHERE id = ?");
    $stmt->execute([$id]);
    $word = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($word) {
        $query = $dbh->prepare("INSERT INTO words (word, difficulty, theme, word_point) VALUES (?, ?, ?,?)");
        $query->execute([
            $word['word_waiting'],
            $word['difficulty_waiting'],
            $word['theme_waiting'],
            $word['points_waiting']
        ]);

        $dbh->prepare("DELETE FROM words_in_waiting WHERE id = ?")->execute([$id]);
    }
}

if (isset($_POST['reject_id'])) {
    $id = (int) $_POST['reject_id'];
    $dbh->prepare("DELETE FROM words_in_waiting WHERE id = ?")->execute([$id]);
}
$new_word = new_word_board($dbh);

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
    <head><form method="POST">
        <button name="retour">retour</button>
    </form></head>
    <main class="new_word">
    
    <table class="table_for_new_word">
        <tr>
        <th colspan="5"> Mots a valider !</th>
        </tr>
        <tr>
        <th>The word :</th>
        <th>The theme :</th>
        <th>The difficulty :</th>
        </tr>
    <?php foreach ($new_word as $n):       
        ?>       
    <tr>       
           
            
            <td><?= htmlspecialchars($n['word_waiting']) ?></td>
            
            <td><?= htmlspecialchars($n['theme_waiting']) ?></td>
            
            <td><?= htmlspecialchars($n['difficulty_waiting']) ?></td>
        <td>
            <form method="POST" >
                <button type="submit" name="validate_id" value="<?= (int) $n['id'] ?>"class="validate_btn">V</button>
                <button type="submit" name="reject_id" value="<?= (int) $n['id'] ?>" class="reject_btn">X</button>
            </form>
        </td>
    </tr>
    
    <?php endforeach;?>
    </table>
    </main>
    <footer>tyché.com</footer>
</body>
</html>