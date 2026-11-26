<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Location: menu.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - KOPSIS SKALASMA 2026</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-foto"></div>
    <div class="bg-overlay"></div>

    <div class="header-atas">
        <a href="index.php">
            <img src="assets/images/logo-sekolah.png" alt="Logo SMKN 11 Malang" class="logo-pojok">
        </a>
    </div>

    <div class="wadah-form-tengah">
        <form action="register.php" method="post" class="panel-kaca">
            <div class="ikon-user">
                <div class="ikon-kepala"></div>
                <div class="ikon-badan"></div>
            </div>

            <div class="baris-input">
                <label for="nama">NAMA:</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="baris-input">
                <label for="kelas">KELAS:</label>
                <input type="text" id="kelas" name="kelas" required>
            </div>

            <div class="baris-input">
                <label for="email">EMAIL:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="baris-input">
                <label for="password">PASSWORD:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="grup-tombol-form">
                <button type="submit" class="tombol-canva tombol-hijau">DAFTAR</button>
                <a href="index.php" class="tombol-canva tombol-merah">BATAL</a>
            </div>

            <p class="link-bawah-form">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </p>
        </form>
    </div>
</body>
</html>
