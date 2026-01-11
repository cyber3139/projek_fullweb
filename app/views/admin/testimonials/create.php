<form method="post" action="/index.php?route=admin/testimonials/save">
  <label>Nama</label>
  <input type="text" name="author_name" required>

  <label>Role</label>
  <input type="text" name="author_role">

  <label>Content</label>
  <textarea name="content" required></textarea>

  <label>Rating (1-5)</label>
  <input type="number" name="rating" min="1" max="5" required>

  <label>Featured</label>
  <input type="checkbox" name="is_featured" value="1">

  <button type="submit" class="btn">Simpan</button>
</form>