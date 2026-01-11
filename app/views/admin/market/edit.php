<form method="post" action="/index.php?route=admin/market/save" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $item['id'] ?>">

  <label>Nama Produk</label>
  <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required>

  <label>SKU</label>
  <input type="text" name="sku" value="<?= htmlspecialchars($item['sku']) ?>" required>

  <label>Deskripsi</label>
  <textarea name="description"><?= htmlspecialchars($item['description']) ?></textarea>

  <label>Harga</label>
  <input type="number" step="0.01" name="price" value="<?= $item['price'] ?>" required>

  <label>Stock</label>
  <input type="number" name="stock" value="<?= $item['stock'] ?>" required>

  <label>Image</label>
  <?php if ($item['image']): ?>
    <img src="/uploads/market/<?= htmlspecialchars($item['image']) ?>" width="60"><br>
  <?php endif; ?>
  <input type="file" name="image">

  <label>Status</label>
  <select name="status">
    <option value="active" <?= $item['status']=='active'?'selected':'' ?>>Active</option>
    <option value="inactive" <?= $item['status']=='inactive'?'selected':'' ?>>Inactive</option>
  </select>

  <button type="submit" class="btn">Update</button>
</form>