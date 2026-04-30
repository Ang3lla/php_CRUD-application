<?php
error_reporting(0);

session_start();
include 'connection.php';

if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit();
}

$username = $_SESSION['role'];

// UPDATE PASSWORD
if (isset($_POST['update'])) {
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET Password='$newPassword' WHERE Username='$username'");
    $msg = "Password updated!";
}

// FETCH USER
$result = mysqli_query($conn, "SELECT * FROM users WHERE Username='$username'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Page</title>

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
    width: 300px;
}

h2 {
    text-align: center;
}

p {
    text-align: center;
    color: gray;
}

/* INPUTS */
input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: none;
    background: #ddd;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 20px;
    background: linear-gradient(90deg, #c98c00, #f5a623);
    color: white;
    cursor: pointer;
}

/* MESSAGE */
.msg {
    color: green;
    text-align: center;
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

.logout {
    display: block;
    text-align: center;
    margin-top: 10px;
}
</style>

</head>

<body>

<div class="left">
    <div class="container">

        <h2>WELCOME</h2>
        <p>Hello <?php echo $user['Username']; ?></p>

        <input type="text" value="Role: <?php echo $user['role']; ?>" disabled>

        <h3 style="margin-top:20px;">Update Password</h3>

        <?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

        <form method="post">
            <input type="password" name="password" placeholder="New Password" required>
            <button name="update">Update</button>
        </form>

        <a href="logout.php" class="logout">Logout</a>

    </div>
</div>

<div class="right">
    <div class="right-box">
        <h1>Very good works are waiting for you</h1>
        <p>Stay productive 🚀</p>
    </div>
</div>

</body>
</html>