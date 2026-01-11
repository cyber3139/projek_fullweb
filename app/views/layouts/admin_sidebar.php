<?php
// pastikan session sudah dimulai di index.php
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? null;
?>
<aside class="sidebar">
  <ul>
    <li><a href="/index.php?route=admin/dashboard">Dashboard</a></li>

    <?php if ($role === 'admin'): ?>
      <li><a href="/index.php?route=admin/users">User</a></li>
      <li><a href="/index.php?route=admin/news">Berita</a></li>
      <li><a href="/index.php?route=admin/testimonials">Testimonial</a></li>
      <li><a href="/index.php?route=admin/market">Market</a></li>
      <li><a href="/index.php?route=admin/settings">Pengaturan</a></li>

    <?php elseif ($role === 'publisher'): ?>
      <li><a href="/index.php?route=admin/news">Berita</a></li>
      <li><a href="/index.php?route=admin/testimonials">Testimonial</a></li>

    <?php elseif ($role === 'shopkeeper'): ?>
      <li><a href="/index.php?route=admin/market">Market</a></li>
    <?php endif; ?>

    <li><a href="/index.php?route=admin/logout">Logout</a></li>
  </ul>
</aside>