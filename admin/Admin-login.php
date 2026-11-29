<?php
// Admin-login.php
require_once '../PHP/config.php';
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: Admin-index.php");
    exit();
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Enter your username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $ok = false;
        if ($row) {
            if (password_verify($password, $row['password'])) {
                $ok = true;
            } elseif (hash_equals($row['password'], $password)) {
                // Old plain-text password: accept once, then store it hashed
                $ok = true;
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $up = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
                $up->bind_param("si", $hash, $row['id']);
                $up->execute();
                $up->close();
            }
        }

        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            header("Location: Admin-index.php");
            exit();
        }
        $error = "Wrong username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Shoprise</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="../css/admin.css" rel="stylesheet">
    <link rel="icon" href="../pic/logonatinnobg.png" type="image/png">
    <style>
        body { font-family: "Hanken Grotesk", system-ui, sans-serif; min-height: 100vh; display: grid; place-items: center; padding: 24px;
               background: radial-gradient(1200px 600px at 10% -10%, #5a4130 0%, transparent 60%), var(--sr-brand); }
        .sr-login { width: 100%; max-width: 420px; padding: 34px; }
        .sr-login h1 { font-size: 1.5rem; font-weight: 800; margin: 14px 0 4px; }
        .sr-login .form-control { border-radius: 10px; padding: 11px 13px; }
        .sr-login .form-control:focus { border-color: var(--sr-gold); box-shadow: 0 0 0 4px rgba(201,154,46,.18); }
        .sr-login .btn { border-radius: 10px; padding: 11px; font-weight: 800; }
    </style>
</head>
<body>
    <main class="sr-card sr-login sr-rise">
        <img src="../pic/logonatinnobg.png" alt="Shoprise" width="56" height="56">
        <h1>Admin sign in</h1>
        <p class="text-secondary mb-4">Manage products, orders and sales.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="Admin-login.php" method="POST" class="sr-inline">
            <div class="mb-3">
                <label for="username" class="form-label fw-bold">Username or email</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" autocomplete="username" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-bold">Password</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn sr-btn-gold w-100">Sign in</button>
        </form>
        <p class="text-center text-secondary small mt-4 mb-0"><a href="../login.php" class="text-reset">Back to the shop</a></p>
    </main>
</body>
</html>
