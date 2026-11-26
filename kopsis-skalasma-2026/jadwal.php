<?php
include 'data.php';

$jenis_dipilih = '';
if (isset($_GET['jenis'])) {
    $jenis_dipilih = $_GET['jenis'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pengambilan - KOPSIS SKALASMA 2026</title>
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
            <h1 class="judul-besar-kanan">JADWAL PENGAMBILAN</h1>
        </div>

        <div class="pita-gelap">
            <div class="wadah-konten-pita">
                <div class="info-lokasi-box">
                    <strong>Informasi Pengambilan:</strong> Pengambilan seragam dilakukan secara langsung di
                    <strong>KOPSIS SMKN 11 Malang</strong> sesuai jadwal yang telah ditentukan. Harap datang tepat waktu.
                </div>

                <div class="bungkus-tabel">
                    <table class="tabel-data-umum">
                        <tr>
                            <th>No</th>
                            <th>Nama Seragam</th>
                            <th>Tanggal Pengambilan</th>
                            <th>Jam Pengambilan</th>
                            <th>Lokasi</th>
                            <th>Keterangan Tambahan</th>
                        </tr>
                        <?php
                        $no = 1;
                        foreach ($jadwal_pengambilan as $jadwal) {
                            $kelas_baris = '';
                            if ($jadwal['id'] == $jenis_dipilih) {
                                $kelas_baris = 'baris-dipilih';
                            }
                        ?>
                            <tr class="<?php echo $kelas_baris; ?>">
                                <td><?php echo $no; ?>.</td>
                                <td><strong><?php echo $jadwal['nama_seragam']; ?></strong></td>
                                <td><?php echo $jadwal['tanggal']; ?></td>
                                <td><?php echo $jadwal['jam']; ?></td>
                                <td><?php echo $jadwal['lokasi']; ?></td>
                                <td><?php echo $jadwal['keterangan']; ?></td>
                            </tr>
                        <?php
                            $no++;
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>

        <div class="navigasi-bawah">
            <a href="menu.php" class="tombol-canva tombol-kecil">MENU UTAMA</a>
            <div class="aksi-sekunder">
                <a href="seragam.php" class="tombol-canva tombol-kecil">CEK SERAGAM</a>
                <a href="pembayaran.php" class="tombol-canva tombol-kecil">PEMBAYARAN / TAGIHAN</a>
            </div>
        </div>
    </div>
</body>
</html>
