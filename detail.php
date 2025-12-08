<?php
include 'koneksi.php';

// Validasi: Cek apakah ada ID di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil data absensi berdasarkan ID (Prepared Statement)
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);// "i" artinya integer
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    // Jika ID diketik ngawur di URL dan data tidak ditemukan
    if (!$data) {
        echo "<script>alert('Data absensi tidak ditemukan!');window.location='index.php';</script>";
        exit();
    }
} else {
    // Jika user membuka detail.php tanpa membawa ID
    echo "<script>alert('Silakan pilih data absensi terlebih dahulu.');window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Absensi - <?= htmlspecialchars($data['nama_mahasiswa']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: white;
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .judul {
            font-size: 26px;
            font-weight: bold;
            text-align: center;
            color: #800000; /* maroon UKRI */
            margin-bottom: 20px;
        }

        .foto {
            text-align: center;
            margin-bottom: 20px;
        }

        .foto img {
            width: auto;
            max-width: 200px;
            height: auto;
            border-radius: 8px;
            display: inline-block;
        }

        .info {
            text-align: left;
            font-size: 16px;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
            color: #0f3d2e; /* hijau tua */
        }

        .tombol-kembali {
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            background-color: #0f3d2e; /* hijau tua */
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            box-sizing: border-box;
        }

        .tombol-kembali:hover {
            background-color: #145c42;
        }

        @media(max-width: 640px) {
            .container {
                padding: 20px;
            }
            .judul {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="judul">Detail Absensi</div>

    <div class="foto">
        <?php if(!empty($data['bukti_foto']) && file_exists("gambar/".$data['bukti_foto'])): ?>
            <img src="gambar/<?= $data['bukti_foto']; ?>" alt="<?= htmlspecialchars($data['nama_mahasiswa']); ?>">
        <?php else: ?>
            <p><i>Tidak ada foto</i></p>
        <?php endif; ?>
    </div>

    <div class="info">
        <p><span class="label">Nama Mahasiswa:</span> <?= htmlspecialchars($data['nama_mahasiswa']); ?></p>
        <p><span class="label">NPM:</span> <?= htmlspecialchars($data['npm']); ?></p>
        <p><span class="label">Kelas:</span> <?= htmlspecialchars($data['kelas']); ?></p>
        <p><span class="label">Status Kehadiran:</span> <?= htmlspecialchars($data['status_kehadiran']); ?></p>

        <a href="index.php" class="tombol-kembali">&laquo; Kembali ke Daftar Absensi</a>
    </div>
</div>

</body>
</html>