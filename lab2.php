<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>PHP Калькулятор</title>
</head>
<body>
    <h2>калькулятор</h2>
    <form method="POST">
        <input type="number" name="n1" step="any" placeholder="Число 1" required>
        <select name="op">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="number" name="n2" step="any" placeholder="Число 2" required>
        <button type="submit">Порахувати</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $op = $_POST['op'];
        $res = "";

        if ($op == '+') $res = $n1 + $n2;
        elseif ($op == '-') $res = $n1 - $n2;
        elseif ($op == '*') $res = $n1 * $n2;
        elseif ($op == '/') {
            $res = ($n2 != 0) ? $n1 / $n2 : "Помилка: ділення на 0";
        }

        echo "<h3>Результат: $res</h3>";
    }
    ?>
</body>
</html>