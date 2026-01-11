
‎<div class="page-wrapper">
<!-- market -->
<h2>Produk Terbaru</h2>
<div class="product-grid">
  <?php foreach ($featuredProducts as $p): ?>
    <div class="product-card">
      <?php if ($p['image']): ?>
        <img src="/uploads/market/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
      <?php endif; ?>
      <h3><?= htmlspecialchars($p['name']) ?></h3>
      <p>SKU: <?= htmlspecialchars($p['sku']) ?></p>
      <p><?= htmlspecialchars($p['description']) ?></p>
      <p>Harga: Rp<?= number_format($p['price'],0,',','.') ?></p>
      <p>Stock: <?= (int)$p['stock'] ?></p>
    </div>
  <?php endforeach; ?>
</div>