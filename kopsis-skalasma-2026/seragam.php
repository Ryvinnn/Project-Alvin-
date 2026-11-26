<?php
include 'data.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Seragam - KOPSIS SKALASMA 2026</title>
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
            <a href="menu.php" class="tombol-canva tombol-kecil">MENU UTAMA</a>
        </div>

        <div>
            <h1 class="judul-atas-pita">CEK SERAGAM</h1>

            <div class="pita-gelap">
                <div class="daftar-seragam carousel-seragam" id="carousel-seragam" aria-label="Pilihan seragam">
                    <?php foreach ($daftar_seragam as $kode => $item) { ?>
                        <div class="kartu-seragam" data-seragam="<?php echo $kode; ?>">
                            <img src="<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama']; ?>" class="foto-seragam-daun">
                            <div class="nama-seragam-kartu"><?php echo $item['nama']; ?></div>
                            <a href="stok.php?jenis=<?php echo $kode; ?>" class="tombol-canva tombol-seragam">LIHAT STOK</a>
                        </div>
                    <?php } ?>
                </div>
                <div class="kontrol-carousel" aria-label="Navigasi pilihan seragam">
                    <button type="button" class="tombol-carousel" id="seragam-sebelumnya" aria-label="Seragam sebelumnya">&#8249;</button>
                    <div class="titik-carousel" id="titik-seragam" aria-label="Posisi seragam">
                        <?php $index = 0; foreach ($daftar_seragam as $kode => $item) { ?>
                            <button type="button" class="titik-seragam<?php echo $index === 0 ? ' aktif' : ''; ?>" data-index="<?php echo $index; ?>" aria-label="Lihat <?php echo htmlspecialchars($item['nama']); ?>"></button>
                        <?php $index++; } ?>
                    </div>
                    <button type="button" class="tombol-carousel" id="seragam-selanjutnya" aria-label="Seragam berikutnya">&#8250;</button>
                </div>
            </div>
        </div>

        <div class="navigasi-bawah">
            <a href="jadwal.php" class="tombol-canva tombol-kecil">JADWAL PENGAMBILAN</a>
            <a href="pembayaran.php" class="tombol-canva tombol-kecil">PEMBAYARAN / TAGIHAN</a>
        </div>
    </div>

    <script>
        const carousel = document.getElementById('carousel-seragam');
        const kartuSeragam = Array.from(carousel.querySelectorAll('.kartu-seragam'));
        const tombolKiri = document.getElementById('seragam-sebelumnya');
        const tombolKanan = document.getElementById('seragam-selanjutnya');
        const titikSeragam = Array.from(document.querySelectorAll('.titik-seragam'));
        let indeksAktif = 0;

        function pindahSeragam(index) {
            indeksAktif = Math.max(0, Math.min(kartuSeragam.length - 1, index));
            kartuSeragam[indeksAktif].scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'start'
            });
            titikSeragam.forEach((titik, indexTitik) => {
                titik.classList.toggle('aktif', indexTitik === indeksAktif);
                titik.setAttribute('aria-current', indexTitik === indeksAktif ? 'true' : 'false');
            });
        }

        tombolKiri.addEventListener('click', () => pindahSeragam(indeksAktif - 1));
        tombolKanan.addEventListener('click', () => pindahSeragam(indeksAktif + 1));
        titikSeragam.forEach((titik, index) => {
            titik.addEventListener('click', () => pindahSeragam(index));
        });

        let sedangGeser = false;
        let posisiMulai = 0;
        let scrollMulai = 0;
        carousel.addEventListener('pointerdown', event => {
            sedangGeser = true;
            posisiMulai = event.clientX;
            scrollMulai = carousel.scrollLeft;
            carousel.setPointerCapture(event.pointerId);
        });
        carousel.addEventListener('pointermove', event => {
            if (!sedangGeser || event.pointerType === 'touch') return;
            event.preventDefault();
            carousel.scrollLeft = scrollMulai - (event.clientX - posisiMulai);
        });
        carousel.addEventListener('pointerup', event => {
            if (!sedangGeser) return;
            sedangGeser = false;
            const tengahViewport = carousel.getBoundingClientRect().left + (carousel.clientWidth / 2);
            let indeksTerdekat = 0;
            let jarakTerdekat = Infinity;
            kartuSeragam.forEach((kartu, index) => {
                const tengahKartu = kartu.getBoundingClientRect().left + (kartu.offsetWidth / 2);
                const jarak = Math.abs(tengahKartu - tengahViewport);
                if (jarak < jarakTerdekat) {
                    jarakTerdekat = jarak;
                    indeksTerdekat = index;
                }
            });
            pindahSeragam(indeksTerdekat);
        });

        carousel.addEventListener('scroll', () => {
            const kiriCarousel = carousel.getBoundingClientRect().left;
            let indeksTerdekat = 0;
            let jarakTerdekat = Infinity;
            kartuSeragam.forEach((kartu, index) => {
                const jarak = Math.abs(kartu.getBoundingClientRect().left - kiriCarousel);
                if (jarak < jarakTerdekat) {
                    jarakTerdekat = jarak;
                    indeksTerdekat = index;
                }
            });
            if (indeksAktif !== indeksTerdekat) {
                indeksAktif = indeksTerdekat;
                titikSeragam.forEach((titik, index) => {
                    titik.classList.toggle('aktif', index === indeksAktif);
                    titik.setAttribute('aria-current', index === indeksAktif ? 'true' : 'false');
                });
            }
        });
    </script>
</body>
</html>
