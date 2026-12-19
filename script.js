const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const navMenu = document.getElementById('navMenu');
if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', () => {
        navMenu.classList.toggle('active');
    });
}

const searchBtn = document.getElementById('searchBtn');
const searchPanel = document.getElementById('searchPanel');
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');

if (searchBtn) {
    searchBtn.addEventListener('click', (e) => {
        e.preventDefault();
        searchPanel.classList.toggle('active');
        if (searchPanel.classList.contains('active')) {
            searchInput.focus();
        }
    });
}

let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.slider-dot');
const prevBtn = document.querySelector('.slider-prev');
const nextBtn = document.querySelector('.slider-next');

function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    currentSlide = (index + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}
function nextSlide() { showSlide(currentSlide + 1); }
function prevSlide() { showSlide(currentSlide - 1); }

if (prevBtn) prevBtn.addEventListener('click', prevSlide);
if (nextBtn) nextBtn.addEventListener('click', nextSlide);
dots.forEach((dot, index) => dot.addEventListener('click', () => showSlide(index)));

let slideInterval = setInterval(nextSlide, 5000);
const heroSlider = document.querySelector('.hero-slider');
if (heroSlider) {
    heroSlider.addEventListener('mouseenter', () => clearInterval(slideInterval));
    heroSlider.addEventListener('mouseleave', () => { slideInterval = setInterval(nextSlide, 5000); });
}

let movies = [];
let series = [];
let collections = [];

function displayTrending() {
    const container = document.getElementById('trendingContainer');
    if (!container) return;
    const trending = [...movies, ...series]
        .filter(item => item.rating > 8.3)
        .sort((a, b) => b.rating - a.rating)
        .slice(0, 15);
    container.innerHTML = trending.map(item => {
        if (item.seasons) {
            return `
                <div class="series-card" onclick="window.location.href='series.php?id=${item.id}'">
                    <span class="series-badge">${item.seasons} ${item.seasons === 1 ? 'сезон' : 'сезона'}</span>
                    <img src="${item.poster}" alt="${item.title}" class="series-poster">
                    <div class="series-info">
                        <h3>${item.title}</h3>
                        <div class="series-meta">
                            <span class="rating"><i class="fas fa-star"></i> ${item.rating}</span>
                        </div>
                    </div>
                </div>`;
        } else {
            return `
                <div class="movie-card" onclick="window.location.href='movie.php?id=${item.id}'">
                    <img src="${item.poster}" alt="${item.title}" class="movie-poster">
                    <div class="movie-info">
                        <h3>${item.title}</h3>
                        <div class="movie-meta">
                            <span class="rating"><i class="fas fa-star"></i> ${item.rating}</span>
                            <span>${item.year}</span>
                        </div>
                    </div>
                </div>`;
        }
    }).join('');
}

function displayNewMovies() {
    const container = document.getElementById('newMoviesContainer');
    if (!container) return;
    const list = movies.filter(m => m.year >= 2024).slice(0, 15);
    container.innerHTML = list.map(movie => `
        <div class="movie-card" onclick="window.location.href='movie.php?id=${movie.id}'">
            <img src="${movie.poster}" alt="${movie.title}" class="movie-poster">
            <div class="movie-info">
                <h3>${movie.title}</h3>
                <div class="movie-meta">
                    <span class="rating"><i class="fas fa-star"></i> ${movie.rating}</span>
                    <span>${movie.year}</span>
                </div>
            </div>
        </div>`).join('');
}

function displayNewSeries() {
    const container = document.getElementById('newSeriesContainer');
    if (!container) return;
    const list = series.filter(s => s.year >= 2024).slice(0, 15);
    container.innerHTML = list.map(serie => `
        <div class="series-card" onclick="window.location.href='series.php?id=${serie.id}'">
            <span class="series-badge">${serie.seasons} ${serie.seasons === 1 ? 'сезон' : 'сезона'}</span>
            <img src="${serie.poster}" alt="${serie.title}" class="series-poster">
            <div class="series-info">
                <h3>${serie.title}</h3>
                <div class="series-meta">
                    <span class="rating"><i class="fas fa-star"></i> ${serie.rating}</span>
                </div>
            </div>
        </div>`).join('');
}

