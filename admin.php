<?php
require 'config.php';
if (!isAdmin()) { header('Location: index.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title      = trim($_POST['title'] ?? '');
    $genre      = $_POST['genre'] ?? 'drama';
    $genre_name = $_POST['genre_name'] ?? 'Драма';
    $type       = ($_POST['type'] ?? 'movie') === 'series' ? 'series' : 'movie';
    $year       = (int)($_POST['year'] ?? 0);
    $rating     = (float)($_POST['rating'] ?? 0);
    $duration   = trim($_POST['duration'] ?? '');
    $seasons    = ($_POST['seasons'] ?? '') !== '' ? (int)$_POST['seasons'] : null;
    $desc       = trim($_POST['description'] ?? '');
    $poster     = trim($_POST['poster'] ?? '');
    $is_new     = isset($_POST['is_new']) ? 1 : 0;
    $is_trend   = isset($_POST['is_trending']) ? 1 : 0;
    $is_rec     = isset($_POST['is_recommended']) ? 1 : 0;

    if ($title && $year) {
        $stmt = $pdo->prepare("INSERT INTO movies
            (title, poster, rating, genre, genre_name, duration, seasons, year, description, type, is_new, is_trending, is_recommended)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title,$poster,$rating,$genre,$genre_name,$duration,$seasons,$year,$desc,$type,$is_new,$is_trend,$is_rec]);
        $msg = 'Фильм добавлен';
    } else {
        $msg = 'Заполните название и год';
    }
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id=?");
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: admin.php'); exit;
}

$movies = $pdo->query("SELECT * FROM movies ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админка - КиноWorld</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="index.php" class="logo">КиноWorld</a>
                <ul class="nav-menu">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="profile.php">Профиль</a></li>
                    <li><a href="admin.php">Админка</a></li>
                    <li><a href="logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="movie-hero">
        <div class="container">
            <h1 style="margin-bottom:24px;">Управление фильмами</h1>
            <?php if ($msg): ?><p style="color:var(--accent);margin-bottom:16px;"><?= $msg ?></p><?php endif; ?>

            <form method="POST" style="display:grid;gap:14px;max-width:640px;margin-bottom:40px;">
                <input class="search-input" name="title" placeholder="Название *" required>
                <select class="search-input" name="genre">
                    <option value="action">Экшн</option>
                    <option value="comedy">Комедия</option>
                    <option value="drama" selected>Драма</option>
                    <option value="sci-fi">Фантастика</option>
                    <option value="thriller">Триллер</option>
                </select>
                <input class="search-input" name="genre_name" placeholder="Название жанра" value="Драма">
                <select class="search-input" name="type">
                    <option value="movie">Фильм</option>
                    <option value="series">Сериал</option>
                </select>
                <input class="search-input" type="number" name="year" placeholder="Год *" required>
                <input class="search-input" type="number" step="0.1" name="rating" placeholder="Рейтинг" value="7.0">
                <input class="search-input" name="duration" placeholder="Длительность (120 мин)">
                <input class="search-input" type="number" name="seasons" placeholder="Сезонов (для сериала)">
                <input class="search-input" name="poster" placeholder="Ссылка на постер">
                <textarea class="search-input" name="description" placeholder="Описание" rows="3"></textarea>
                <div style="display:flex;gap:20px;flex-wrap:wrap;color:var(--text-muted);">
                    <label><input type="checkbox" name="is_new"> Новинка</label>
                    <label><input type="checkbox" name="is_trending"> Популярное</label>
                    <label><input type="checkbox" name="is_recommended"> Рекомендуем</label>
                </div>
                <button class="btn-primary" name="add" type="submit">Добавить</button>
            </form>

            <h2 class="section-title">Все фильмы</h2>
            <div class="movies-grid">
                <?php foreach ($movies as $m): ?>
                    <div class="movie-card">
                        <img class="movie-poster" src="<?= $m['poster'] ?: 'https://via.placeholder.com/300x450/1a1a1a/e50914?text=' . urlencode($m['title']) ?>" alt="">
                        <div class="movie-info">
                            <h3><?= htmlspecialchars($m['title']) ?></h3>
                            <div class="movie-meta">
                                <span><?= $m['year'] ?></span>
                                <span>⭐ <?= $m['rating'] ?></span>
                            </div>
                            <a href="?delete=<?= $m['id'] ?>" onclick="return confirm('Удалить?')"
                               style="display:inline-block;margin-top:8px;color:#e50914;font-size:0.85rem;">Удалить</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <script src="dark.js"></script>
</body>
</html>