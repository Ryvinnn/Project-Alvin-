<?php
include 'data.php';

$jenis = 'putih-abu';
if (isset($_GET['jenis']) && isset($daftar_seragam[$_GET['jenis']])) {
    $jenis = $_GET['jenis'];
}

$seragam = $daftar_seragam[$jenis];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok <?php echo $seragam['nama']; ?> - KOPSIS SKALASMA 2026</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-foto"></div>
    <div class="bg-overlay"></div>

    <div class="halaman-dalam">
        <div class="baris-atas-dalam">
            <a href="menu.php">
                <img src="assets/images/logo-sekolah.png" alt="Logo SMKN 11 Malang" class="logo-pojok">
            </a>
            <h1 class="judul-besar-kanan">CEK SERAGAM</h1>
        </div>

        <div class="pita-gelap">
            <div class="konten-stok">
                <div class="kolom-foto-stok">
                    <img src="<?php echo $seragam['gambar']; ?>" alt="<?php echo $seragam['nama']; ?>">
                    <h2><?php echo $seragam['nama']; ?></h2>
                </div>

                <div class="kolom-tabel-stok">
                    <h3 class="subjudul-stok">TERSEDIA UKURAN:</h3>
                    <div class="bungkus-tabel">
                        <table class="tabel-stok">
                            <tr>
                                <th>No</th>
                                <th>Ukuran</th>
                                <th>Stok</th>
                            </tr>
                            <?php
                            $no = 1;
                            foreach ($seragam['stok'] as $ukuran => $jumlah) {
                            ?>
                                <tr>
                                    <td><?php echo $no; ?>.</td>
                                    <td><?php echo $ukuran; ?></td>
                                    <td><?php echo $jumlah; ?></td>
                                </tr>
                            <?php
                                $no++;
                            }
                            ?>
                        </table>
                    </div>
                </div>

                <div class="kolom-aksi-stok">
                    <a href="jadwal.php?jenis=<?php echo $jenis; ?>" class="tombol-canva tombol-jadwal-besar">
                        LIHAT JADWAL PENGAMBILAN
                    </a>

                    <div class="aksi-sekunder">
                        <a href="seragam.php" class="tombol-canva tombol-kecil">PILIH SERAGAM LAIN</a>
                        <a href="pembayaran.php?jenis=<?php echo $jenis; ?>" class="tombol-canva tombol-kecil">CEK HARGA</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="navigasi-bawah">
            <a href="seragam.php" class="tombol-canva tombol-kecil">KEMBALI</a>
            <a href="menu.php" class="tombol-canva tombol-kecil">MENU UTAMA</a>
        </div>
    </div>
</body>
</html>
