<?php require_once __DIR__ . '/../PHP/config.php'; require_once __DIR__ . '/partials/layout.php'; $srMe = sr_require_admin(); ?>
<?php


// Fetch all users from the database

// Include the database configuration
require_once '../PHP/config.php';


// Fetch products from the database
$result_users = getUsers();
// Admin-table.php


// Start session to track the logged-in admin
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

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


?>


<title>User | Management</title>
<link href="https://fonts.googleapis.com/css2?family=Rye&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/adminstyles.css">
<link rel="icon" href="../pic/logonatinnobg.png" type="image/x-icon">

<?php sr_admin_nav('users', $srMe, 'Customers', true); ?>

<div class="container mt-5 d-flex justify-content-center align-items-center flex-column">
    <h2 class="text-center fw-bold font-HK">User Management</h2>

    <!-- User Table -->
    <div class="table-responsive mt-4 w-100">
        <h3 class="text-center">Users</h3>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_users && $result_users->num_rows > 0) {
                    while ($row = $result_users->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars((string)$row['id']) . "</td>
                                <td>" . htmlspecialchars((string)$row['username']) . "</td>
                                <td>" . htmlspecialchars((string)$row['full_name']) . "</td>
                                <td>" . htmlspecialchars((string)$row['email']) . "</td>
                                <td>" . htmlspecialchars((string)$row['contact_number']) . "</td>
                                <td>" . htmlspecialchars((string)$row['address']) . "</td>
                                <td>
                                    <a href='user-edit.php?id=" . htmlspecialchars((string)$row['id']) . "' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='user-delete.php?id=" . htmlspecialchars((string)$row['id']) . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this user?\")'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
