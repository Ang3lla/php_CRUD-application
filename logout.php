<?php
error_reporting(0);

session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Goodbye</title>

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

.container {
    text-align: center;
}

h1 {
    font-size: 40px;
}

p {
    color: gray;
}

/* BUTTON */
a {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 25px;
    border-radius: 25px;
    background: linear-gradient(90deg, #c98c00, #f5a623);
    color: white;
    text-decoration: none;
}

/* RIGHT SIDE */
.right {
    width: 50%;
    background: linear-gradient(135deg, #c98c00, #f5a623);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.right-box {
    width: 300px;
}
</style>

</head>

<body>

<div class="left">
    <div class="container">
        <h1>Goodbye!</h1>
        <p>You have been logged out successfully</p>

        <a href="login.php">Login Again</a>
    </div>
</div>

<div class="right">
    <div class="right-box">
        <h1>See you soon</h1>
        <p>Come back and keep building !</p>
    </div>
</div>

</body>
</html>