<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>КиноWorld - онлайн кинотеатр</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="index.php" class="logo">КиноWorld</a>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#movies">Фильмы</a></li>
                    <li><a href="#series">Сериалы</a></li>
                    <li><a href="#collections">Подборки</a></li>
                    <li><a href="#genres">Жанры</a></li>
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

    <section class="hero">
        <div class="hero-slider">
            <div class="hero-slide active" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')">
                <div class="container"><div class="hero-content">
                    <h1>Лучшие фильмы и сериалы</h1>
                    <p>Огромная коллекция контента в невероятном качестве</p>
                    <a href="#collections" class="btn-primary">Начать просмотр</a>
                </div></div>
            </div>
            <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')">
                <div class="container"><div class="hero-content">
                    <h1>Новинки 2025-2026</h1>
                    <p>Самые свежие премьеры уже доступны</p>
                    <a href="#new-movies" class="btn-primary">Смотреть новинки</a>
                </div></div>
            </div>
            <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')">
                <div class="container"><div class="hero-content">
                    <h1>Популярные сериалы</h1>
                    <p>Захватывающие истории на любой вкус</p>
                    <a href="#series" class="btn-primary">Выбрать сериал</a>
                </div></div>
            </div>
            <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1595769816263-9b910be24d5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')">
                <div class="container"><div class="hero-content">
                    <h1>Топ рейтинга</h1>
                    <p>Лучшие фильмы по мнению зрителей</p>
                    <a href="#trending" class="btn-primary">Смотреть топ</a>
                </div></div>
            </div>
            <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1478720568477-152d9b164e26?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')">
                <div class="container"><div class="hero-content">
                    <h1>Подборки для вас</h1>
                    <p>Тематические коллекции на любой случай</p>
                    <a href="#collections" class="btn-primary">Все подборки</a>
                </div></div>
            </div>
            <button class="slider-btn slider-prev"><i class="fas fa-chevron-left"></i></button>
            <button class="slider-btn slider-next"><i class="fas fa-chevron-right"></i></button>
            <div class="slider-dots">
                <span class="slider-dot active" data-slide="0"></span>
                <span class="slider-dot" data-slide="1"></span>
                <span class="slider-dot" data-slide="2"></span>
                <span class="slider-dot" data-slide="3"></span>
                <span class="slider-dot" data-slide="4"></span>
            </div>
        </div>
    </section>

    <section id="collections">
        <div class="container">
            <h2 class="section-title">Популярные подборки</h2>
            <div class="collection-grid"></div>
        </div>
    </section>

    <section id="trending">
        <div class="container">
            <div class="section-header"><h2 class="section-title">Популярное сегодня</h2></div>
            <div class="horizontal-scroll" id="trendingContainer"></div>
        </div>
    </section>

    <section id="movies">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Фильмы</h2>
                <div class="scroll-controls">
                    <button class="scroll-btn" id="scrollMoviesLeft"><i class="fas fa-chevron-left"></i></button>
                    <button class="scroll-btn" id="scrollMoviesRight"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="horizontal-scroll" id="moviesContainer"></div>
        </div>
    </section>

    <section id="series">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Сериалы</h2>
                <div class="scroll-controls">
                    <button class="scroll-btn" id="scrollSeriesLeft"><i class="fas fa-chevron-left"></i></button>
                    <button class="scroll-btn" id="scrollSeriesRight"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="horizontal-scroll" id="seriesContainer"></div>
        </div>
    </section>

    <section id="new-movies">
        <div class="container">
            <h2 class="section-title">Новинки кино</h2>
            <div class="horizontal-scroll" id="newMoviesContainer"></div>
        </div>
    </section>

    <section>
        <div class="container">
            <h2 class="section-title">Новинки сериалов</h2>
            <div class="horizontal-scroll" id="newSeriesContainer"></div>
        </div>
    </section>

    <section>
        <div class="container">
            <h2 class="section-title">Рекомендуем посмотреть</h2>
            <div class="horizontal-scroll" id="recommendedContainer"></div>
        </div>
    </section>

    <section id="genres">
        <div class="container">
            <h2 class="section-title">Фильмы по жанрам</h2>
            <div class="genre-filters">
                <button class="genre-btn active" data-genre="all">Все</button>
                <button class="genre-btn" data-genre="action">Экшн</button>
                <button class="genre-btn" data-genre="comedy">Комедия</button>
                <button class="genre-btn" data-genre="drama">Драма</button>
                <button class="genre-btn" data-genre="sci-fi">Фантастика</button>
                <button class="genre-btn" data-genre="thriller">Триллер</button>
            </div>
            <div class="movies-grid" id="genreMovies"></div>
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

    <footer class="footer">
        <div class="container"><p>© 2026 КиноWorld. Все права защищены.</p></div>
    </footer>

    <script src="dark.js"></script>
    <script src="script.js"></script>
</body>
</html>