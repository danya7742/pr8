<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>завдання 2 (get)</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #1F1F21; color: #FFFFFF; padding: 20px; }
        .res { border: 1px solid #FFFFFF; padding: 15px; display: inline-block; }
    </style>
</head>
<body>
    <div class="res">
        <?php
        // отримання змінних
        $a = isset($_GET['a']) ? (int)$_GET['a'] : 0;
        $b = isset($_GET['b']) ? (int)$_GET['b'] : 0;

        echo "a = $a, b = $b<br><br>";
        
        // обчислення
        echo "сума: " . ($a + $b) . "<br>";
        echo "добуток: " . ($a * $b) . "<br>";
        echo "різниця: " . ($a - $b) . "<br>";
        
        // перевірка ділення на нуль
        if ($b != 0) {
            echo "частка: " . ($a / $b) . "<br>";
        } else {
            echo "частка: ділення на нуль неможливе<br>";
        }
        ?>
    </div>
</body>
</html>