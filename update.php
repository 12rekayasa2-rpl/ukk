<?php

    $koneksi = mysqli_connect("localhost","root","","db_siswa");

    if(isset($_GET['id_siswa'])){
        $id = $_GET['id_siswa'];
        $query = mysqli_query($koneksi, "SELECT * FROM tsiswa WHERE id_siswa = $id");
        $data = mysqli_fetch_assoc($query);
    }

    if(isset($_POST['update'])){
        $id = (int) $_POST['id'];
        $foto_lama = $_POST['foto_lama'];
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $jurusan = $_POST['jurusan'];

    if($_FILES['foto']['error'] == 0){
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $error = $_FILES['foto']['error'];

        $ekstensiFoto = explode('.', $foto);
        $ekstensiFoto = end($ekstensiFoto);

        $namaFoto = uniqid() . '.' . $ekstensiFoto;

        move_uploaded_file($tmp, 'siswa/' . $namaFoto);

        $update = mysqli_query($koneksi, "UPDATE `tsiswa` SET `nis`='$nis',
        `nama`='$nama',`foto`='$namaFoto',`alamat`='$alamat', `jurusan` = '$jurusan' WHERE id_siswa = $id");
        }
        else{
            $update = mysqli_query($koneksi, "UPDATE `tsiswa` SET `nis`='$nis',
            `nama`='$nama',`foto`='$foto_lama', `alamat` = '$alamat', `jurusan` ='$jurusan' WHERE id_siswa = $id");
        }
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
  <form action="update.php?id_siswa=<?= $data['id_siswa'] ?>" method="post" enctype="multipart/form-data">
        <h1>Form Udate Data</h1>
        <label>NIS</label>
        <input type="number" name="nis" placeholder="nis" value="<?= $data['nis'] ?>">
        <label>Nama</label>
        <input type="text" name="nama" placeholder="nama" value="<?= $data['nama'] ?>">
        <label for="">Alamat</label>
        <input type="text" name="alamat" placeholder="alamat" value="<?= $data['alamat'] ?>">
        <label for="">Jurusan</label>
        <input type="text" name="jurusan" placeholder="jurusan" value="<?= $data['jurusan'] ?>">
        <label>Foto</label>
        <img src="siswa/<?= $data['foto'] ?>" alt="" width="50px">
        <input type="file" name="foto" placeholder="foto" value="<?= $data['foto'] ?>">
        <input type="hidden" name="id" placeholder="foto" value="<?= $data['id_siswa'] ?>">
        <input type="hidden" name="foto_lama" placeholder="foto" value="<?= $data['foto'] ?>">
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>