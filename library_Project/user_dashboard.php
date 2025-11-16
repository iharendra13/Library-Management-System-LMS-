<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/models/LibraryModel.php';

requireUser();

$model = new LibraryModel();
$model->connect();

$userid = $_SESSION['userid'];
$model->calculateAndUpdateFines($userid);

$msg = $_GET['msg'] ?? '';
$activeSection = $_GET['section'] ?? 'myaccount';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div>
                <h1>📚 Library Management System</h1>
                <p class="text-muted">User Dashboard</p>
            </div>
            <a href="actions.php?action=logout" class="btn btn-danger">Logout</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-<?php echo strpos($msg, 'successfully') !== false ? 'success' : (strpos($msg, 'Failed') !== false ? 'danger' : 'info'); ?>">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-layout">
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="?section=myaccount" class="<?php echo $activeSection === 'myaccount' ? 'active' : ''; ?>">
                        <img src="images/icon/profile.png" alt=""> My Account
                    </a></li>
                    <li><a href="?section=requestbook" class="<?php echo $activeSection === 'requestbook' ? 'active' : ''; ?>">
                        <img src="images/icon/book.png" alt=""> Request Book
                    </a></li>
                    <li><a href="?section=issuereport" class="<?php echo $activeSection === 'issuereport' ? 'active' : ''; ?>">
                        <img src="images/icon/monitoring.png" alt=""> My Books
                    </a></li>
                </ul>
            </aside>

            <main class="main-content">
                <!-- My Account Section -->
                <div id="myaccount" class="section <?php echo $activeSection === 'myaccount' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">My Account</h2>
                    <?php
                    $user = $model->getUserById($userid);
                    if ($user):
                    ?>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p><strong>Account Type:</strong> <?php echo ucfirst($user['type']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Request Book Section -->
                <div id="requestbook" class="section <?php echo $activeSection === 'requestbook' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Request Book</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Book Name</th>
                                    <th>Author</th>
                                    <th>Branch</th>
                                    <th>Price</th>
                                    <th>Available</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $books = $model->getAvailableBooks();
                                foreach ($books as $book):
                                ?>
                                <tr>
                                    <td>
                                        <img src="uploads/<?php echo htmlspecialchars($book['bookpic']); ?>" 
                                             alt="<?php echo htmlspecialchars($book['bookname']); ?>" 
                                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;">
                                    </td>
                                    <td><?php echo htmlspecialchars($book['bookname']); ?></td>
                                    <td><?php echo htmlspecialchars($book['bookaudor']); ?></td>
                                    <td><?php echo htmlspecialchars($book['branch']); ?></td>
                                    <td>$<?php echo number_format($book['bookprice'], 2); ?></td>
                                    <td><?php echo $book['bookava']; ?></td>
                                    <td>
                                        <a href="actions.php?action=request_book&bookid=<?php echo $book['id']; ?>" 
                                           class="btn btn-sm btn-primary">Request Book</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Issue Report Section -->
                <div id="issuereport" class="section <?php echo $activeSection === 'issuereport' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">My Issued Books</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Book Name</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                    <th>Fine</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $issues = $model->getUserIssuedBooks($userid);
                                if (empty($issues)):
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">No books issued</td>
                                </tr>
                                <?php
                                else:
                                foreach ($issues as $issue):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($issue['issuebook']); ?></td>
                                    <td><?php echo formatDate($issue['issuedate']); ?></td>
                                    <td><?php echo formatDate($issue['issuereturn']); ?></td>
                                    <td>
                                        <?php if ($issue['fine'] > 0): ?>
                                            <span class="text-danger">$<?php echo number_format($issue['fine'], 2); ?></span>
                                        <?php else: ?>
                                            <span class="text-success">$0.00</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($issue['fine'] == 0): ?>
                                            <a href="actions.php?action=return_book&id=<?php echo $issue['id']; ?>" 
                                               class="btn btn-sm btn-success"
                                               onclick="return confirm('Are you sure you want to return this book?')">Return</a>
                                        <?php else: ?>
                                            <span class="text-danger">Pay fine first</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php 
                                endforeach;
                                endif;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

