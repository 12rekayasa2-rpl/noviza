<?php

    $koneksi = mysqli_connect("localhost","root","","zzaa","3307");

    if(isset($_GET['id_siswa'])){
        $id = $_GET['id_siswa'];
        $query = mysqli_query($koneksi,"DELETE FROM `ajaa` WHERE id_siswa =$id");
        header("Location:admin.php");
    }
?>