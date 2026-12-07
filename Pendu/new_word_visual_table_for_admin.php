<?php
require 'config.php';
require 'functions.php';
theme();
validate_reject_btn($dbh);
$new_word = new_word_board($dbh);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a word</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <head><form method="POST">
        <button name="retour">retour</button>
    </form></head>
    <main class="new_word">
    
    <table class="table_for_new_word">
        <tr>
        <th colspan="5"> Word to verify</th>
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