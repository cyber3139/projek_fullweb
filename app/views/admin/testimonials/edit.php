<form method="post" action="/index.php?route=admin/testimonials/save">
  <input type="hidden" name="id" value="<?= $item['id'] ?>">

  <label>Nama</label>
  <input type="text" name="author_name" value="<?= htmlspecialchars($item['author_name']) ?>" required>

  <label>Role</label>
  <input type="text" name="author_role" value="<?= htmlspecialchars($item['author_role']) ?>">

  <label>Content</label>
  <textarea name="content" required><?= htmlspecialchars($item['content']) ?></textarea>

  <label>Rating (1-5)</label>
  <input type="number" name="rating" min="1" max="5" value="<?= (int)$item['rating'] ?>" required>

  <label>Featured</label>
  <input type="checkbox" name="is_featured" value="1" <?= $item['is_featured'] ? 'checked' : '' ?>>

  <button type="submit" class="btn">Update</button>
</form>