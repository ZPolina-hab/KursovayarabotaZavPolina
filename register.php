<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (strlen($login) < 3 || strlen($pass) < 4) {
        $error = 'Логин ≥ 3 символов, пароль ≥ 4';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login=?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $error = 'Такой логин уже занят';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (login, password) VALUES (?,?)");
            $stmt->execute([$login, password_hash($pass, PASSWORD_DEFAULT)]);
            header('Location: login.php'); exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - КиноWorld</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="index.php" class="logo">КиноWorld</a>
                <ul class="nav-menu">
                    <li><a href="index.php">На главную</a></li>
                    <li><a href="login.php">Войти</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="movie-hero">
        <div class="container" style="max-width:460px;">
            <h1 style="margin-bottom:24px;">Регистрация</h1>
            <?php if ($error): ?><p style="color:#e50914;margin-bottom:12px;"><?= $error ?></p><?php endif; ?>
            <form method="POST" style="display:flex;flex-direction:column;gap:14px;">
                <input type="text" name="login" placeholder="Логин" required class="search-input">
                <input type="password" name="password" placeholder="Пароль" required class="search-input">
                <button class="btn-primary" type="submit">Создать аккаунт</button>
            </form>
            <p style="margin-top:16px;color:var(--text-muted);">Уже есть аккаунт? <a href="login.php" style="color:var(--accent);">Войти</a></p>
        </div>
    </section>
    <script src="dark.js"></script>
</body>
</html>