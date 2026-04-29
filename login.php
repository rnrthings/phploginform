<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "db_tokoikan_raynar");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama_lengkap'];

        header("Location: katalog_ikan.php");
    } else {
        echo "Email atau Password salah!";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    Email:<br>
    <input type="email" name="email" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>