<?php
error_reporting(0);

session_start();
include 'connection.php'; 

if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($conn, "INSERT INTO users (Username, Password, role) VALUES ('$username','$password','$role')");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        :root {
            --gold-primary: #f8a91b;
            --gold-gradient: linear-gradient(135deg, #B8860B 0%, #f8a91b 100%);
            --bg-light: #f9f9f9;
            --text-dark: #2d3436;
            --input-bg: #e0e0e0; /* Matches the grey in your login image */
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            height: 100vh;
            background: white;
            overflow: hidden;
        }

        /* LEFT SIDE - The Form */
        .left {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .form-box {
            width: 350px;
            padding: 20px;
        }

        .form-box h2 {
            text-align: center;
            font-weight: 800;
            color: #000;
            margin-bottom: 5px;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        .form-box p {
            text-align: center;
            color: #888;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }

        /* INPUTS - Styled like your login image */
        input {
            width: calc(100% - 24px);
            padding: 14px 12px;
            margin: 8px 0;
            border-radius: 8px; /* Slightly squarer like the image */
            border: none;
            background: var(--input-bg);
            font-size: 0.9rem;
            outline: none;
            color: #333;
        }

        input::placeholder {
            color: #888;
        }

        
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 25px; 
            background: var(--gold-gradient);
            color: white;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: opacity 0.3s;
        }

        button:hover {
            opacity: 0.9;
        }

        .login-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #6c5ce7; 
            text-decoration: underline;
            font-size: 0.9rem;
        }

        /* RIGHT SIDE - Golden Background */
        .right {
            width: 50%;
            background: var(--gold-gradient);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .right-box {
            max-width: 400px;
            padding: 40px;
        }

        .right-box h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .right-box p {
            font-size: 1.1rem;
            font-weight: 400;
        }
    </style>
</head>
<body>

<div class="left">
    <div class="form-box">
        <h2>SIGN UP</h2>
        <p>Create your account to get started</p>

        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="role" placeholder="Role (Admin/User)" required>

            <button type="submit" name="create">Sign Up Now</button>
        </form>

        <a href="./login.php" class="login-link">Already have an account? Login</a>
    </div>
</div>

<div class="right">
    <div class="right-box">
        <h1>Start your journey with us</h1>
        <p>Very good works are waiting for you!</p>
    </div>
</div>

</body>
</html>
