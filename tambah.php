<!DOCTYPE html>
<html>
<head>
    <title>Form Kehadiran</title>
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

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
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
    </style>
</head>
<body>
    <h1>Form Kehadiran</h1>
    <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
        <label>Nama Mahasiswa</label>
        <input type="text" name="nama_mahasiswa" required>
        
        <label>NPM</label>
        <input type="text" name="npm" required>
        
        <label>Kelas</label>
        <input type="text" name="kelas" required>

        <label>Status Kehadiran</label>
        <select name="status_kehadiran" required>
            <option value="">-- Pilih --</option>
            <option value="Hadir">Hadir</option>
            <option value="Sakit">Sakit</option>
            <option value="Izin">Izin</option>
        </select>

        <label>Bukti Kehadiran</label>
        <input type="file" name="bukti_foto" required>

        <button type="submit">submit</button>
    </form>
</body>
</html>