<?php
include 'koneksi.php';

$nis     = $_POST['nis'];
$nama    = $_POST['nama'];
$kelas   = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

$query = "INSERT INTO siswa VALUES ('$nis', '$nama', '$kelas', '$jurusan')";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    echo "Data siswa berhasil disimpan! <br>";
    echo "<a href='index.php'>Kembali</a>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>