function displayRecommended() {
    const container = document.getElementById('recommendedContainer');
    if (!container) return;
    const all = [...movies, ...series];
    const shuffled = [...all].sort(() => 0.5 - Math.random());
    const list = shuffled.slice(0, 15);
    container.innerHTML = list.map(item => {
        if (item.seasons) {
            return `
                <div class="series-card" onclick="window.location.href='series.php?id=${item.id}'">
                    <span class="series-badge">${item.seasons} ${item.seasons === 1 ? 'сезон' : 'сезона'}</span>
                    <img src="${item.poster}" alt="${item.title}" class="series-poster">
                    <div class="series-info">
                        <h3>${item.title}</h3>
                        <div class="series-meta">
                            <span class="rating"><i class="fas fa-star"></i> ${item.rating}</span>
                        </div>
                    </div>
                </div>`;
        } else {
            return `
                <div class="movie-card" onclick="window.location.href='movie.php?id=${item.id}'">
                    <img src="${item.poster}" alt="${item.title}" class="movie-poster">
                    <div class="movie-info">
                        <h3>${item.title}</h3>
                        <div class="movie-meta">
                            <span class="rating"><i class="fas fa-star"></i> ${item.rating}</span>
                            <span>${item.year}</span>
                        </div>
                    </div>
                </div>`;
        }
    }).join('');
}

function displayMovies() {
    const container = document.getElementById('moviesContainer');
    if (!container) return;
    container.innerHTML = movies.map(movie => `
        <div class="movie-card" onclick="window.location.href='movie.php?id=${movie.id}'">
            <img src="${movie.poster}" alt="${movie.title}" class="movie-poster">
            <div class="movie-info">
                <h3>${movie.title}</h3>
                <div class="movie-meta">
                    <span class="rating"><i class="fas fa-star"></i> ${movie.rating}</span>
                    <span>${movie.year}</span>
                </div>
            </div>
        </div>`).join('');
}

function displaySeries() {
    const container = document.getElementById('seriesContainer');
    if (!container) return;
    container.innerHTML = series.map(serie => `
        <div class="series-card" onclick="window.location.href='series.php?id=${serie.id}'">
            <span class="series-badge">${serie.seasons} ${serie.seasons === 1 ? 'сезон' : 'сезона'}</span>
            <img src="${serie.poster}" alt="${serie.title}" class="series-poster">
            <div class="series-info">
                <h3>${serie.title}</h3>
                <div class="series-meta">
                    <span class="rating"><i class="fas fa-star"></i> ${serie.rating}</span>
                </div>
            </div>
        </div>`).join('');
}

function setupHorizontalScroll(containerId, leftBtnId, rightBtnId) {
    const container = document.getElementById(containerId);
    const leftBtn = leftBtnId ? document.getElementById(leftBtnId) : null;
    const rightBtn = rightBtnId ? document.getElementById(rightBtnId) : null;
    if (!container) return;
    const scrollAmount = 300;
    if (leftBtn) leftBtn.addEventListener('click', () => container.scrollBy({ left: -scrollAmount, behavior: 'smooth' }));
    if (rightBtn) rightBtn.addEventListener('click', () => container.scrollBy({ left: scrollAmount, behavior: 'smooth' }));
    if (leftBtn && rightBtn) {
        container.addEventListener('scroll', () => {
            leftBtn.disabled = container.scrollLeft <= 0;
            rightBtn.disabled = container.scrollLeft >= container.scrollWidth - container.clientWidth - 10;
        });
        setTimeout(() => {
            leftBtn.disabled = container.scrollLeft <= 0;
            rightBtn.disabled = container.scrollLeft >= container.scrollWidth - container.clientWidth - 10;
        }, 100);
    }
}

function setupGenreFilters() {
    const genreContainer = document.getElementById('genreMovies');
    const genreBtns = document.querySelectorAll('.genre-btn');
    if (!genreContainer || !genreBtns.length) return;
    function filterMovies(genre) {
        const filtered = genre === 'all' ? movies : movies.filter(m => m.genre === genre);
        genreContainer.innerHTML = filtered.map(movie => `
            <div class="movie-card" onclick="window.location.href='movie.php?id=${movie.id}'">
                <img src="${movie.poster}" alt="${movie.title}" class="movie-poster">
                <div class="movie-info">
                    <h3>${movie.title}</h3>
                    <div class="movie-meta">
                        <span class="rating"><i class="fas fa-star"></i> ${movie.rating}</span>
                        <span>${movie.year}</span>
                    </div>
                </div>
            </div>`).join('');
    }
    genreBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            genreBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterMovies(btn.dataset.genre);
        });
    });
    filterMovies('all');
}

function setupSearch() {
    if (!searchInput || !searchResults) return;
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        if (query.length < 2) {
            searchResults.classList.remove('active');
            return;
        }
        const movieResults = movies.filter(m => m.title.toLowerCase().includes(query) || m.description.toLowerCase().includes(query));
        const seriesResults = series.filter(s => s.title.toLowerCase().includes(query) || s.description.toLowerCase().includes(query));
        const allResults = [...movieResults, ...seriesResults].slice(0, 10);
        if (allResults.length > 0) {
            searchResults.innerHTML = allResults.map(item => `
                <div class="search-result-item" onclick="window.location.href='${item.seasons ? 'series' : 'movie'}.php?id=${item.id}'">
                    <img src="${item.poster}" alt="${item.title}" class="search-result-image">
                    <div class="search-result-info">
                        <h4>${item.title}</h4>
                        <p>${item.seasons ? `${item.seasons} сезона` : item.duration} • ${item.genreName} • ${item.year}</p>
                    </div>
                </div>`).join('');
            searchResults.classList.add('active');
        } else {
            searchResults.innerHTML = '<div class="search-result-item">Ничего не найдено</div>';
            searchResults.classList.add('active');
        }
    });
}

