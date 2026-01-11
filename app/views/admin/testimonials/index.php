<h2>Kelola Testimonial</h2>
<a class="btn" href="/index.php?route=admin/testimonials/create">+ Tambah Testimonial</a>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Role</th>
      <th>Content</th>
      <th>Rating</th>
      <th>Featured</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($testimonials as $t): ?>
      <tr>
        <td><?= (int)$t['id'] ?></td>
        <td><?= htmlspecialchars($t['author_name']) ?></td>
        <td><?= htmlspecialchars($t['author_role']) ?></td>
        <td><?= htmlspecialchars($t['content']) ?></td>
        <td><?= (int)$t['rating'] ?></td>
        <td><?= $t['is_featured'] ? 'Yes' : 'No' ?></td>
        <td>
          <a class="btn" href="/index.php?route=admin/testimonials/edit&id=<?= (int)$t['id'] ?>">Edit</a>
          <a class="btn btn-danger" href="/index.php?route=admin/testimonials/delete&id=<?= (int)$t['id'] ?>"
             onclick="return confirm('Yakin hapus testimonial ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>