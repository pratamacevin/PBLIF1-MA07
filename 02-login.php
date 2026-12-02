<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>02 — Login | Aplikasi Pengelolaan Iuran Kas Kelas</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="topbar"><span><b>02 / 07 — Login</b></span><span>WIREFRAME DESKTOP • FR-02 · Login</span></div>
  <header class="appbar"><h1>Aplikasi Pengelolaan Iuran Kas Kelas</h1><span class="meta">Akses pengelola / bendahara kelas</span></header>

  <main class="center">
    <div class="auth">
      <div>
        <div class="eyebrow">Akses pengelola kas kelas</div>
        <h2>Kelola iuran dan kas dalam satu tempat</h2>
        <p class="lead">Masuk sebagai pengelola atau bendahara untuk memantau pembayaran siswa, mencatat pemasukan dan pengeluaran, serta melihat saldo kas kelas.</p>
        <div class="note">Gunakan akun yang sudah terdaftar. Belum memiliki akun pengelola? Pilih Registrasi pada formulir Login.</div>
      </div>

      <form class="card">
        <h3>Login</h3>
        <p class="sub">Masukkan data akun pengelola / bendahara.</p>
        <label for="user">Username</label>
        <input id="user" type="text" placeholder="Masukkan username">
        <label for="pw">Password</label>
        <input id="pw" type="password" placeholder="Masukkan password">
        <a class="btn block" href="03-dashboard.php">Masuk</a>
        <p class="switch">Belum punya akun? <a href="01-registrasi.php">Registrasi</a></p>
      </form>
    </div>
  </main>

  <footer class="footer"><span>Rancangan struktur &amp; fungsi • Bukan prototipe interaktif</span><span>02 — Login</span></footer>
</body>
</html>
