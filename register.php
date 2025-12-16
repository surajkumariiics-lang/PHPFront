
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

    <form action="Auth.php" method="post" class="m-auto grid grid-cols-2 w-[40%] p-2 border-2">
        <label>Name</label>
            <input type="text" name="name" class="border-1 rounded-md">

        <label>Email</label>
            <input type="email" name="email" class="border-1 rounded-md">

        <label>Password</label>
            <input type="password" name="password" class="border-1 rounded-md">

        <input type="submit" value="Submit" name="register" class="border-1 rounded-md bg-green-300">
        <input type="reset" value="Reset"  class="border-1 rounded-md bg-red-300">
    </form>
</body>
</html>