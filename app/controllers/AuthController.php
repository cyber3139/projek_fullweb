<?php
require_once __DIR__ . '/../models/User.php';

function auth_router($route) {
    switch ($route) {
        case 'admin/login':
            $title = 'Login Admin';
            include __DIR__ . '/../views/admin/login.php';
            break;

        case 'admin/login/process':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $user = User::findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];
                header("Location: /index.php?route=admin/dashboard");
                exit;
            } else {
                $error = "Email atau password salah";
                include __DIR__ . '/../views/admin/login.php';
            }
            break;

        case 'admin/logout':
            session_destroy();
            header("Location: /index.php?route=admin/login");
            exit;
            break;
    }
}