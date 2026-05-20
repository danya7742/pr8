<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>завдання 1</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #1F1F21; color: #FFFFFF; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #FFFFFF; padding: 10px; text-align: left; }
    </style>
</head>
<body>
    <h2>Суперглобальні змінні PHP</h2>
    <table>
        <tr>
            <th>Позначення змінної</th>
            <th>Характеристика</th>
            <th>Приклад значення (з вашого сервера)</th>
        </tr>
        <tr>
            <td>$GLOBALS</td>
            <td>масив усіх глобальних змінних скрипта.</td>
            <td><?php echo isset($GLOBALS['SERVER_PORT']) ? $GLOBALS['SERVER_PORT'] : '-'; ?></td>
        </tr>
        <tr>
            <td>$_SERVER</td>
            <td>інформація про сервер та середовище виконання.</td>
            <td>SERVER_PROTOCOL = <?php echo $_SERVER['SERVER_PROTOCOL']; ?></td>
        </tr>
        <tr>
            <td>$_GET</td>
            <td>асоціативний масив змінних, переданих через url.</td>
            <td><?php echo isset($_GET['test']) ? $_GET['test'] : 'пусто'; ?></td>
        </tr>
        <tr>
            <td>$_POST</td>
            <td>асоціативний масив змінних, переданих через post-запит.</td>
            <td><?php echo isset($_POST['test']) ? $_POST['test'] : 'пусто'; ?></td>
        </tr>
        <tr>
            <td>$_FILES</td>
            <td>масив даних про завантажені файли.</td>
            <td><?php echo empty($_FILES) ? 'пусто' : 'є файли'; ?></td>
        </tr>
        <tr>
            <td>$_COOKIE</td>
            <td>змінні, передані через http-cookies.</td>
            <td><?php echo empty($_COOKIE) ? 'пусто' : 'є кукі'; ?></td>
        </tr>
        <tr>
            <td>$_SESSION</td>
            <td>змінні поточної сесії скрипта.</td>
            <td><?php echo empty($_SESSION) ? 'пусто' : 'активна'; ?></td>
        </tr>
        <tr>
            <td>$_REQUEST</td>
            <td>масив, що містить дані $_GET, $_POST та $_COOKIE.</td>
            <td><?php echo empty($_REQUEST) ? 'пусто' : 'є дані'; ?></td>
        </tr>
        <tr>
            <td>$_ENV</td>
            <td>змінні середовища.</td>
            <td><?php echo isset($_ENV['PATH']) ? $_ENV['PATH'] : 'недоступно'; ?></td>
        </tr>
    </table>
</body>
</html>