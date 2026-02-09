<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 text-slate-700">

<header class="bg-blue-200 shadow-sm">
    <nav class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">

        <div class="text-blue-900 text-xl font-bold">
            SISWA<span class="text-blue-500">KU</span>
        </div>

        <ul class="hidden md:flex gap-6 text-blue-800 font-medium">
            <li><a href="#" class="hover:text-blue-500 transition">Home</a></li>
            <li><a href="#" class="hover:text-blue-500 transition">About</a></li>
            <li><a href="#" class="hover:text-blue-500 transition">FAQ</a></li>
        </ul>

        <ul class="flex gap-4 items-center">
            <li>
                <a href="login.php" class="text-blue-800 hover:text-blue-500 transition">
                    Login
                </a>
            </li>
            <li>
                <a href="register.php" class="bg-blue-400 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-300 transition">
                    Register
                </a>
            </li>
        </ul>

    </nav>
</header>

<main>
    <section class="min-h-[70vh] flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-300">
        <div class="text-center text-blue-900 px-6">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Sistem Informasi Siswa
            </h1>
            <p class="text-lg md:text-xl mb-6 text-blue-700">
                Kelola data siswa dengan mudah, cepat, dan aman
            </p>

            <div class="flex justify-center gap-4">
                <a href="login.php" class="bg-blue-400 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-300 transition">
                    login
                </a>
                </a>
            </div>
        </div>
    </section>
</main>

</body>
</html>
