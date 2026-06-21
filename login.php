<?php
session_start();
include './config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            /* ======================
               SECURITY SESSION
            ====================== */
            session_regenerate_id(true);

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            /* ======================
               ROLE REDIRECT SYSTEM
            ====================== */
            if ($user['role'] === 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: cashier/pos.php");
            }
            exit();

        } else {
            $message = "❌ Invalid password!";
        }

    } else {
        $message = "❌ Username not found or inactive!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #0d6efd, #6f42c1);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
}

.login-card {
    width: 100%;
    max-width: 420px;
    border-radius: 18px;
    border: none;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    overflow: hidden;
}

.login-header {
    background: #0d6efd;
    color: white;
    padding: 25px;
    text-align: center;
}

.login-header h2 {
    margin: 0;
    font-weight: 700;
}

.login-body {
    padding: 25px;
    background: white;
}

.form-control {
    border-radius: 10px;
    padding: 12px;
}

.btn-login {
    border-radius: 10px;
    padding: 12px;
    font-weight: bold;
    background: #0d6efd;
    border: none;
}

.btn-login:hover {
    background: #0b5ed7;
}

.icon {
    font-size: 45px;
    margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="card login-card">

    <div class="login-header">
        <div class="icon">🛒</div>
        <h2>Mini Mart POS</h2>
        <p class="mb-0">Cashier & Admin Login</p>
    </div>

    <div class="login-body">

        <!-- ERROR MESSAGE -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login">
                Login
            </button>

        </form>

        <hr>

        <div class="text-center text-muted small">
            © <?= date("Y") ?> Mini Mart POS System
        </div>

    </div>
</div>

</body>
</html>