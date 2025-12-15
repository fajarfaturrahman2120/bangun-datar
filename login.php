<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<style>
    /* css form */
    form {
    width: 320px;
    margin: 100px auto;      /* posisi tengah */
    padding: 20px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    /* css label */
    label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
    }
    /* css input login*/
    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }
    /* css header login*/
    h1{
        text-align: center;
    }
    /* css button submit*/
    button {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    }
    /* css tag a*/
    a{
        text-align: center;
        
    }


</style>
<body>
    <form action="proses_login.php" method="POST">
        <!-- label dan input -->
         <h1>LOGIN</h1>
        <label for="">Username</label>
        <input type="text" name="username" required>
        <label for=""> Password</label>
        <input type="text" name="password">
        <!-- button -->
         <button type="submit">LOGIN</button>
         <a href="register.php"> REGISTER DULU JIKA BELUM ADA AKUN</a>
    </form>

</body>
</html>