<h2>Kelola Produk Market</h2>
<a class="btn" href="/index.php?route=admin/market/create">+ Tambah Produk</a>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>SKU</th>
      <th>Deskripsi</th>
      <th>Harga</th>
      <th>Stock</th>
      <th>Image</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): ?>
      <tr>
        <td><?= (int)$item['id'] ?></td>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= htmlspecialchars($item['sku']) ?></td>
        <td><?= htmlspecialchars($item['description']) ?></td>
        <td><?= number_format($item['price'],2) ?></td>
        <td><?= (int)$item['stock'] ?></td>
        <td>
          <?php if ($item['image']): ?>
            <img src="/uploads/market/<?= htmlspecialchars($item['image']) ?>" width="60">
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($item['status']) ?></td>
        <td>
          <a class="btn" href="/index.php?route=admin/market/edit&id=<?= (int)$item['id'] ?>">Edit</a>
          <a class="btn btn-danger" href="/index.php?route=admin/market/delete&id=<?= (int)$item['id'] ?>"
             onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>