function displayCollections() {
    const grid = document.querySelector('.collection-grid');
    if (!grid) return;
    const main = collections.slice(0, 3);
    grid.innerHTML = main.map(c => `
        <div class="collection-card" onclick="window.location.href='collection.php?id=${c.id}'"
             style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('${c.image}')">
            <div class="collection-info">
                <h3>${c.title}</h3>
                <p>${c.items.length} фильмов и сериалов</p>
            </div>
        </div>`).join('');
}

function displayAllCollections() {
    const grid = document.getElementById('allCollectionsGrid');
    if (!grid) return;
    grid.innerHTML = collections.map(c => `
        <div class="collection-card-large" onclick="window.location.href='collection.php?id=${c.id}'">
            <div class="collection-image" style="background-image: url('${c.image}')">
                <div class="collection-overlay">
                    <h3>${c.title}</h3>
                    <p>${c.description}</p>
                    <span class="collection-count">${c.items.length} позиций</span>
                </div>
            </div>
        </div>`).join('');
}

function loadCollectionPage() {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    if (!id) { window.location.href = 'collections.php'; return; }
    const collection = collections.find(c => c.id === parseInt(id));
    if (!collection) {
        const container = document.querySelector('.container');
        if (container) container.innerHTML = `<div style="text-align:center;padding:100px 20px;"><h2 style="color:#e50914;font-size:2rem;">404</h2><p style="color:white;font-size:1.2rem;margin:20px 0;">Подборка не найдена</p><a href="collections.php" class="btn-primary">Все подборки</a></div>`;
        return;
    }
    const titleEl = document.getElementById('collectionTitle');
    const descEl = document.getElementById('collectionDescription');
    const countEl = document.getElementById('collectionCount');
    if (titleEl) titleEl.textContent = collection.title;
    if (descEl) descEl.textContent = collection.description;
    if (countEl) countEl.textContent = `${collection.items.length} фильмов и сериалов`;
    const content = document.getElementById('collectionContent');
    if (!content) return;
    if (collection.items.length === 0) {
        content.innerHTML = '<p class="no-items">В этой подборке пока нет контента</p>';
        return;
    }
    content.innerHTML = collection.items.map(item => {
        if (item.seasons) {
            return `
                <div class="collection-item" onclick="window.location.href='series.php?id=${item.id}'">
                    <img src="${item.poster}" alt="${item.title}" class="item-poster">
                    <div class="item-info">
                        <h3>${item.title}</h3>
                        <div class="item-meta">
                            <span class="rating"><i class="fas fa-star"></i> ${item.rating}</span>
                            <span>${item.year}</span>
                            <span>${item.seasons} ${item.seasons === 1 ? 'сезон' : 'сезона'}</span>
                        </div>
                        <p class="item-description">${item.description.substring(0, 100)}${item.description.length > 100 ? '...' : ''}</p>
                    </div>
                </div>`;
        } else {
            return `
                <div class="collection-item" onclick="window.location.href='movie.php?id=${item.id}'">
                    <img src="${item.poster}" alt="${item.title}" class="item-poster">
                    <div class="item-info">
                        <h3>${item.title}</h3>
                        <div class="item-meta">
                            <span class="rating"><i class="fas fa-star"></i> ${item.rating}</span>
                            <span>${item.year}</span>
                            <span>${item.duration}</span>
                        </div>
                        <p class="item-description">${item.description.substring(0, 100)}${item.description.length > 100 ? '...' : ''}</p>
                    </div>
                </div>`;
        }
    }).join('');
}

