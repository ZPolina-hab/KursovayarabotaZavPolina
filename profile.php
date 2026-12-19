<?php
require 'config.php';
if (!isLogged()) { header('Location: login.php'); exit; }

$tab = $_GET['tab'] ?? 'watched';
if (!in_array($tab, ['watched','favorite','disliked'])) $tab = 'watched';

$stmt = $pdo->prepare("
    SELECT m.* FROM movies m
    JOIN user_movies um ON um.movie_id = m.id
    WHERE um.user_id=? AND um.status=?
    ORDER BY m.title
");
$stmt->execute([$_SESSION['user_id'], $tab]);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT status, COUNT(*) cnt FROM user_movies WHERE user_id=? GROUP BY status");
$stmt->execute([$_SESSION['user_id']]);
$counts = ['watched'=>0,'favorite'=>0,'disliked'=>0];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) $counts[$r['status']] = $r['cnt'];

function card($m) {
    $img = $m['poster'] ?: 'https://via.placeholder.com/300x450/1a1a1a/e50914?text=' . urlencode($m['title']);
    $isSeries = $m['type'] === 'series';
    $page = $isSeries ? 'series.php' : 'movie.php';
    $badge = $isSeries ? '<span class="series-badge">'.(int)$m['seasons'].' сезон</span>' : '';
    return '
    <div class="movie-card" onclick="location.href=\''.$page.'?id='.$m['id'].'\'">
        '.$badge.'
        <img class="movie-poster" src="'.$img.'" alt="'.htmlspecialchars($m['title']).'">
        <div class="movie-info">
            <h3>'.htmlspecialchars($m['title']).'</h3>
            <div class="movie-meta">
                <span class="rating"><i class="fas fa-star"></i> '.$m['rating'].'</span>
                <span>'.$m['year'].'</span>
            </div>
        </div>
    </div>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - КиноWorld</title>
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
                    <?php if (isAdmin()): ?><li><a href="admin.php">Админка</a></li><?php endif; ?>
                    <li><a href="logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="movie-hero">
        <div class="container">
            <h1 style="margin-bottom:8px;">Личная страница: <?= htmlspecialchars($_SESSION['login']) ?></h1>
            <p style="color:var(--text-muted);margin-bottom:24px;">Ваши отметки фильмов</p>
            <div class="genre-filters">
                <a href="?tab=watched"  class="genre-btn <?= $tab==='watched'?'active':'' ?>">👁 Просмотрено (<?= $counts['watched'] ?>)</a>
                <a href="?tab=favorite" class="genre-btn <?= $tab==='favorite'?'active':'' ?>">❤ Избранное (<?= $counts['favorite'] ?>)</a>
                <a href="?tab=disliked" class="genre-btn <?= $tab==='disliked'?'active':'' ?>">👎 Не понравились (<?= $counts['disliked'] ?>)</a>
            </div>
            <div class="movies-grid">
                <?php foreach ($movies as $m) echo card($m); ?>
                <?php if (!$movies): ?><p style="color:var(--text-muted);">Здесь пока пусто.</p><?php endif; ?>
            </div>
        </div>
    </section>
    <footer class="footer"><div class="container"><p>© 2026 КиноWorld.</p></div></footer>
    <script src="dark.js"></script>
</body>
</html>