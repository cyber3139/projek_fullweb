<h2>Edit Berita</h2>
<form method="post" action="/index.php?route=admin/news/save">
  <input type="hidden" name="id" value="<?= $item['id'] ?>">

  <label>Judul</label>
  <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>" required>

  <label>Excerpt</label>
  <textarea name="excerpt"><?= htmlspecialchars($item['excerpt']) ?></textarea>

  <label>Konten</label>
  <textarea name="content"><?= htmlspecialchars($item['content']) ?></textarea>

  <label>Status</label>
  <select name="status">
    <option value="draft" <?= $item['status']=='draft'?'selected':'' ?>>Draft</option>
    <option value="published" <?= $item['status']=='published'?'selected':'' ?>>Published</option>
  </select>

  <button type="submit" class="btn">Update</button>
</form>