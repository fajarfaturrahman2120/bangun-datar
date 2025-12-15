<?php
if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == 'admin' && $password == '12345') {
        header("Location: home.php");
        exit;
    } else {
        echo "Username atau password salah";
    }

} else {
    echo "Form belum dikirim";
}
?>
