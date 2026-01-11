<h2>Dashboard</h2>
<p>Selamat datang, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>)</p>

<div class="menu-grid">
  <?php if ($user['role'] === 'admin'): ?>
    <a class="card" href="/index.php?route=admin/users">Manajemen User</a>
    <a class="card" href="/index.php?route=admin/news">Manajemen Berita</a>
    <a class="card" href="/index.php?route=admin/testimonials">Manajemen Testimonial</a>
    <a class="card" href="/index.php?route=admin/market">Manajemen Market</a>
    <a class="card" href="/index.php?route=admin/settings">Pengaturan Website</a>
  <?php elseif ($user['role'] === 'publisher'): ?>
    <a class="card" href="/index.php?route=admin/news">Manajemen Berita</a>
    <a class="card" href="/index.php?route=admin/testimonials">Manajemen Testimonial</a>
  <?php elseif ($user['role'] === 'shopkeeper'): ?>
    <a class="card" href="/index.php?route=admin/market">Manajemen Market</a>
  <?php endif; ?>
</div>