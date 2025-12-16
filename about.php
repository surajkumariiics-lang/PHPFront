<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <header class="flex justify-between items-center bg-cyan-500 xl:text-3xl text-xl">
        <div class="px-2 py-2 hover:text-white">Logo</div>
        <nav class="grid xl:grid-cols-4 md:grid-cols-2 grid-cols-1 px-2 py-2">
            <a href="index.php" target="_blank" class="hover:text-white">Home</a>
            <a href="about.php" target="_blank" class="hover:text-white">About</a>
            <a href="login.php" target="_blank" class="hover:text-white">Login</a>
            <a href="register.php" target="_blank" class="hover:text-white">Register</a>
        </nav>
    </header>

    <div class="w-[30%] text-3xl m-auto text-green-500">Welcome User</div>
</body>
</html>