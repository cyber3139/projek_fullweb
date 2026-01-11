<h2>Manajemen User</h2>
<a class="btn" href="/index.php?route=admin/users/create">+ Tambah User</a>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $user): ?>
      <tr>
        <td><?= (int)$user['id'] ?></td>
        <td><?= htmlspecialchars($user['name']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars($user['role']) ?></td>
        <td>
          <a class="btn" href="/index.php?route=admin/users/edit&id=<?= (int)$user['id'] ?>">Edit</a>
          <a class="btn btn-danger" href="/index.php?route=admin/users/delete&id=<?= (int)$user['id'] ?>"
             onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>