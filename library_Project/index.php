<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Admin Login Section -->
            <div class="login-form-section">
                <h2>Admin Login</h2>
                <p>Access the admin dashboard</p>
                
                <?php
                $ademailmsg = $_GET['ademailmsg'] ?? '';
                $adpasdmsg = $_GET['adpasdmsg'] ?? '';
                $msg = $_GET['msg'] ?? '';
                
                if ($msg) {
                    echo '<div class="alert alert-danger">' . htmlspecialchars($msg) . '</div>';
                }
                ?>
                
                <form action="actions.php?action=login_admin" method="post">
                    <div class="form-group">
                        <label for="admin_email">Email Address</label>
                        <input type="email" class="form-control" id="admin_email" name="login_email" placeholder="Enter your email" required>
                        <?php if ($ademailmsg): ?>
                            <span class="text-danger"><?php echo htmlspecialchars($ademailmsg); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="admin_password">Password</label>
                        <input type="password" class="form-control" id="admin_password" name="login_pasword" placeholder="Enter your password" required>
                        <?php if ($adpasdmsg): ?>
                            <span class="text-danger"><?php echo htmlspecialchars($adpasdmsg); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Login as Admin</button>
                </form>
            </div>
            
            <!-- Student/Teacher Login Section -->
            <div class="login-form-section" style="background: var(--light-color);">
                <h2>Student/Teacher Login</h2>
                <p>Access your library account</p>
                
                <?php
                $emailmsg = $_GET['emailmsg'] ?? '';
                $pasdmsg = $_GET['pasdmsg'] ?? '';
                ?>
                
                <form action="actions.php?action=login_user" method="post">
                    <div class="form-group">
                        <label for="user_email">Email Address</label>
                        <input type="email" class="form-control" id="user_email" name="login_email" placeholder="Enter your email" required>
                        <?php if ($emailmsg): ?>
                            <span class="text-danger"><?php echo htmlspecialchars($emailmsg); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="user_password">Password</label>
                        <input type="password" class="form-control" id="user_password" name="login_pasword" placeholder="Enter your password" required>
                        <?php if ($pasdmsg): ?>
                            <span class="text-danger"><?php echo htmlspecialchars($pasdmsg); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
