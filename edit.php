<?php
include "koneksi.php";

$nis = $_GET['nis'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
$row  = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nama    = $_POST['nama'];
    $kelas   = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "UPDATE siswa 
        SET nama='$nama', kelas='$kelas', jurusan='$jurusan' 
        WHERE nis='$nis'");

    header("Location: index.php");
}
?>

<h2>Edit Data Siswa</h2>
<form method="POST">
    Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>
    Kelas: <input type="text" name="kelas" value="<?php echo $row['kelas']; ?>"><br><br>
    Jurusan: <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>"><br><br>

    <button type="submit" name="submit">Update</button>
</form>
