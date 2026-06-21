<?php

session_start();
include "../config/db.php";

/* ONLY ADMIN CAN ACCESS */
if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    /* CHECK DUPLICATE USERNAME */
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "❌ Username already exists!";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO users (fullname, username, email, password, role)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("sssss", $fullname, $username, $email, $password, $role);

        if ($stmt->execute()) {
            $message = "✅ User created successfully!";
        } else {
            $message = "❌ Error creating user!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:Arial;
}
.card-box{
    max-width:500px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}
</style>
</head>

<body>

<div class="card-box">

<h3 class="mb-3">👤 Add New User</h3>

<?php if ($message): ?>
<div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST">

    <div class="mb-2">
        <label>Full Name</label>
        <input type="text" name="fullname" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-2">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="cashier">Cashier</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button class="btn btn-primary w-100">
        ➕ Create User
    </button>

    <a href="../dashboard.php" class="btn btn-secondary w-100 mt-2">
        Back
    </a>

</form>

</div>

</body>
</html>