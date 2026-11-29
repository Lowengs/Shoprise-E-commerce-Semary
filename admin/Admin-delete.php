<?php require_once __DIR__ . '/../PHP/config.php'; require_once __DIR__ . '/partials/layout.php'; $srMe = sr_require_admin(); ?>
<?php
// admin-delete.php
require_once '../PHP/config.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $result = deleteAdmin($id);

    if ($result === true) {
        header("Location: Admin-table.php"); // Redirect to admin management page
        exit(); // Stop the script to prevent further execution
    } else {
        die("Error: " . $result);
    }
} else {
    die("Invalid request.");
}
?>