<?php
require_once __DIR__ . '/../models/LibraryModel.php';
require_once __DIR__ . '/../includes/auth.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new LibraryModel();
        $this->model->connect();
    }

    public function loginUser($email, $password) {
        $user = $this->model->getUserByEmail($email);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }

        $stored = $user['pass'];
        $ok = false;
        
        if (is_string($stored) && strlen($stored) >= 60 && password_get_info($stored)['algo'] !== 0) {
            $ok = password_verify($password, $stored);
        } else {
            $ok = ($stored === $password);
        }

        if ($ok) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['userid'] = $user['id'];
            return ['success' => true, 'redirect' => 'user_dashboard.php'];
        }

        return ['success' => false, 'message' => 'Invalid credentials'];
    }

    public function loginAdmin($email, $password) {
        $admin = $this->model->getAdminByEmail($email);
        
        if (!$admin) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }

        $stored = $admin['pass'];
        $ok = false;
        
        if (is_string($stored) && strlen($stored) >= 60 && password_get_info($stored)['algo'] !== 0) {
            $ok = password_verify($password, $stored);
        } else {
            $ok = ($stored === $password);
        }

        if ($ok) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['adminid'] = $admin['id'];
            return ['success' => true, 'redirect' => 'admin_dashboard.php'];
        }

        return ['success' => false, 'message' => 'Invalid credentials'];
    }
}

