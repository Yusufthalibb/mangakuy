<?php
// index.php
require_once 'includes/functions.php';

 $url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home';
 $urlParts = explode('/', $url);

 $pageName = $urlParts[0];
 $params = array_slice($urlParts, 1);

// Memuat template header
require_once 'includes/header.php';

// Logika routing
switch ($pageName) {
    case 'home':
        require_once 'pages/home.php';
        break;
    case 'mangalist':
        require_once 'pages/mangalist.php';
        break;
    case 'search':
        require_once 'pages/search.php';
        break;
    case 'top':
        require_once 'pages/top.php';
        break;
    case 'genre':
        require_once 'pages/genre.php';
        break;
    case 'manga':
        if (isset($params[0]) && is_numeric($params[0])) {
            $mangaId = $params[0];
            require_once 'pages/detail.php';
        } else {
            echo '<h1>404 - Manga Not Found</h1>';
        }
        break;
    default:
        echo '<h1>404 - Page Not Found</h1>';
        break;
}

// Memuat template footer
require_once 'includes/footer.php';
?>