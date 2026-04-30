<?php
error_reporting(0);

session_start();
if(isset($_POST['submit'])){
    $role = $_POST['role'];
    $password = $_POST['password'];

    if($role == 'Admin' && $password == '789'){
        $_SESSION['role'] = $role;
        $_SESSION['password'] = $password;
        header("location: ./homepage.php");
        exit();
    } else {
        $_SESSION['role'] = $role;
        $_SESSION['password'] = $password;
        header("location: ./userpage.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
    height: 100vh;
}

/* LEFT SIDE */
.left {
    width: 50%;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
}

.form-box {
    width: 300px;
}

.form-box h2 {
    text-align: center;
}

.form-box p {
    text-align: center;
    color: gray;
}

input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    background: #ddd;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 20px;
    background: linear-gradient(135deg, #B8860B 0%, #f8a91b 100%);
;
    color: white;
    cursor: pointer;
}

/* RIGHT SIDE */
.right {
    width: 50%;
  background: linear-gradient(135deg, #B8860B 0%, #f8a91b 100%);

    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.right-box {
    max-width: 300px;
}

a {
    display: block;
    margin-top: 10px;
    text-align: center;
}
</style>

</head>

<body>

<div class="left">
    <div class="form-box">
        <h2>LOGIN</h2>
        <p>Welcome back, please login</p>

        <form method="post">
            <input type="text" name="role" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="submit">Login Now</button>
        </form>

        <a href="./create.php">Don't have an account? Sign up</a>
    </div>
</div>

<div class="right">
    <div class="right-box">
        <h1>Very good works are waiting for you</h1>
        <p>Login Now!!!</p>
    </div>
</div>

</body>
</html>