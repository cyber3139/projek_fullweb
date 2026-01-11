<?php
function admin_router($route) {
  switch ($route) {
    case 'admin/dashboard':
      $title = 'Admin Dashboard';
      include __DIR__ . '/../views/layouts/admin_header.php';
      include __DIR__ . '/../views/layouts/admin_sidebar.php';
      include __DIR__ . '/../views/admin/dashboard.php';
      include __DIR__ . '/../views/layouts/admin_footer.php';
      break;

    case 'admin/berita':
      $title = 'Kelola Berita';
      require_once __DIR__ . '/../core/db.php';
      require_once __DIR__ . '/../models/News.php';
      $news = News::all();
      include __DIR__ . '/../views/layouts/admin_header.php';
      include __DIR__ . '/../views/layouts/admin_sidebar.php';
      include __DIR__ . '/../views/admin/berita_list.php';
      include __DIR__ . '/../views/layouts/admin_footer.php';
      break;

    case 'admin/testimonials':
      $title = 'Kelola Testimonial';
      require_once __DIR__ . '/../core/db.php';
      require_once __DIR__ . '/../models/Testimonial.php';
      $testimonials = Testimonial::all();
      include __DIR__ . '/../views/layouts/admin_header.php';
      include __DIR__ . '/../views/layouts/admin_sidebar.php';
      include __DIR__ . '/../views/admin/testimonial_list.php';
      include __DIR__ . '/../views/layouts/admin_footer.php';
      break;

    default:
      http_response_code(404);
      echo "404 Admin Page Not Found";
      break;
  }
}