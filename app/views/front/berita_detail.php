<?php if ($item): ?>
  <h2><?= htmlspecialchars($item['title']) ?></h2>
  <p><em>Dipublikasikan pada <?= htmlspecialchars($item['published_at']) ?></em></p>
  <div class="card">
    <p><?= nl2br(htmlspecialchars($item['content'])) ?></p>
  </div>
  <a class="btn" href="/index.php?route=berita">← Kembali ke daftar berita</a>
<?php else: ?>
  <p>Berita tidak ditemukan.</p>
<?php endif; ?>