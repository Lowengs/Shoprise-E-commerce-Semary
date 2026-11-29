<?php
// user-edit.php: edit a customer account
require_once '../PHP/config.php';
require_once __DIR__ . '/partials/layout.php';
$admin = sr_require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT id, username, full_name, email, contact_number, address, city, province FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: users-table.php');
    exit();
}

$error = '';
$fields = ['username', 'full_name', 'email', 'contact_number', 'address', 'city', 'province'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $f) $user[$f] = trim($_POST[$f] ?? '');

    if ($user['username'] === '' || $user['full_name'] === '' || $user['email'] === '') {
        $error = 'Username, full name and email are required.';
    } elseif (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'That email address is not valid.';
    } else {
        $dup = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id <> ?");
        $dup->bind_param("ssi", $user['username'], $user['email'], $id);
        $dup->execute();
        $taken = $dup->get_result()->num_rows > 0;
        $dup->close();

        if ($taken) {
            $error = 'Another account already uses that username or email.';
        } else {
            $up = $conn->prepare("UPDATE users SET username=?, full_name=?, email=?, contact_number=?, address=?, city=?, province=? WHERE id=?");
            $up->bind_param("sssssssi", $user['username'], $user['full_name'], $user['email'], $user['contact_number'], $user['address'], $user['city'], $user['province'], $id);
            $up->execute();
            $up->close();
            header('Location: users-table.php?saved=1');
            exit();
        }
    }
}

$labels = [
    'username' => 'Username', 'full_name' => 'Full name', 'email' => 'Email',
    'contact_number' => 'Contact number', 'address' => 'Street address', 'city' => 'City', 'province' => 'Province',
];

sr_admin_head('Edit customer');
sr_admin_nav('users', $admin, 'Edit customer');
?>
<main class="sr-main">
    <form method="POST" action="user-edit.php?id=<?php echo $id; ?>" class="sr-rise">
        <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <div class="row g-3">
            <?php foreach ($labels as $f => $label): ?>
                <div class="<?php echo in_array($f, ['address'], true) ? 'col-12' : 'col-md-6'; ?>">
                    <label class="form-label" for="<?php echo $f; ?>"><?php echo $label; ?></label>
                    <input class="form-control" id="<?php echo $f; ?>" name="<?php echo $f; ?>"
                           type="<?php echo $f === 'email' ? 'email' : 'text'; ?>"
                           value="<?php echo htmlspecialchars((string)$user[$f]); ?>"
                           <?php echo in_array($f, ['username', 'full_name', 'email'], true) ? 'required' : ''; ?>>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="users-table.php" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
    </form>
</main>
<?php sr_admin_end(); ?>
