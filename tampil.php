<?php
include 'koneksi.php';

$query  = "SELECT * FROM siswa";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<center>
    <h2>Data Siswa</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['nis']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['kelas']; ?></td>
            <td><?php echo $row['jurusan']; ?></td>
              <td>

            <a href="edit.php?nis=<?php echo $row['nis']; ?>">Edit</a> |
            <a href="delete.php?nis=<?php echo $row['nis']; ?>" 
               onclick="return confirm('Yakin ingin menghapus data ini?')">
               Delete
               
            </a>
        </td>
        </tr>
        <?php } ?>
    </table>
</center>

</body>
</html>
