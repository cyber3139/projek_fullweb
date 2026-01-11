<h2>Kelola Berita</h2>
<a class="btn" href="/index.php?route=admin/news/create">+ Tambah Berita</a>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Judul</th>
      <th>Excerpt</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($news as $n): ?>
      <tr>
        <td><?= (int)$n['id'] ?></td>
        <td><?= htmlspecialchars($n['title']) ?></td>
        <td><?= htmlspecialchars($n['excerpt']) ?></td>
        <td><?= htmlspecialchars($n['status']) ?></td>
        <td>
          <a class="btn" href="/index.php?route=admin/news/edit&id=<?= (int)$n['id'] ?>">Edit</a>
          <a class="btn btn-danger" href="/index.php?route=admin/news/delete&id=<?= (int)$n['id'] ?>" 
             onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>