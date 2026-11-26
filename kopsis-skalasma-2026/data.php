<?php
// Data seragam KOPSIS SKALASMA 2026
// Ubah angka stok, harga, atau nama file gambar di bawah ini sesuai kebutuhan.

$daftar_seragam = [
    'putih-abu' => [
        'nama' => 'Seragam Putih Abu-Abu',
        'gambar' => 'assets/images/seragam-putih-abu.jpg',
        'harga' => 165000,
        'keterangan' => '1 stel (kemeja putih + celana/rok abu-abu + dasi sekolah)',
        'stok' => [
            'S' => 50,
            'M' => 20,
            'L' => 100,
            'XL' => 33,
            'XXL' => 35,
        ],
    ],
    'pramuka' => [
        'nama' => 'Seragam Pramuka',
        'gambar' => 'assets/images/seragam-pramuka.jpg',
        'harga' => 170000,
        'keterangan' => '1 stel seragam pramuka lengkap dengan hasduk',
        'stok' => [
            'S' => 42,
            'M' => 30,
            'L' => 85,
            'XL' => 28,
            'XXL' => 22,
        ],
    ],
    'olahraga' => [
        'nama' => 'Seragam Olahraga',
        'gambar' => 'assets/images/seragam-olahraga.jpg',
        'harga' => 145000,
        'keterangan' => 'Kaos olahraga + celana training SMKN 11 Malang',
        'stok' => [
            'S' => 38,
            'M' => 45,
            'L' => 90,
            'XL' => 40,
            'XXL' => 25,
        ],
    ],
    'batik' => [
        'nama' => 'Seragam Batik',
        'gambar' => 'assets/images/seragam-batik.jpg',
        'harga' => 120000,
        'keterangan' => 'Atasan batik khas SMKN 11 Malang',
        'stok' => [
            'S' => 35,
            'M' => 25,
            'L' => 70,
            'XL' => 30,
            'XXL' => 18,
        ],
    ],
    'identitas' => [
        'nama' => 'Seragam Identitas Sekolah',
        'gambar' => 'assets/images/seragam-identitas.jpg',
        'harga' => 155000,
        'keterangan' => 'Seragam khusus identitas siswa SMKN 11 Malang',
        'stok' => [
            'S' => 40,
            'M' => 28,
            'L' => 75,
            'XL' => 32,
            'XXL' => 20,
        ],
    ],
    'almamater' => [
        'nama' => 'Jas Almamater',
        'gambar' => 'assets/images/seragam-almamater.jpg',
        'harga' => 195000,
        'keterangan' => 'Jas almamater resmi SMKN 11 Malang',
        'stok' => [
            'S' => 25,
            'M' => 34,
            'L' => 60,
            'XL' => 27,
            'XXL' => 15,
        ],
    ],
    'praktik' => [
        'nama' => 'Baju Praktik / Lab',
        'gambar' => 'assets/images/seragam-praktik.jpg',
        'harga' => 150000,
        'keterangan' => 'Baju praktik bengkel / laboratorium jurusan',
        'stok' => [
            'S' => 50,
            'M' => 20,
            'L' => 100,
            'XL' => 33,
            'XXL' => 35,
        ],
    ],
];

// Data jadwal pengambilan seragam (data sementara, mudah diubah)
$jadwal_pengambilan = [
    [
        'id' => 'putih-abu',
        'nama_seragam' => 'Seragam Putih Abu-Abu',
        'tanggal' => 'Senin, 13 Juli 2026',
        'jam' => '08.00 - 14.00 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Khusus kelas X (membawa kartu pelajar / bukti daftar)',
    ],
    [
        'id' => 'pramuka',
        'nama_seragam' => 'Seragam Pramuka',
        'tanggal' => 'Selasa, 14 Juli 2026',
        'jam' => '08.00 - 14.00 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Pengambilan beserta atribut pramuka',
    ],
    [
        'id' => 'olahraga',
        'nama_seragam' => 'Seragam Olahraga',
        'tanggal' => 'Rabu, 15 Juli 2026',
        'jam' => '08.00 - 14.00 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Cek ukuran langsung sebelum dibawa pulang',
    ],
    [
        'id' => 'batik',
        'nama_seragam' => 'Seragam Batik',
        'tanggal' => 'Kamis, 16 Juli 2026',
        'jam' => '08.00 - 14.00 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Dilayani sesuai urutan kedatangan',
    ],
    [
        'id' => 'identitas',
        'nama_seragam' => 'Seragam Identitas Sekolah',
        'tanggal' => 'Jumat, 17 Juli 2026',
        'jam' => '08.00 - 11.30 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Harap datang sebelum jam istirahat Jumat',
    ],
    [
        'id' => 'almamater',
        'nama_seragam' => 'Jas Almamater',
        'tanggal' => 'Senin, 20 Juli 2026',
        'jam' => '08.00 - 14.00 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Pengambilan jas almamater & kelengkapannya',
    ],
    [
        'id' => 'praktik',
        'nama_seragam' => 'Baju Praktik / Lab',
        'tanggal' => 'Selasa, 21 Juli 2026',
        'jam' => '08.00 - 14.00 WIB',
        'lokasi' => 'KOPSIS SMKN 11 Malang',
        'keterangan' => 'Sesuai jurusan masing-masing',
    ],
];
?>
