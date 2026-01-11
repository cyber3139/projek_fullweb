<?php
session_start();

// Ambil route dari query string
$route = $_GET['route'] ?? 'home';

// Routing utama
switch ($route) {
  // Halaman front
  case 'home':
  case 'services':
  case 'berita':
  case 'berita/detail':
  case 'testimonials':
  case 'market':
  case 'contact':
    require __DIR__ . '/../app/controllers/FrontController.php';
    front_router($route);
    break;

  // Halaman admin
  case 'admin/login':
  case 'admin/login/process':
  case 'admin/logout':
    require __DIR__ . '/../app/controllers/AuthController.php';
    auth_router($route);
    break;

  case 'admin/dashboard':
    require __DIR__ . '/../app/controllers/DashboardController.php';
    dashboard_router($route);
    break;

  case 'admin/users':
  case 'admin/users/create':
  case 'admin/users/edit':
  case 'admin/users/save':
  case 'admin/users/delete':
    require __DIR__ . '/../app/controllers/UserController.php';
    user_router($route);
    break;

  case 'admin/news':
  case 'admin/news/create':
  case 'admin/news/edit':
  case 'admin/news/save':
  case 'admin/news/delete':
    require __DIR__ . '/../app/controllers/NewsController.php';
    news_router($route);
    break;

  case 'admin/testimonials':
  case 'admin/testimonials/create':
  case 'admin/testimonials/edit':
  case 'admin/testimonials/save':
  case 'admin/testimonials/delete':
    require __DIR__ . '/../app/controllers/TestimonialController.php';
    testimonial_router($route);
    break;

  case 'admin/market':
  case 'admin/market/create':
  case 'admin/market/edit':
  case 'admin/market/save':
  case 'admin/market/delete':
    require __DIR__ . '/../app/controllers/MarketController.php';
    market_router($route);
    break;

  // Halaman admin Settings
case 'admin/settings':
case 'admin/settings/general':
case 'admin/settings/save':
    require __DIR__ . '/../app/controllers/SettingController.php';
    setting_router($route);
    break;

  default:
    http_response_code(404);
    echo "404 Not Found";
    break;
}