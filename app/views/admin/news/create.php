<h2>Tambah Berita</h2>
<form method="post" action="/index.php?route=admin/news/save">
  <label>Judul</label>
  <input type="text" name="title" required>

  <label>Excerpt</label>
  <textarea name="excerpt"></textarea>

  <label>Konten</label>
  <textarea name="content"></textarea>

  <label>Status</label>
  <select name="status">
    <option value="draft">Draft</option>
    <option value="published">Published</option>
  </select>

  <button type="submit" class="btn">Simpan</button>
</form>