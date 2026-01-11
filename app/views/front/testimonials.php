
‎<div class="page-wrapper">
<h2>Testimonials</h2>
<div class="grid grid-3">
  <?php foreach ($testimonials as $t): ?>
    <div class="card">
      <p>"<?= htmlspecialchars($t['content']) ?>"</p>
      <p><strong><?= htmlspecialchars($t['author_name']) ?></strong> - <?= htmlspecialchars($t['author_role']) ?></p>
      <p>Rating: <?= (int)$t['rating'] ?>/5</p>
    </div>
  <?php endforeach; ?>
</div>