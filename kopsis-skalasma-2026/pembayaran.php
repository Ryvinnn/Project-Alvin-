<?php
include 'data.php';

$jenis_pilih = 'putih-abu';
if (isset($_GET['jenis']) && isset($daftar_seragam[$_GET['jenis']])) {
    $jenis_pilih = $_GET['jenis'];
}

$jumlah_beli = 1;
if (isset($_GET['jumlah']) && (int)$_GET['jumlah'] > 0) {
    $jumlah_beli = (int)$_GET['jumlah'];
}

$seragam_pilih = $daftar_seragam[$jenis_pilih];
$total_bayar = $seragam_pilih['harga'] * $jumlah_beli;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran & Tagihan - KOPSIS SKALASMA 2026</title>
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
            <h1 class="judul-besar-kanan">PEMBAYARAN / TAGIHAN</h1>
        </div>

        <div class="pita-gelap">
            <div class="wadah-konten-pita">
                <div class="info-lokasi-box">
                    <strong>Penting:</strong> Website ini hanya untuk mengecek harga dan jumlah yang harus dibayar.
                    <strong>Tidak ada pembayaran online.</strong> Seluruh pembayaran dilakukan secara langsung di
                    <strong>KOPSIS SMKN 11 Malang</strong> pada saat pengambilan seragam.
                </div>

                <div class="tata-pembayaran">
                    <div class="kolom-tagihan">
                        <h3 class="subjudul-stok">HITUNG ESTIMASI TAGIHAN</h3>
                        <form action="pembayaran.php" method="get" class="form-pilih-seragam">
                            <select name="jenis">
                                <?php foreach ($daftar_seragam as $kode => $item) { ?>
                                    <option value="<?php echo $kode; ?>" <?php if ($kode == $jenis_pilih) { echo 'selected'; } ?>>
                                        <?php echo $item['nama']; ?> (Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>)
                                    </option>
                                <?php } ?>
                            </select>

                            <input type="number" name="jumlah" min="1" max="10" value="<?php echo $jumlah_beli; ?>">

                            <button type="submit" class="tombol-canva tombol-kecil">HITUNG</button>
                        </form>

                        <div class="kartu-total-bayar">
                            <p>Seragam: <strong><?php echo $seragam_pilih['nama']; ?></strong> (<?php echo $jumlah_beli; ?> buah)</p>
                            <p>Harga Satuan: Rp <?php echo number_format($seragam_pilih['harga'], 0, ',', '.'); ?></p>
                            <p>Keterangan: <?php echo $seragam_pilih['keterangan']; ?></p>
                            <div class="angka-total">
                                Total Bayar di KOPSIS: Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?>
                            </div>
                        </div>

                        <h3 class="subjudul-stok" style="margin-top: 24px;">DAFTAR HARGA SERAGAM</h3>
                        <div class="bungkus-tabel">
                            <table class="tabel-data-umum">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Seragam</th>
                                    <th>Harga</th>
                                    <th>Keterangan Pembayaran</th>
                                </tr>
                                <?php
                                $no = 1;
                                foreach ($daftar_seragam as $kode => $item) {
                                ?>
                                    <tr>
                                        <td><?php echo $no; ?>.</td>
                                        <td><strong><?php echo $item['nama']; ?></strong></td>
                                        <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                        <td>Bayar langsung di KOPSIS saat pengambilan</td>
                                    </tr>
                                <?php
                                    $no++;
                                }
                                ?>
                            </table>
                        </div>
                    </div>

                    <div class="kolom-qr">
                        <h3 class="subjudul-stok" style="font-size: 22px;">INFO QR / PEMBAYARAN</h3>
                        <img src="assets/images/qr-pembayaran.png" alt="Placeholder QR Pembayaran">
                        <p style="font-size: 14px; line-height: 1.4;">
                            <strong>Catatan:</strong> Gambar di atas hanya <em>placeholder</em> (bukan QR pembayaran resmi).
                            Pembayaran dilakukan langsung di kasir KOPSIS SMKN 11 Malang.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="navigasi-bawah">
            <a href="menu.php" class="tombol-canva tombol-kecil">MENU UTAMA</a>
            <div class="aksi-sekunder">
                <a href="seragam.php" class="tombol-canva tombol-kecil">CEK SERAGAM</a>
                <a href="jadwal.php" class="tombol-canva tombol-kecil">JADWAL PENGAMBILAN</a>
            </div>
        </div>
    </div>
</body>
</html>
