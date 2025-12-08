<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // --- MENGAMBIL DATA DENGAN AMAN ---
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id); // "i" karena ID adalah Integer
    $stmt->execute();
    
    // Mengambil hasil query
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head> 
    <title>Edit Absensi Mahasiswa</title>
    <style>
        body {
             font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #800000; /* maroon */
            margin-top: 30px;
        }

        form {
            width: 500px;
            margin: 30px auto;
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #333;
        }

        input, select, input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #bbb;
            font-size: 15px;
            box-sizing: border-box;
        }

        input:focus, select:focus {
            border-color: #0f3d2e; /* hijau tua */
            outline: none;
        }

        button {
            width: 100%;
            background-color: #0f3d2e; /* hijau tua */
            color: white;
            padding: 12px;
            border: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #145c42;
        }

        img {
            display: block;
            margin-bottom: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <h1>Edit Absensi Mahasiswa</h1>
    <form method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama_mahasiswa" value="<?php echo $data['nama_mahasiswa']; ?>" required>
        </div>
        <div class="form-group">
            <label>NPM</label>
            <input type="text" name="npm" value="<?php echo $data['npm']; ?>" required>
        </div>
        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required>
        </div>
        <div class="form-group">
            <label>Status Kehadiran</label>
            <select name="status_kehadiran" required>
                <option value="Hadir" <?= $data['status_kehadiran']=='Hadir'?'selected':''; ?>>Hadir</option>
                <option value="Sakit" <?= $data['status_kehadiran']=='Sakit'?'selected':''; ?>>Sakit</option>
                <option value="Izin"  <?= $data['status_kehadiran']=='Izin'?'selected':''; ?>>Izin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Bukti Kehadiran</label>
            <img src="gambar/<?php echo $data['bukti_foto']; ?>" style="width: 120px;">
        </div>
        <div class="form-group">
            <label>Ganti Bukti Kehadiran</label>
            <input type="file" name="bukti_foto">
        </div>
        <button type="submit">Update Kehadiran</button>
    </form>
</body>
</html>