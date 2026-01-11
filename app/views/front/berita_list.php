<h2>Latest News</h2>

‎<div class="page-wrapper">
<div class="grid grid-2">
  <?php if (!empty($news)): ?>
    <?php foreach ($news as $n): ?>
      <div class="card">
        <h3><?= htmlspecialchars($n['title']) ?></h3>
        <p><?= htmlspecialchars($n['excerpt']) ?></p>
        <a class="btn" href="/index.php?route=berita/detail&id=<?= (int)$n['id'] ?>">Baca Selengkapnya</a>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Tidak ada berita tersedia.</p>
  <?php endif; ?>
</div>