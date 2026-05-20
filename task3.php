<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>завдання 3 (post)</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #1F1F21; color: #FFFFFF; padding: 20px; }
        input[type="text"], input[type="submit"] { border: 1px solid #FFFFFF; background: #2A2A2C; color: #FFF; padding: 5px; margin: 5px 0; }
        .res { border: 1px solid #FFFFFF; padding: 15px; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>
    <form method="POST">
        <label>введіть c:</label>
        <input type="text" name="c"><br>
        <label>введіть d:</label>
        <input type="text" name="d"><br>
        <input type="submit" value="обчислити">
    </form>

    <?php
    // обробка даних
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $c = isset($_POST['c']) ? (int)$_POST['c'] : 0;
        $d = isset($_POST['d']) ? (int)$_POST['d'] : 0;

        echo "<div class='res'>";
        echo "c = $c, d = $d<br><br>";
        echo "сума: " . ($c + $d) . "<br>";
        echo "добуток: " . ($c * $d) . "<br>";
        echo "різниця: " . ($c - $d) . "<br>";
        
        if ($d != 0) {
            echo "частка: " . ($c / $d) . "<br>";
        } else {
            echo "частка: ділення на нуль неможливе<br>";
        }
        echo "</div>";
    }
    ?>
</body>
</html>