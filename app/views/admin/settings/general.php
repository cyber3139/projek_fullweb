<h1>Pengaturan Umum Website</h1>
<form method="post" action="/index.php?route=admin/settings/save" enctype="multipart/form-data">
  <label>Nama Website</label>
  <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>">

  <label>Tagline</label>
  <input type="text" name="tagline" value="<?= htmlspecialchars($settings['tagline'] ?? '') ?>">

  <label>Logo</label>
  <?php if (!empty($settings['logo'])): ?>
    <img src="/uploads/<?= htmlspecialchars($settings['logo']) ?>" alt="Logo" width="100">
  <?php endif; ?>
  <input type="file" name="logo">

  <label>Email Kontak</label>
  <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>">

  <label>Telepon Kontak</label>
  <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>">

  <button type="submit">Simpan</button>
</form>