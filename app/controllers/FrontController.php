<?php
function front_router($route) {
  switch ($route) {
    case 'home':
      $title = 'Home';
      require_once __DIR__ . '/../core/db.php';
      require_once __DIR__ . '/../models/Testimonial.php';
      require_once __DIR__ . '/../models/News.php';

      $featured = Testimonial::featured();   // ambil testimoni unggulan
      $latestNews = News::all();             // ambil berita terbaru

      include __DIR__ . '/../views/layouts/header.php';
      include __DIR__ . '/../views/front/home.php';
      include __DIR__ . '/../views/layouts/footer.php';
      break;

    case 'services':
      $title = 'Services';
      include __DIR__ . '/../views/layouts/header.php';
      include __DIR__ . '/../views/front/services.php';
      include __DIR__ . '/../views/layouts/footer.php';
      break;

    case 'berita':
      $title = 'Berita';
      require_once __DIR__ . '/../core/db.php';
      require_once __DIR__ . '/../models/News.php';

      $news = News::all();

      include __DIR__ . '/../views/layouts/header.php';
      include __DIR__ . '/../views/front/berita_list.php';
      include __DIR__ . '/../views/layouts/footer.php';
      break;

    case 'berita/detail':
      $title = 'Detail Berita';
      require_once __DIR__ . '/../core/db.php';
      require_once __DIR__ . '/../models/News.php';

      $id = $_GET['id'] ?? null;
      $item = $id ? News::find($id) : null;

      include __DIR__ . '/../views/layouts/header.php';
      include __DIR__ . '/../views/front/berita_detail.php';
      include __DIR__ . '/../views/layouts/footer.php';
      break;

    case 'testimonials':
      $title = 'Testimonials';
      require_once __DIR__ . '/../core/db.php';
      require_once __DIR__ . '/../models/Testimonial.php';

      $testimonials = Testimonial::all();

      include __DIR__ . '/../views/layouts/header.php';
      include __DIR__ . '/../views/front/testimonials.php';
      include __DIR__ . '/../views/layouts/footer.php';
      break;

    case 'market':
  $title = 'Market';
  require_once __DIR__ . '/../core/db.php';
  require_once __DIR__ . '/../models/Market.php';

  // ambil produk aktif dari database
  $featuredProducts = Market::active(20);

  include __DIR__ . '/../views/layouts/header.php';
  include __DIR__ . '/../views/front/market_list.php';
  include __DIR__ . '/../views/layouts/footer.php';
  break;

    case 'contact':
      $title = 'Contact';
      include __DIR__ . '/../views/layouts/header.php';
      include __DIR__ . '/../views/front/contact.php';
      include __DIR__ . '/../views/layouts/footer.php';
      break;

    default:
      http_response_code(404);
      echo "404 Not Found";
      break;
  }
}