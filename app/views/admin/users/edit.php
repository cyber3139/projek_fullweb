<h2>Edit User</h2>
<form method="post" action="/index.php?route=admin/users/save">
  <input type="hidden" name="id" value="<?= $item['id'] ?>">

  <label>Username</label>
  <input type="text" name="username" value="<?= htmlspecialchars($item['username']) ?>" required>

  <label>Email</label>
  <input type="email" name="email" value="<?= htmlspecialchars($item['email']) ?>" required>

  <label>Role</label>
  <select name="role">
    <option value="admin" <?= $item['role']=='admin'?'selected':'' ?>>Admin</option>
    <option value="editor" <?= $item['role']=='editor'?'selected':'' ?>>Editor</option>
    <option value="user" <?= $item['role']=='user'?'selected':'' ?>>User</option>
  </select>

  <button type="submit" class="btn">Update</button>
</form>