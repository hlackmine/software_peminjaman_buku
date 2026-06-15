<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Menu</title>
    <link rel = "stylesheet" href="style.css">

</head>
<body>
    <h2>Login Perpustakaan Al - Muntaha</h2>

    <form action="auth/proses_login.php" method="POST">
<input type="text" name="username" placeholder="Masukan Username" required><br>
<input type="password" name="password" placeholder="Masukan Password"><br>
<button type="submit">Login</button>
    </form>

    <p>Belum punya akun?  <a href="daftar.php">Daftar</a></p>  
</body>
</html>