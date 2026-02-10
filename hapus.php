<?php

    $koneksi = mysqli_connect("localhost","root","","db_siswa");

    if(isset($_GET['id_siswa'])){
        $id = $_GET['id_siswa'];
        $query = mysqli_query($koneksi, "DELETE FROM `tsiswa` WHERE id_siswa = $id");
        header("Location:admin.php");
    }

?>