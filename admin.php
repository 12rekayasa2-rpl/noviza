<?php

    session_start();
    $koneksi = mysqli_connect("localhost","root","","zzaa","3307");
    $query = mysqli_query($koneksi, "SELECT * FROM  ajaa");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
</head>
<body>
    <header class="p-5 shadow-md flex items-center">
        <nav class="flex justify-between p-5 w-full">
            <div class="logo">
                <h1>Logo</h1>
            </div>
            <ul class="flex gap-5">
                <li><a href="">HOME</a></li>
                <li><a href="">ABOUT</a></li>
                <li><a href="">FAQ</a></li>
            </ul>
            <ul class="flex gap-5">
                <li><a href="upload.php">UPLOAD</a></li>
                <li><a href="register.php">BROWSER</a></li>
            </ul>
        </nav>
    </header>
        <main class="flex justify-center text-center mt-20 flex-col p-10">
            <h1 class="text-3x1 font-extrabold">HALAMAN ADMIN</h1>
            <br>
            <hr class="h-px border">
            <br>
            <form method="get" class="p-5">
               <input type="text" name="search" class="border px-3 py-2 rounded-lg " placeholder="cari data">
            <button type="submit" name="cari" class="cursor-pointer border rounded-lg px-3 py-2">cari</button>
            </form>        
            <table>
                <thead>
                    <tr>
                        <th class="border">NO</th>
                        <th class="border">NIS</th>
                        <th class="border">NAMA</th>
                        <th class="border">KELAS</th>
                        <th class="border">FOTO</th>
                        <th class="border">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no= 1; while($data = mysqli_fetch_assoc($query)):?>
                    <tr>
                        <td class="border"><?= $no ?></td>
                        <td class="border"><?= $data ['nis'] ?></td>
                        <td class="border"><?= $data ['nama'] ?></td>
                        <td class="border"><?= $data ['kelas'] ?></td>
                        <td class="border w-50"><img src="siswa/<?= $data['foto']?>" alt="foto siswa" class="w-50"></td>
                        <td class="border gap-2 justify-center mt-20 w-60">

                            <a href="delete.php?id_siswa=<?= $data['id_siswa']?>"
                            class="px-3 py-2 border hover:bg-green-600
                            rounded-xl hover:text-white" onclick="return confirm('yakin ingin menghapus data!')">
                            Delete</a>

                            <a href="update.php?id_siswa=<?= $data['id_siswa']?>"
                            class="px-3 py-2 border hover:bg-blue-600
                            rounded-xl hover:text-white">
                            update</a>
                        </td>
                    </tr>
                    <?php $no +=1; endwhile; ?>
                </tbody>
            </table> 
        </main>
</body>
</html>