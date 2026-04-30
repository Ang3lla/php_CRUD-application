<?php
error_reporting(0);

session_start();
include 'connection.php'; 

// CREATE
if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($conn, "INSERT INTO users (Username, Password, role) VALUES ('$username','$password','$role')");
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $role = $_POST['role_update'];

    mysqli_query($conn, "UPDATE users SET role='$role' WHERE ID=$id");
}

// DELETE
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM users WHERE ID=$id");
}

// VIEW
$users = [];
if (isset($_POST['view'])) {
    $result = mysqli_query($conn, "SELECT * FROM users");
    while($row = mysqli_fetch_assoc($result)){
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
    :root {
        /* The exact Golden Orange from your image */
        --gold-primary: #f8a91b; 
        --gold-dark: #e09612;
        --bg-main: #ffffff;
        --sidebar-width: 220px;
        --dashboard-gap: 45px; /* Your requested 45px space */
    }

    body {
        margin: 0;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        display: flex;
        height: 100vh;
        background: #fdfdfd; /* Very subtle off-white for contrast */
        color: #333;
    }

    /* SIDEBAR - Deep Honey-Gold */
    .sidebar {
        width: var(--sidebar-width);
        background: var(--gold-primary);
        color: white;
        padding: 30px 20px;
        /* Using fixed height and margin to create the "floating" gap effect */
        height: calc(100vh - 40px);
        margin: 20px 0 20px 20px; 
        border-radius: 20px;
        box-shadow: 10px 0 30px rgba(248, 169, 27, 0.15);
    }

    .sidebar h2 {
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 1.2rem;
        margin-bottom: 40px;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: white;
        text-decoration: none;
        margin: 10px 0;
        border-radius: 12px;
        font-weight: 500;
        transition: background 0.3s;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* MAIN DASHBOARD - Shifted 45px away from sidebar */
    .main {
        flex: 1;
        padding: 40px;
        margin-left: var(--dashboard-gap); /* This is the 45px space */
        overflow-y: auto;
    }

    .main h1 {
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 30px;
        color: #222;
    }

    /* CARDS - Clean White with Honey-Gold Shadow */
    .card {
        background: white;
        padding: 30px;
        margin-bottom: 30px;
        border-radius: 20px;
        border: 1px solid #f1f1f1;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    .card h3 {
        margin-top: 0;
        color: var(--gold-primary);
        font-size: 1.1rem;
        margin-bottom: 20px;
    }

    /* INPUTS - Modern & Warm */
    input {
        width: calc(100% - 30px);
        padding: 14px;
        margin: 10px 0;
        border-radius: 12px;
        border: 1px solid #eee;
        background: #fcfcfc;
        outline: none;
        transition: 0.3s;
    }

    input:focus {
        border-color: var(--gold-primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(248, 169, 27, 0.1);
    }

    /* BUTTONS - Bold Gold */
    button {
        padding: 12px 28px;
        border: none;
        border-radius: 12px;
        background: var(--gold-primary);
        color: white;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 10px;
        box-shadow: 0 4px 15px rgba(248, 169, 27, 0.3);
    }

    button:hover {
        background: var(--gold-dark);
        transform: translateY(-2px);
    }

    /* TABLE */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        color: #aaa;
        font-size: 0.8rem;
        text-transform: uppercase;
        padding: 15px;
        border-bottom: 1px solid #eee;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #f9f9f9;
    }
</style>

</head>

<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="#">Dashboard</a>
    <a href="#">Users</a>
    <a href="#">Settings</a>
</div>

<div class="main">

<h1>Admin Dashboard</h1>

<!-- CREATE -->
<div class="card">
<h3>Create User</h3>
<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="text" name="password" placeholder="Password" required>
<input type="text" name="role" placeholder="Role" required>
<button name="create">Create</button>
</form>
</div>

<!-- UPDATE -->
<div class="card">
<h3>Update Role</h3>
<form method="post">
<input type="number" name="id" placeholder="User ID" required>
<input type="text" name="role_update" placeholder="New Role" required>
<button name="update">Update</button>
</form>
</div>

<!-- DELETE -->
<div class="card">
<h3>Delete User</h3>
<form method="post">
<input type="number" name="id" placeholder="User ID" required>
<button name="delete">Delete</button>
</form>
</div>

<!-- VIEW -->
<div class="card">
<h3>All Users</h3>
<form method="post">
<button name="view">Load Users</button>
</form>

<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
<td><?= $u['ID'] ?></td>
<td><?= $u['Username'] ?></td>
<td><?= $u['role'] ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</div>

</body>
</html>