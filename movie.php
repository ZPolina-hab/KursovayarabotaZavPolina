<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id=?");
$stmt->execute([$id]);
$m = $stmt->fetch(PDO::FETCH_ASSOC);

$currentStatus = null;
if ($m && isLogged()) {
    $s = $pdo->prepare("SELECT status FROM user_movies WHERE user_id=? AND movie_id=?");
    $s->execute([$_SESSION['user_id'], $id]);
    $currentStatus = $s->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLogged() && $m) {
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['watched','favorite','disliked'])) {
        $stmt = $pdo->prepare("INSERT INTO user_movies (user_id, movie_id, status) VALUES (?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)");
        $stmt->execute([$_SESSION['user_id'], $id, $status]);
        header("Location: movie.php?id=$id"); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фильм - КиноWorld</title>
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

    <section class="movie-hero">
        <div class="container">
            <div class="movie-detail">
                <div class="movie-poster-large">
                    <img id="moviePoster" src="https://via.placeholder.com/300x450/1a1a1a/e50914?text=Постер" alt="Постер фильма">
                </div>
                <div class="movie-info">
                    <h1 id="movieTitle">Название фильма</h1>
                    <div class="movie-meta">
                        <span class="rating" id="movieRating"><i class="fas fa-star"></i> 0.0</span>
                        <span id="movieGenre">Жанр</span>
                        <span id="movieDuration">120 мин</span>
                        <span id="movieYear">2026</span>
                    </div>
                    <p class="movie-description" id="movieDescription">Захватывающий фильм, который держит в напряжении до самого конца.</p>
                    <a href="#" class="btn-primary watch-btn"><i class="fas fa-play"></i> Смотреть</a>

                    <?php if ($m && isLogged()): ?>
                        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px;">
                            <form method="POST" style="display:inline;">
                                <button class="btn-primary watch-btn" name="status" value="watched"><i class="fas fa-eye"></i> Просмотрен</button>
                            </form>
                            <form method="POST" style="display:inline;">
                                <button class="btn-primary watch-btn" name="status" value="favorite"><i class="fas fa-heart"></i> В избранное</button>
                            </form>
                            <form method="POST" style="display:inline;">
                                <button class="btn-primary watch-btn" name="status" value="disliked"><i class="fas fa-thumbs-down"></i> Не понравился</button>
                            </form>
                        </div>
                        <?php if ($currentStatus): ?>
                            <p style="color:var(--text-muted);margin-top:12px;">Отмечено: <b><?= ['watched'=>'Просмотрен','favorite'=>'В избранном','disliked'=>'Не понравился'][$currentStatus] ?></b></p>
                        <?php endif; ?>
                    <?php elseif ($m): ?>
                        <p style="color:var(--text-muted);margin-top:16px;"><a href="login.php" style="color:var(--accent);">Войдите</a>, чтобы отметить фильм</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews">
        <div class="container">
            <h2 class="section-title">Отзывы зрителей</h2>
            <div class="reviews-list" id="reviewsList"></div>
            <div class="add-review">
                <h3>Оставить отзыв</h3>
                <form id="reviewForm">
                    <div class="rating-select">
                        <span>Ваша оценка:</span>
                        <div class="stars">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                    </div>
                    <textarea placeholder="Ваш отзыв о фильме..." required></textarea>
                    <button type="submit" class="btn-primary">Отправить</button>
                </form>
            </div>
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