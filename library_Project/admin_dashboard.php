<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/models/LibraryModel.php';

requireAdmin();

$model = new LibraryModel();
$model->connect();

$msg = $_GET['msg'] ?? '';
$viewid = $_GET['viewid'] ?? null;
$activeSection = $_GET['section'] ?? 'addbook';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div>
                <h1>📚 Library Management System</h1>
                <p class="text-muted">Admin Dashboard</p>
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
                    <li><a href="?section=addbook" class="<?php echo $activeSection === 'addbook' ? 'active' : ''; ?>">
                        <img src="images/icon/book.png" alt=""> Add Book
                    </a></li>
                    <li><a href="?section=bookreport" class="<?php echo $activeSection === 'bookreport' ? 'active' : ''; ?>">
                        <img src="images/icon/open-book.png" alt=""> Book Report
                    </a></li>
                    <li><a href="?section=bookrequest" class="<?php echo $activeSection === 'bookrequest' ? 'active' : ''; ?>">
                        <img src="images/icon/interview.png" alt=""> Book Requests
                    </a></li>
                    <li><a href="?section=addperson" class="<?php echo $activeSection === 'addperson' ? 'active' : ''; ?>">
                        <img src="images/icon/add-user.png" alt=""> Add Student/Teacher
                    </a></li>
                    <li><a href="?section=studentrecord" class="<?php echo $activeSection === 'studentrecord' ? 'active' : ''; ?>">
                        <img src="images/icon/monitoring.png" alt=""> Student Report
                    </a></li>
                    <li><a href="?section=issuebook" class="<?php echo $activeSection === 'issuebook' ? 'active' : ''; ?>">
                        <img src="images/icon/test.png" alt=""> Issue Book
                    </a></li>
                    <li><a href="?section=issuebookreport" class="<?php echo $activeSection === 'issuebookreport' ? 'active' : ''; ?>">
                        <img src="images/icon/checklist.png" alt=""> Issue Report
                    </a></li>
                </ul>
            </aside>

            <main class="main-content">
                <!-- Add Book Section -->
                <div id="addbook" class="section <?php echo $activeSection === 'addbook' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Add New Book</h2>
                    <form action="actions.php?action=add_book" method="post" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Book Name *</label>
                                <input type="text" name="bookname" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Author *</label>
                                <input type="text" name="bookaudor" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Detail</label>
                            <textarea name="bookdetail" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Publication</label>
                                <input type="text" name="bookpub" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Branch</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="branch" value="BSIT" checked> BSIT</label>
                                    <label><input type="radio" name="branch" value="BSCS"> BSCS</label>
                                    <label><input type="radio" name="branch" value="BSSE"> BSSE</label>
                                    <label><input type="radio" name="branch" value="other"> Other</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Price *</label>
                                <input type="number" name="bookprice" class="form-control" step="0.01" required>
                            </div>
                            <div class="form-group">
                                <label>Quantity *</label>
                                <input type="number" name="bookquantity" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Book Photo</label>
                            <input type="file" name="bookphoto" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary">Add Book</button>
                    </form>
                </div>

                <!-- Book Report Section -->
                <div id="bookreport" class="section <?php echo $activeSection === 'bookreport' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Book Report</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Book Name</th>
                                    <th>Author</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Available</th>
                                    <th>Rented</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $books = $model->getAllBooks();
                                foreach ($books as $book):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($book['bookname']); ?></td>
                                    <td><?php echo htmlspecialchars($book['bookaudor']); ?></td>
                                    <td>$<?php echo number_format($book['bookprice'], 2); ?></td>
                                    <td><?php echo $book['bookquantity']; ?></td>
                                    <td><?php echo $book['bookava']; ?></td>
                                    <td><?php echo $book['bookrent']; ?></td>
                                    <td>
                                        <a href="?section=bookdetail&viewid=<?php echo $book['id']; ?>" class="btn btn-sm btn-info">View</a>
                                        <a href="actions.php?action=delete_book&id=<?php echo $book['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Book Request Section -->
                <div id="bookrequest" class="section <?php echo $activeSection === 'bookrequest' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Book Requests</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Person Name</th>
                                    <th>Type</th>
                                    <th>Book Name</th>
                                    <th>Days</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $requests = $model->getAllRequests();
                                foreach ($requests as $req):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($req['username']); ?></td>
                                    <td><?php echo htmlspecialchars($req['usertype']); ?></td>
                                    <td><?php echo htmlspecialchars($req['bookname']); ?></td>
                                    <td><?php echo $req['issuedays']; ?></td>
                                    <td>
                                        <a href="actions.php?action=approve_request&reqid=<?php echo $req['id']; ?>&book=<?php echo urlencode($req['bookname']); ?>&userselect=<?php echo urlencode($req['username']); ?>&days=<?php echo $req['issuedays']; ?>" 
                                           class="btn btn-sm btn-success">Approve</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Person Section -->
                <div id="addperson" class="section <?php echo $activeSection === 'addperson' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Add Student/Teacher</h2>
                    <form action="actions.php?action=add_user" method="post">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Name *</label>
                                <input type="text" name="addname" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="addemail" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Password *</label>
                                <input type="password" name="addpass" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Type *</label>
                                <select name="type" class="form-control" required>
                                    <option value="student">Student</option>
                                    <option value="teacher">Teacher</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </form>
                </div>

                <!-- Student Record Section -->
                <div id="studentrecord" class="section <?php echo $activeSection === 'studentrecord' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Student/Teacher Records</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $users = $model->getAllUsers();
                                foreach ($users as $user):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo ucfirst($user['type']); ?></td>
                                    <td>
                                        <a href="actions.php?action=delete_user&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Issue Book Section -->
                <div id="issuebook" class="section <?php echo $activeSection === 'issuebook' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Issue Book</h2>
                    <form action="actions.php?action=issue_book" method="post">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Select Book *</label>
                                <select name="book" class="form-control" required>
                                    <option value="">Choose a book...</option>
                                    <?php
                                    $books = $model->getAvailableBooks();
                                    foreach ($books as $book):
                                    ?>
                                    <option value="<?php echo htmlspecialchars($book['bookname']); ?>">
                                        <?php echo htmlspecialchars($book['bookname']); ?> (Available: <?php echo $book['bookava']; ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Select User *</label>
                                <select name="userselect" class="form-control" required>
                                    <option value="">Choose a user...</option>
                                    <?php
                                    $users = $model->getAllUsers();
                                    foreach ($users as $user):
                                    ?>
                                    <option value="<?php echo htmlspecialchars($user['name']); ?>">
                                        <?php echo htmlspecialchars($user['name']); ?> (<?php echo ucfirst($user['type']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Days *</label>
                            <input type="number" name="days" class="form-control" min="1" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Issue Book</button>
                    </form>
                </div>

                <!-- Issue Book Report Section -->
                <div id="issuebookreport" class="section <?php echo $activeSection === 'issuebookreport' ? '' : 'hidden'; ?>">
                    <h2 class="section-title">Issue Book Report</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Issue Name</th>
                                    <th>Book Name</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                    <th>Fine</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $issues = $model->getAllIssuedBooks();
                                foreach ($issues as $issue):
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($issue['issuename']); ?></td>
                                    <td><?php echo htmlspecialchars($issue['issuebook']); ?></td>
                                    <td><?php echo formatDate($issue['issuedate']); ?></td>
                                    <td><?php echo formatDate($issue['issuereturn']); ?></td>
                                    <td>$<?php echo number_format($issue['fine'], 2); ?></td>
                                    <td><?php echo ucfirst($issue['issuetype']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Book Detail Section -->
                <?php if ($viewid): 
                    $book = $model->getBookById($viewid);
                    if ($book):
                ?>
                <div id="bookdetail" class="section">
                    <h2 class="section-title">Book Details</h2>
                    <div class="row">
                        <div class="col-md-4">
                            <img src="uploads/<?php echo htmlspecialchars($book['bookpic']); ?>" 
                                 alt="<?php echo htmlspecialchars($book['bookname']); ?>" 
                                 class="img-fluid rounded">
                        </div>
                        <div class="col-md-8">
                            <h3><?php echo htmlspecialchars($book['bookname']); ?></h3>
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($book['bookaudor']); ?></p>
                            <p><strong>Publisher:</strong> <?php echo htmlspecialchars($book['bookpub']); ?></p>
                            <p><strong>Branch:</strong> <?php echo htmlspecialchars($book['branch']); ?></p>
                            <p><strong>Price:</strong> $<?php echo number_format($book['bookprice'], 2); ?></p>
                            <p><strong>Total Quantity:</strong> <?php echo $book['bookquantity']; ?></p>
                            <p><strong>Available:</strong> <?php echo $book['bookava']; ?></p>
                            <p><strong>Rented:</strong> <?php echo $book['bookrent']; ?></p>
                            <p><strong>Detail:</strong> <?php echo htmlspecialchars($book['bookdetail']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

