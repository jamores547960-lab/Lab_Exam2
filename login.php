<?php
require_once("functions.php");
require_once("db.php");

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $hash);

        if (mysqli_stmt_fetch($stmt) && password_verify($password, $hash)) {
            mysqli_stmt_close($stmt);
            session_regenerate_id(true);
            $_SESSION['user'] = $username;
            $_SESSION['last_activity'] = time();
            redirect('dashboard.php');
        } else {
            $error = 'Invalid username or password.';
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">
        <h1>Student Information System</h1>
        <p>Secure admin login to manage students and courses.</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?php echo h($error); ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter username" value="<?php echo h($_POST['username'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password">
            </div>
            <div class="form-actions">
                <button class="button-primary" name="login">Login</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>