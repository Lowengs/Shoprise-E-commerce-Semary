<?php require_once __DIR__ . '/../PHP/config.php'; require_once __DIR__ . '/partials/layout.php'; $srMe = sr_require_admin(); ?>
<?php
// Admin-table.php
require_once '../PHP/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
// Fetch all users from the database

// Fetch all admins from the database
$result_admins = getadmins();

// Close connection



// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php'); // Redirect to login if not logged in
    exit();
}

$admin_id = $_SESSION['admin_id']; // Get the admin ID from the session

// Fetch admin details from the database
$admin = getAdminById($admin_id); // Fetch the data for the logged-in admin

if ($admin === false) {
    echo "Admin not found.";
    exit();
}

$conn->close();

?>

<title>Admin | Management</title>
<link href="https://fonts.googleapis.com/css2?family=Rye&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/adminstyles.css">
<link rel="icon" href="../pic/logonatinnobg.png" type="image/x-icon">

<?php sr_admin_nav('users', $srMe, 'Admins', true); ?>
<div class="container mt-5 d-flex justify-content-center align-items-center flex-column">
    <h2 class="text-center fw-bold font-HK">Admin Management</h2>

    <!-- Create Admin Button -->
    <div class="d-flex justify-content-end w-100 mb-3">
        <a href="adminuser-create.php" class="btn btn-success btn-lg">Create Admin</a>
    </div>

    <!-- Admin Table -->
    <div class="table-responsive mt-4 w-100">
        <h3 class="text-center">Admins</h3>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_admins && $result_admins->num_rows > 0) {
                    while ($row = $result_admins->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars((string)$row['id']) . "</td>
                                <td>" . htmlspecialchars((string)$row['username']) . "</td>
                                <td>" . htmlspecialchars((string)$row['full_name']) . "</td>
                                <td>" . htmlspecialchars((string)$row['email']) . "</td>
                                <td>
                                    <a href='admin-editacc.php?id=" . htmlspecialchars((string)$row['id']) . "' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='admin-delete.php?id=" . htmlspecialchars((string)$row['id']) . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this admin?\")'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No admins found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>