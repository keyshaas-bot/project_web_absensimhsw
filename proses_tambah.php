<?php
include 'koneksi.php';

$nama_mahasiswa   = $_POST['nama_mahasiswa'];
$npm              = $_POST['npm'];
$kelas            = $_POST['kelas'];
$status_kehadiran = $_POST['status_kehadiran'];
$bukti_foto       = $_FILES['bukti_foto']['name'];

if($bukti_foto != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $bukti_foto);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_file_baru = $angka_acak . '-' . $bukti_foto;

    if(in_array($ekstensi, $ekstensi_diperbolehkan)) {
        move_uploaded_file($file_tmp, 'gambar/' . $nama_file_baru);

        // --- BAGIAN SECURE CODING (BIND PARAM) ---
        // 1. Siapkan query dengan tanda tanya (?)
        $query = "INSERT INTO absensi_ukri 
                  (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto) 
                  VALUES (?, ?, ?, ?, ?)";
        // 2. Prepare statement
        $stmt = $koneksi->prepare($query);

        // 3. Binding parameter: s = string
        $stmt->bind_param("sssss", 
            $nama_mahasiswa, 
            $npm, 
            $kelas, 
            $status_kehadiran, 
            $nama_file_baru
        );

        // 4. Eksekusi
        if($stmt->execute()){
            echo "<script>alert('Data berhasil ditambahkan!');window.location='index.php';</script>";
        } else {
            die("Query gagal dijalankan: " . $stmt->error);
        }

        // 5. Tutup statement
        $stmt->close();

    } else {
        echo "<script>alert('Foto Wajib Upload!');window.location='tambah.php';</script>";
    }
}
?>