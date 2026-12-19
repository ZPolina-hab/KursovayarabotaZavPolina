<?php
session_start();

$host = 'localhost';
$db   = 'kinoworld';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Ошибка БД: ' . $e->getMessage());
}

function isLogged() { return isset($_SESSION['user_id']); }
function isAdmin()  { return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1; }

function getSiteData(PDO $pdo) {
    $rows = $pdo->query("SELECT * FROM movies ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

    $movies = [];
    $series = [];

    foreach ($rows as $r) {
        $item = [
            'id'          => (int)$r['id'],
            'title'       => $r['title'],
            'poster'      => $r['poster'],
            'rating'      => (float)$r['rating'],
            'genre'       => $r['genre'],
            'genreName'   => $r['genre_name'],
            'year'        => (int)$r['year'],
            'description' => $r['description'],
            'is_new'      => (int)$r['is_new'],
            'is_trending' => (int)$r['is_trending'],
            'is_recommended' => (int)$r['is_recommended'],
        ];
        if ($r['type'] === 'series') {
            $item['seasons'] = (int)$r['seasons'];
            $series[] = $item;
        } else {
            $item['duration'] = $r['duration'];
            $movies[] = $item;
        }
    }

    $collections = [];
    $collRows = $pdo->query("SELECT * FROM collections ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($collRows as $c) {
        $stmt = $pdo->prepare("
            SELECT m.* FROM movies m
            JOIN collection_movies cm ON cm.movie_id = m.id
            WHERE cm.collection_id = ?
            ORDER BY m.rating DESC
        ");
        $stmt->execute([$c['id']]);
        $items = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $item = [
                'id'        => (int)$r['id'],
                'title'     => $r['title'],
                'poster'    => $r['poster'],
                'rating'    => (float)$r['rating'],
                'genre'     => $r['genre'],
                'genreName' => $r['genre_name'],
                'year'      => (int)$r['year'],
                'description' => $r['description'],
            ];
            if ($r['type'] === 'series') {
                $item['seasons'] = (int)$r['seasons'];
            } else {
                $item['duration'] = $r['duration'];
            }
            $items[] = $item;
        }
        $collections[] = [
            'id'          => (int)$c['id'],
            'title'       => $c['title'],
            'description' => $c['description'],
            'image'       => $c['image'],
            'items'       => $items,
        ];
    }

    return [
        'movies'      => $movies,
        'series'      => $series,
        'collections' => $collections,
    ];
}