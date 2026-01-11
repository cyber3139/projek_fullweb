<h3>Pencarian</h3>
<form method="get" action="/index.php">
  <input type="text" name="q" placeholder="Cari..." class="input">
  <button type="submit" class="btn">Cari</button>
</form>

<h3>Login Anggota</h3>
<form method="post" action="/index.php?route=auth/login">
  <input type="text" name="username" placeholder="Username" class="input">
  <input type="password" name="password" placeholder="Password" class="input">
  <button type="submit" class="btn">Masuk</button>
</form>

<h3>Jajak Pendapat</h3>
<p>Bagaimana tampilan website ini?</p>
<form>
  <label><input type="radio" name="poll"> Bagus</label><br>
  <label><input type="radio" name="poll"> Cukup</label><br>
  <label><input type="radio" name="poll"> Perlu perbaikan</label><br>
  <button class="btn">Kirim</button>
</form>

<h3>Statistik</h3>
<p>Pengunjung hari ini: 123</p>
<p>Total pengunjung: 5.432</p>