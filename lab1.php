<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід та Реєстрація</title>
    <style>
        body { font-family: sans-serif; display: flex; gap: 50px; padding: 20px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 8px; width: 250px; }
        input { width: 90%; margin-bottom: 10px; padding: 8px; }
        button { width: 100%; padding: 10px; cursor: pointer; background: #28a745; color: white; border: none; }
    </style>
</head>
<body>

    <form action="" method="POST">
        <h3>Реєстрація</h3>
        <input type="text" name="reg_user" placeholder="Логін" required>
        <input type="password" name="reg_pass" placeholder="Пароль" required>
        <button type="submit" name="do_register">Зареєструватися</button>
    </form>

    <form action="" method="POST">
        <h3>Вхід</h3>
        <input type="text" name="auth_user" placeholder="Логін" required>
        <input type="password" name="auth_pass" placeholder="Пароль" required>
        <button type="submit" name="do_login" style="background: #007bff;">Увійти</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['do_register'])) {
            $user = htmlspecialchars($_POST['reg_user']);
            $pass = password_hash($_POST['reg_pass'], PASSWORD_DEFAULT);
            echo "<script>alert('Користувач $user зареєстрований. Хеш пароля: $pass');</script>";
        }

        if (isset($_POST['do_login'])) {
            $user = htmlspecialchars($_POST['auth_user']);
            echo "<script>alert('Спроба входу для: $user');</script>";
        }
    }
    ?>

</body>
</html>