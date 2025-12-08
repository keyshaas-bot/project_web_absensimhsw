<?php
include 'koneksi.php';

$id               = $_POST['id'];
$nama_mahasiswa   = $_POST['nama_mahasiswa'];
$npm              = $_POST['npm'];
$kelas            = $_POST['kelas'];
$status_kehadiran = $_POST['status_kehadiran'];
$bukti_foto       = $_FILES['bukti_foto']['name'];

// KONDISI 1: Jika user mengupload foto baru
if($bukti_foto != "") {

    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $bukti_foto);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_file_baru = $angka_acak.'-'.$bukti_foto;

    if(in_array($ekstensi, $ekstensi_diperbolehkan)){

        move_uploaded_file($file_tmp, 'gambar/'.$nama_file_baru);

        // Query update dengan foto
        $query = "UPDATE absensi_ukri 
                  SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?, bukti_foto = ? 
                  WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssssi", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $nama_file_baru, $id);

    } else {
        echo "<script>alert('Ekstensi foto tidak diperbolehkan!');window.location='index.php';</script>";
        exit;
    }

} 
// KONDISI 2: Jika user tidak mengganti foto
else {

    $query = "UPDATE absensi_ukri 
              SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?
              WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssssi", $nama_mahasiswa, $npm, $kelas, $bukti_foto, $id);

}

// Eksekusi query
if($stmt->execute()){
    echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
} else {
    die("Gagal update: " . $stmt->error);
}

$stmt->close();
?>