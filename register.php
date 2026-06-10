<?php
include 'koneksi.php';
session_start();

if(isset($_POST['register'])){
    $name  = $_POST['username'];
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);
    $role  = $_POST['user_type'];

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        $error = "Email sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO user (username, email, password, user_type) VALUES ('$name','$email','$pass','$role')");
        header("location:index.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h2>Daftar Akun</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="user_type">
                <option value="user">Daftar sebagai User</option>
                <option value="admin">Daftar sebagai Admin</option>
            </select>
            <button type="submit" name="register" class="btn">Daftar</button>
            <p>Sudah punya akun? <a href="index.php">Login</a></p>
        </form>
    </div>
</body>
</html>