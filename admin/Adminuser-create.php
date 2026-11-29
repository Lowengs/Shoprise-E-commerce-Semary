<?php require_once __DIR__ . '/../PHP/config.php'; require_once __DIR__ . '/partials/layout.php'; $srMe = sr_require_admin(); ?>
<title>Admin | Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Rye&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/home.css">
    <link rel="icon" href="../pic/logonatinnobg.png" type="image/x-icon">


<?php sr_admin_nav('users', $srMe, 'New admin', true); ?>
<body>
    <div class="container mt-5">
        <h2>Admin Signup</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <form method="POST" action="../PHP/Admin-createuser.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="signUpUsername" class="form-label">Username</label>
                <input type="text" class="form-control" id="signUpUsername" name="signUpUsername"
                    placeholder="Enter your username" required>
            </div>
            <div class="mb-3">
                <label for="signUpName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="signUpName" name="signUpName"
                    placeholder="Enter your full name" required>
            </div>
            <div class="mb-3">
                <label for="signUpEmail" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="signUpEmail" name="signUpEmail"
                    placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="signUpPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="signUpPassword" name="signUpPassword"
                    placeholder="Enter your password" required>
            </div>
            <div class="mb-3">
                <label for="signUpConfirmPassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="signUpConfirmPassword" name="signUpConfirmPassword"
                    placeholder="Confirm your password" required>
            </div>
            <div class="mb-3">
                <label for="profilePicture" class="form-label">Profile Picture</label>
                <input type="file" class="form-control" id="profilePicture" name="profilePicture" accept="image/*" required>

            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Street Address</label>
                <input type="text" class="form-control" id="address" name="address" placeholder="Street Address"
                    required>
            </div>
            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" placeholder="City" required>
            </div>
            <div class="mb-3">
                <label for="state" class="form-label">Province</label>
                <input type="text" class="form-control" id="state" name="state" placeholder="Province" required>
            </div>
            <div class="mb-3">
                <label for="contact" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="contact" name="contact" placeholder="Contact Number"
                    required>
            </div>
            <button type="submit" class="btn btn-primary">Create Admin</button>
        </form>
    </div>
</body>

</html>