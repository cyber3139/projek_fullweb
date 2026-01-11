<form method="post" action="/index.php?route=admin/market/save" enctype="multipart/form-data">
  <label>Nama Produk</label>
  <input type="text" name="name" required>

  <label>SKU</label>
  <input type="text" name="sku" required>

  <label>Deskripsi</label>
  <textarea name="description"></textarea>

  <label>Harga</label>
  <input type="number" step="0.01" name="price" required>

  <label>Stock</label>
  <input type="number" name="stock" required>

  <label>Image</label>
  <input type="file" name="image">

  <label>Status</label>
  <select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>

  <button type="submit" class="btn">Simpan</button>
</form>