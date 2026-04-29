<?php
$conn = mysqli_connect("localhost", "root", "", "db_tokoikan_raynar");

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {
        echo "Password tidak sama!";
    } else {
        // hashing password
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (nama_lengkap, email, password)
VALUES ('$nama', '$email', '$hash')";

        if (mysqli_query($conn, $query)) {
            echo "Pendaftaran Berhasil, Silakan Login";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<h2>Register</h2>
<form method="POST">
    Nama:<br>
    <input type="text" name="nama" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    Konfirmasi Password:<br>
    <input type="password" name="konfirmasi" required><br><br>

    <button type="submit" name="register">Daftar</button>
</form>