function loadContentPage() {
    const urlParams = new URLSearchParams(window.location.search);
    const contentId = urlParams.get('id');
    if (!contentId) { window.location.href = 'index.php'; return; }
    const isSeries = window.location.pathname.includes('series.php');
    let content = isSeries ? series.find(s => s.id === parseInt(contentId)) : movies.find(m => m.id === parseInt(contentId));
    if (!content) {
        const container = document.querySelector('.container');
        if (container) container.innerHTML = `<div style="text-align:center;padding:100px 20px;"><h2 style="color:#e50914;font-size:2rem;">404</h2><p style="color:white;font-size:1.2rem;margin:20px 0;">Контент не найден</p><a href="index.php" class="btn-primary">Вернуться на главную</a></div>`;
        return;
    }
    const titleEl = document.getElementById('movieTitle');
    const genreEl = document.getElementById('movieGenre');
    const yearEl = document.getElementById('movieYear');
    const ratingEl = document.getElementById('movieRating');
    const descriptionEl = document.getElementById('movieDescription');
    const posterEl = document.getElementById('moviePoster');
    if (titleEl) titleEl.textContent = content.title;
    if (genreEl) genreEl.textContent = content.genreName;
    if (yearEl) yearEl.textContent = content.year;
    if (ratingEl) ratingEl.innerHTML = `<i class="fas fa-star"></i> ${content.rating || '0.0'}`;
    if (descriptionEl) descriptionEl.textContent = content.description;
    if (posterEl) posterEl.src = content.poster || 'https://via.placeholder.com/300x450/1a1a1a/e50914?text=Нет+постера';
    if (isSeries) {
        const seasonsEl = document.getElementById('movieSeasons');
        if (seasonsEl) seasonsEl.textContent = content.seasons === 1 ? '1 сезон' : `${content.seasons} сезона`;
    } else {
        const durationEl = document.getElementById('movieDuration');
        if (durationEl) durationEl.textContent = content.duration || '';
    }
    loadReviews();
}

function loadReviews() {
    const reviewsList = document.getElementById('reviewsList');
    if (!reviewsList) return;
    const reviews = [
        { user: 'Анна', rating: 5, text: 'Отличный фильм! Обязательно к просмотру.', date: '20.11.2026' },
        { user: 'Михаил', rating: 4, text: 'Хороший сюжет, отличная игра актеров.', date: '19.11.2026' },
        { user: 'Елена', rating: 5, text: 'Один из лучших фильмов года!', date: '18.11.2026' },
        { user: 'Дмитрий', rating: 5, text: 'Визуально шикарно, сюжет держит в напряжении.', date: '17.11.2026' },
        { user: 'Ольга', rating: 4, text: 'Очень понравилось, буду пересматривать.', date: '16.11.2026' }
    ];
    reviewsList.innerHTML = reviews.map(review => `
        <div class="review-card">
            <div class="review-header">
                <strong>${review.user}</strong>
                <span class="review-rating">${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}</span>
            </div>
            <p>${review.text}</p>
            <small>${review.date}</small>
        </div>`).join('');
}

function setupRatingStars() {
    const stars = document.querySelectorAll('.stars i');
    if (!stars.length) return;
    stars.forEach(star => {
        star.addEventListener('click', () => {
            const rating = star.dataset.rating;
            stars.forEach((s, index) => {
                if (index < rating) { s.classList.remove('far'); s.classList.add('fas', 'active'); }
                else { s.classList.remove('fas', 'active'); s.classList.add('far'); }
            });
        });
    });
}

const reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
    reviewForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Спасибо за ваш отзыв!');
        reviewForm.reset();
        document.querySelectorAll('.stars i').forEach(star => {
            star.classList.remove('fas', 'active');
            star.classList.add('far');
        });
    });
}

document.addEventListener('DOMContentLoaded', async () => {
    // Загружаем данные из БД
    try {
        const res = await fetch('api.php');
        const data = await res.json();
        movies = data.movies;
        series = data.series;
        collections = data.collections;
    } catch (e) {
        console.error('Ошибка загрузки данных', e);
    }

    const currentPath = window.location.pathname;
    if (currentPath.includes('movie.php') || currentPath.includes('series.php')) {
        loadContentPage();
        setupRatingStars();
    } else if (currentPath.includes('collection.php')) {
        loadCollectionPage();
    } else if (currentPath.includes('collections.php')) {
        displayAllCollections();
    } else {
        displayCollections();
        displayTrending();
        displayMovies();
        displaySeries();
        displayNewMovies();
        displayNewSeries();
        displayRecommended();
        setupGenreFilters();
        setupSearch();
        setupHorizontalScroll('trendingContainer', null, null);
        setupHorizontalScroll('moviesContainer', 'scrollMoviesLeft', 'scrollMoviesRight');
        setupHorizontalScroll('seriesContainer', 'scrollSeriesLeft', 'scrollSeriesRight');
        setupHorizontalScroll('newMoviesContainer', null, null);
        setupHorizontalScroll('newSeriesContainer', null, null);
        setupHorizontalScroll('recommendedContainer', null, null);
    }

    const mobileBtn = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('navMenu');
    if (mobileBtn && menu) {
        mobileBtn.addEventListener('click', () => menu.classList.toggle('active'));
    }
    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => menu && menu.classList.remove('active'));
    });

    document.addEventListener('click', (e) => {
        if (!searchPanel?.contains(e.target) && !searchBtn?.contains(e.target)) {
            if (searchPanel) searchPanel.classList.remove('active');
            if (searchResults) searchResults.classList.remove('active');
        }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
});