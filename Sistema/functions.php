<?php

function base_url($path = '')
{
    $base = BASE_URL;
    if ($base && substr($base, -1) === '/') {
        $base = rtrim($base, '/');
    }
    if ($path && $path[0] !== '/') {
        $path = '/' . $path;
    }
    return $base . $path;
}

function redirect($path)
{
    header('Location: ' . base_url($path));
    exit;
}

function is_logged_in()
{
    return !empty($_SESSION['user']);
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role($roles)
{
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles)) {
        redirect('index.php');
    }
}

function e($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function flash($key, $message = null)
{
    if ($message === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    } else {
        $_SESSION['flash'][$key] = $message;
    }
}


function user_is_enrolled($user_id, $course_id)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, status FROM enrollments WHERE user_id = ? AND course_id = ?');
    $stmt->execute([$user_id, $course_id]);
    return $stmt->fetch();
}

