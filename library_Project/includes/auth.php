<?php
function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['userid']) && empty($_SESSION['adminid'])) {
        header("Location: index.php?msg=Please login");
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (empty($_SESSION['adminid'])) {
        header("Location: index.php?msg=Access denied");
        exit;
    }
}

function requireUser() {
    requireLogin();
    if (empty($_SESSION['userid'])) {
        header("Location: index.php?msg=Access denied");
        exit;
    }
}

function getUserId() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['userid'] ?? null;
}

function getAdminId() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['adminid'] ?? null;
}

function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_destroy();
    header("Location: index.php");
    exit;
}

