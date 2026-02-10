<?php

    session_start();
    $koneksi = mysqli_connect("localhost","root","","db_siswa");

    if(isset($_POST['upload'])){
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $jurusan = $_POST['jurusan'];
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $error = $_FILES['foto']['error'];

        $ekstensiFoto = explode('.', $foto);
        $ekstensiFoto = end($ekstensiFoto);

        $namaFoto = uniqid() . '.' . $ekstensiFoto;

        move_uploaded_file($tmp, 'siswa/' . $namaFoto);

        $query = mysqli_query($koneksi, "INSERT INTO tsiswa (nis, nama, foto, alamat,jurusan)
        VALUES ('$nis','$nama','$namaFoto','$alamat','$jurusan')");
        header("Location:admin.php");
         exit();
         
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <h1>Form Upload Data</h1>
        <label>NIS</label>
        <input type="number" name="nis" placeholder="nis" required>
        <label>Nama</label>
        <input type="text" name="nama" placeholder="nama" required>
        <label>Foto</label>
        <input type="file" name="foto" placeholder="foto" required>
        <label for="">Alamat</label>
        <input type="text" name="alamat">
        <label for="">jurusan</label>
        <input type="text" name="jurusan" required>
        <button type="submit" name="upload">Upload</button>
    </form>
</body>
</html> 