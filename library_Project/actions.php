<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/models/LibraryModel.php';

$action = $_GET['action'] ?? '';
$model = new LibraryModel();
$model->connect();

switch ($action) {
    case 'login_admin': {
        $email = trim($_POST['login_email'] ?? '');
        $pass = $_POST['login_pasword'] ?? '';
        
        if (!$email || !$pass) {
            redirect('index.php?ademailmsg=Email%20Empty&adpasdmsg=Password%20Empty');
        }
        
        $auth = new AuthController();
        $result = $auth->loginAdmin($email, $pass);
        
        if ($result['success']) {
            redirect($result['redirect']);
        } else {
            redirect('index.php?msg=' . urlencode($result['message']));
        }
        break;
    }
    
    case 'login_user': {
        $email = trim($_POST['login_email'] ?? '');
        $pass = $_POST['login_pasword'] ?? '';
        
        if (!$email || !$pass) {
            redirect('index.php?emailmsg=Email%20Empty&pasdmsg=Password%20Empty');
        }
        
        $auth = new AuthController();
        $result = $auth->loginUser($email, $pass);
        
        if ($result['success']) {
            redirect($result['redirect']);
        } else {
            redirect('index.php?msg=' . urlencode($result['message']));
        }
        break;
    }
    
    case 'add_user': {
        requireAdmin();
        $name = trim($_POST['addname'] ?? '');
        $pass = $_POST['addpass'] ?? '';
        $email = trim($_POST['addemail'] ?? '');
        $type = trim($_POST['type'] ?? '');
        
        if (!$name || !$pass || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($type, ['student', 'teacher'])) {
            redirect('admin_dashboard.php?msg=Invalid%20input');
        }
        
        if ($model->addUser($name, $pass, $email, $type)) {
            redirect('admin_dashboard.php?msg=User%20added%20successfully');
        } else {
            redirect('admin_dashboard.php?msg=Failed%20to%20add%20user');
        }
        break;
    }
    
    case 'add_book': {
        requireAdmin();
        $bookname = trim($_POST['bookname'] ?? '');
        $bookdetail = trim($_POST['bookdetail'] ?? '');
        $bookaudor = trim($_POST['bookaudor'] ?? '');
        $bookpub = trim($_POST['bookpub'] ?? '');
        $branch = trim($_POST['branch'] ?? '');
        $bookprice = floatval($_POST['bookprice'] ?? 0);
        $bookquantity = intval($_POST['bookquantity'] ?? 0);
        
        if (!$bookname || !$bookaudor || $bookprice <= 0 || $bookquantity <= 0) {
            redirect('admin_dashboard.php?msg=Invalid%20input');
        }
        
        if (!isset($_FILES['bookphoto']) || $_FILES['bookphoto']['error'] !== UPLOAD_ERR_OK) {
            redirect('admin_dashboard.php?msg=File%20upload%20error');
        }
        
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['bookphoto']['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            redirect('admin_dashboard.php?msg=Invalid%20file%20type');
        }
        
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $bookpic = uniqid() . '_' . basename($_FILES['bookphoto']['name']);
        
        if (!move_uploaded_file($_FILES['bookphoto']['tmp_name'], $uploadDir . $bookpic)) {
            redirect('admin_dashboard.php?msg=File%20upload%20failed');
        }
        
        if ($model->addBook($bookpic, $bookname, $bookdetail, $bookaudor, $bookpub, $branch, $bookprice, $bookquantity)) {
            redirect('admin_dashboard.php?msg=Book%20added%20successfully');
        } else {
            redirect('admin_dashboard.php?msg=Failed%20to%20add%20book');
        }
        break;
    }
    
    case 'issue_book': {
        requireAdmin();
        $book = trim($_POST['book'] ?? '');
        $userselect = trim($_POST['userselect'] ?? '');
        $days = intval($_POST['days'] ?? 0);
        
        if (!$book || !$userselect || $days <= 0) {
            redirect('admin_dashboard.php?msg=Invalid%20input');
        }
        
        $user = $model->getUserByName($userselect);
        $bookData = $model->getBookByName($book);
        
        if (!$user || !$bookData) {
            redirect('admin_dashboard.php?msg=Invalid%20user%20or%20book');
        }
        
        $getdate = date('d/m/Y');
        $returnDate = date('d/m/Y', strtotime('+' . $days . ' days'));
        
        $model->getConnection()->beginTransaction();
        try {
            $newAvailable = $bookData['bookava'] - 1;
            $newRented = $bookData['bookrent'] + 1;
            $model->updateBookAvailability($bookData['id'], $newAvailable, $newRented);
            
            $model->issueBook($user['id'], $userselect, $book, $user['type'], $days, $getdate, $returnDate);
            
            $model->getConnection()->commit();
            redirect('admin_dashboard.php?msg=Book%20issued%20successfully');
        } catch (Exception $e) {
            $model->getConnection()->rollBack();
            redirect('admin_dashboard.php?msg=Failed%20to%20issue%20book');
        }
        break;
    }
    
    case 'approve_request': {
        requireAdmin();
        $reqid = intval($_GET['reqid'] ?? 0);
        $book = trim($_GET['book'] ?? '');
        $userselect = trim($_GET['userselect'] ?? '');
        $days = intval($_GET['days'] ?? 0);
        
        if ($reqid <= 0 || !$book || !$userselect || $days <= 0) {
            redirect('admin_dashboard.php?msg=Invalid%20request');
        }
        
        $getdate = date('d/m/Y');
        $returnDate = date('d/m/Y', strtotime('+' . $days . ' days'));
        
        if ($model->approveRequest($reqid, $book, $userselect, $days, $getdate, $returnDate)) {
            redirect('admin_dashboard.php?msg=Request%20approved%20successfully');
        } else {
            redirect('admin_dashboard.php?msg=Failed%20to%20approve%20request');
        }
        break;
    }
    
    case 'request_book': {
        requireUser();
        $userid = $_SESSION['userid'];
        $bookid = intval($_GET['bookid'] ?? 0);
        
        if ($bookid <= 0) {
            redirect('user_dashboard.php?msg=Invalid%20request');
        }
        
        if ($model->requestBook($userid, $bookid)) {
            redirect('user_dashboard.php?msg=Book%20requested%20successfully');
        } else {
            redirect('user_dashboard.php?msg=Failed%20to%20request%20book');
        }
        break;
    }
    
    case 'delete_user': {
        requireAdmin();
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            redirect('admin_dashboard.php?msg=Invalid%20user%20ID');
        }
        
        if ($model->deleteUser($id)) {
            redirect('admin_dashboard.php?msg=User%20deleted%20successfully');
        } else {
            redirect('admin_dashboard.php?msg=Failed%20to%20delete%20user');
        }
        break;
    }
    
    case 'delete_book': {
        requireAdmin();
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            redirect('admin_dashboard.php?msg=Invalid%20book%20ID');
        }
        
        if ($model->deleteBook($id)) {
            redirect('admin_dashboard.php?msg=Book%20deleted%20successfully');
        } else {
            redirect('admin_dashboard.php?msg=Failed%20to%20delete%20book');
        }
        break;
    }
    
    case 'return_book': {
        requireUser();
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            redirect('user_dashboard.php?msg=Invalid%20request');
        }
        
        if ($model->returnBook($id)) {
            redirect('user_dashboard.php?msg=Book%20returned%20successfully');
        } else {
            redirect('user_dashboard.php?msg=Please%20pay%20fine%20first');
        }
        break;
    }
    
    case 'logout': {
        logout();
        break;
    }
    
    default:
        redirect('index.php?msg=Invalid%20action');
}
