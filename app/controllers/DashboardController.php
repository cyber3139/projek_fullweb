<?php
require_once __DIR__ . '/../core/rbac.php';
require_once __DIR__ . '/../models/User.php';

function dashboard_router($route) {
    check_access(['admin','publisher','shopkeeper']); // semua role bisa masuk dashboard

    $title = 'Admin Dashboard';
    $user = $_SESSION['user'];

    include __DIR__ . '/../views/layouts/admin_header.php';
    include __DIR__ . '/../views/layouts/admin_sidebar.php';
    include __DIR__ . '/../views/admin/dashboard.php';
    include __DIR__ . '/../views/layouts/admin_footer.php';
}