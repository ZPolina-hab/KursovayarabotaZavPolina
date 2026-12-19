<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подборка - КиноWorld</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="index.php" class="logo">КиноWorld</a>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="index.php#movies">Фильмы</a></li>
                    <li><a href="index.php#series">Сериалы</a></li>
                    <li><a href="index.php#collections">Подборки</a></li>
                    <li><a href="index.php#genres">Жанры</a></li>
                    <?php if (isLogged()): ?>
                        <li><a href="profile.php">Профиль</a></li>
                        <?php if (isAdmin()): ?><li><a href="admin.php">Админка</a></li><?php endif; ?>
                        <li><a href="logout.php">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Войти</a></li>
                        <li><a href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                    <li><button class="search-btn" id="searchBtn"><i class="fas fa-search"></i></button></li>
                </ul>
                <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
            </nav>
        </div>
    </header>

    <section class="collection-page">
        <div class="container">
            <div class="collection-header">
                <h1 id="collectionTitle">Название подборки</h1>
                <p id="collectionDescription">Описание подборки</p>
                <span class="collection-count" id="collectionCount">0 фильмов и сериалов</span>
            </div>
            <div class="collection-content" id="collectionContent"></div>
        </div>
    </section>

    <div class="search-panel" id="searchPanel">
        <div class="container">
            <div class="search-wrapper">
                <input type="text" class="search-input" id="searchInput" placeholder="Поиск фильмов и сериалов...">
                <button class="search-submit"><i class="fas fa-search"></i></button>
            </div>
            <div class="search-results" id="searchResults"></div>
        </div>
    </div>

    <footer class="footer"><div class="container"><p>© 2026 КиноWorld. Все права защищены.</p></div></footer>

    <script src="dark.js"></script>
    <script src="script.js"></script>
</body>
</html>