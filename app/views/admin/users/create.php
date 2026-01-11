<h2>Tambah User</h2>
<form method="post" action="/index.php?route=admin/users/save">
  <label>Username</label>
  <input type="text" name="username" required>

  <label>Email</label>
  <input type="email" name="email" required>

  <label>Password</label>
  <input type="password" name="password" required>

  <label>Role</label>
  <select name="role">
    <option value="admin">Admin</option>
    <option value="editor">Editor</option>
    <option value="user">User</option>
  </select>

  <button type="submit" class="btn">Simpan</button>
</form>