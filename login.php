<?php
$koneksi = mysqli_connect("localhost","root","","zzaa","3307");

if(!$koneksi){
    die("koneksi gagal");
}
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,"SELECT * FROM sistem WHERE email = '$email' AND password = '$password' ");
    $validasi = mysqli_num_rows($query);
    if($validasi >0){
        $data = mysqli_fetch_assoc($query);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        
        echo '<script>
        alert("Anda berhasil login")
        window.location.href="admin.php"
        </script>';
    }else{
        echo '<script>
        alert("gagal login periksa email dan password anda")
        window.location.href="login.php"
        </script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600"></body>
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8">
        <h2 class="text-2xl font-bold text-center text-gray-700 mb-6">
            Form login
        </h2>
        
        <form action="login.php" method="post" class=" space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    <input
                    type="text"
                    name="email"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:outline focus-ring-2 focus-ring-blue-500"
                    placeholder="masukan email">
                </label>
            </div>
            <br>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    <input
                    type="text"
                    name="password"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:outline focus-ring-2 focus-ring-blue-500"
                    placeholder="masukan password">
                </label>
            </div>
            <br>

            <button 
                type="submit" 
                name="login"
                class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                login
            </button>

        </form>
            </div>
        </form>
    </main>
</body>
</html>