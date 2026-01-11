<!-- Latest News -->
<h2 style="margin-top:24px;">Latest News</h2>
<div class="grid grid-2">
  <?php if (!empty($latestNews)): ?>
    <?php foreach ($latestNews as $n): ?>
      <div class="card">
        <h3><?= htmlspecialchars($n['title']) ?></h3>
        <p><?= htmlspecialchars($n['excerpt']) ?></p>
        <a class="btn" href="/index.php?route=berita/detail&id=<?= (int)$n['id'] ?>">
          Baca Selengkapnya
        </a>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Tidak ada berita terbaru.</p>
  <?php endif; ?>
</div>

<!-- Testimonials -->
<h2 style="margin-top:24px;">Testimonials</h2>
<div class="grid grid-3">
  <?php if (!empty($featured)): ?>
    <?php foreach ($featured as $t): ?>
      <div class="card">
        <p>"<?= htmlspecialchars($t['content']) ?>"</p>
        <p><strong><?= htmlspecialchars($t['author_name']) ?></strong> - 
           <?= htmlspecialchars($t['author_role']) ?></p>
        <p>Rating: <?= (int)$t['rating'] ?>/5</p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Tidak ada testimonial tersedia.</p>
  <?php endif; ?>
</div>