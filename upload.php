<?php 
session_start();
$koneksi= mysqli_connect("localhost","root","","zzaa","3307");
if(isset($_POST['upload'])){
    $nis = $_POST['nis'];
    $nama =$_POST['nama'];
    $kelas =$_POST['kelas'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $error =$_FILES['foto']['error'];

    $ekstensifoto = explode('.',$foto);
    $ekstensifoto = end ($ekstensifoto);
    $namafoto = uniqid().'.'.$ekstensifoto;
    move_uploaded_file($tmp,'siswa/'. $namafoto);
    $query = mysqli_query($koneksi,"INSERT INTO ajaa (nis, nama, foto, kelas)
     VALUES ('$nis', '$nama', '$namafoto', '$kelas')"
) or die(mysqli_error($koneksi));
    header("Location:admin.php");

    exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <form action="upload.php" method="post" enctype="multipart/form-data">
    <label for="">NIS</label>
    <input type="number" name="nis" placeholder="nis">
    <label> nama</label>
    <input type="text" name="nama" placeholder="nama">
    <label >foto</label>
    <input type="file" name="foto" placeholder="foto">
    <select name="kelas">
        <option selected disabled>Pilih kelas</option>
        <option value="X">X</option>
        <option value="IX">IX</option>
        <option value="XII">XII</option>
    </select>
    <button type="submit" name="upload">upload</button>
 </form>   
</body>
</html>