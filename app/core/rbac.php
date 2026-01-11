<?php
function check_access($allowed_roles) {
    if (!isset($_SESSION['user'])) {
        header("Location: /index.php?route=admin/login");
        exit;
    }
    if (!in_array($_SESSION['user']['role'], $allowed_roles)) {
        http_response_code(403);
        echo "403 Forbidden - Anda tidak punya akses ke fitur ini.";
        exit;
    }
}