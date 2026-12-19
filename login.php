<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE login=?");
    $stmt->execute([$login]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user_id']  = $u['id'];
        $_SESSION['login']    = $u['login'];
        $_SESSION['is_admin'] = $u['is_admin'];
        header('Location: index.php'); exit;
    }
    $error = 'Неверный логин или пароль';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - КиноWorld</title>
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
                    <li><a href="register.php">Регистрация</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="movie-hero">
        <div class="container" style="max-width:460px;">
            <h1 style="margin-bottom:24px;">Вход</h1>
            <?php if ($error): ?><p style="color:#e50914;margin-bottom:12px;"><?= $error ?></p><?php endif; ?>
            <form method="POST" style="display:flex;flex-direction:column;gap:14px;">
                <input type="text" name="login" placeholder="Логин" required class="search-input">
                <input type="password" name="password" placeholder="Пароль" required class="search-input">
                <button class="btn-primary" type="submit">Войти</button>
            </form>
            <p style="margin-top:16px;color:var(--text-muted);">Нет аккаунта? <a href="register.php" style="color:var(--accent);">Регистрация</a></p>
        </div>
    </section>
    <script src="dark.js"></script>
</body>
</html>