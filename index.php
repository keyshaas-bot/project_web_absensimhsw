<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Absensi Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #800000; /* Maroon */
            margin-bottom: 20px;
        }

        a.tambah-btn {
            display: inline-block;
            background-color: #0f3d2e; /* Hijau tua */
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        a.tambah-btn:hover {
            background-color: #145c42;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th {
            background-color: #800000; /* Maroon */
            color: white;
            padding: 10px;
            text-align: center;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        /* BUTTON STYLE */
        .btn-detail {
            background: #1c7c2f; /* hijau */
            padding: 6px 10px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-edit {
            background: #d4a017; /* kuning */
            padding: 6px 10px;
            color: black;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-hapus {
            background: #c0392b; /* merah */
            padding: 6px 10px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-hapus:hover {
            background: #e74c3c;
        }
    </style>
</head>
<body>
    <h1>Absensi Mahasiswa UNIVERSITAS KEBANGSAAN RI</h1>
    <a href="tambah.php">Isi Kehadiran</a>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>NPM</th>
                <th>Kelas</th>
                <th>Status Kehadiran</th>
                <th>Bukti Kehadiran</th>
                <th>Menu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM absensi_ukri ORDER BY id ASC";
            $result = mysqli_query($koneksi, $query);
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                <td><?php echo htmlspecialchars($row['npm']); ?></td>
                <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                <td><?php echo htmlspecialchars($row['status_kehadiran']); ?></td>
                <td style="text-align: center;">
                    <img src="gambar/<?php echo $row['bukti_foto']; ?>" style="width: 80px;">
                </td>
                <td style="text-align:center;">
                    <a class="btn-detail" href="detail.php?id=<?php echo $row['id']; ?>">Detail</a>
                    <a class="btn-edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a class="btn-hapus" href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                </td>
            </tr>
            <?php
                $no++;
            }
            ?>
        </tbody>
    </table>
</body>
</html>