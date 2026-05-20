<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>завдання 4 (рядки)</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #1F1F21; color: #FFFFFF; padding: 20px; }
        input[type="text"], input[type="submit"] { border: 1px solid #FFFFFF; background: #2A2A2C; color: #FFF; padding: 5px; margin: 5px 0; }
        .res { border: 1px solid #FFFFFF; padding: 15px; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>
    <form method="POST">
        <label>перший рядок (e):</label>
        <input type="text" name="e"><br>
        <label>другий рядок (f):</label>
        <input type="text" name="f"><br>
        <input type="submit" value="вивести">
    </form>

    <?php
    // обробка рядків
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $e = isset($_POST['e']) ? $_POST['e'] : '';
        $f = isset($_POST['f']) ? $_POST['f'] : '';

        echo "<div class='res'>";
        echo "а) $e $f <br>";
        echo "б) $f $e <br>";
        echo "</div>";
    }
    ?>
</body>
</html>