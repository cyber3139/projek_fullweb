<?php
require_once __DIR__ . '/../models/Setting.php';
require_once __DIR__ . '/../core/upload_helper.php';
require_once __DIR__ . '/../core/rbac.php';

function setting_router($route) {
    check_access(['admin']); // hanya admin

    switch ($route) {
        // default redirect ke general
        case 'admin/settings':
            header("Location: /index.php?route=admin/settings/general");
            exit;

        case 'admin/settings/general':
            $title = 'Pengaturan Umum';
            $settings = Setting::get();
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/settings/general.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/settings/save':
            $settings = Setting::get();

            try {
                $uploadDir = __DIR__ . '/../../public/uploads/';
                $logo = upload_image('logo', $uploadDir, $settings['logo'] ?? null);
            } catch (Exception $e) {
                die($e->getMessage());
            }

            $data = [
                'site_name'     => $_POST['site_name'],
                'tagline'       => $_POST['tagline'],
                'logo'          => $logo,
                'contact_email' => $_POST['contact_email'],
                'contact_phone' => $_POST['contact_phone']
            ];

            Setting::update($data);
            header("Location: /index.php?route=admin/settings/general");
            exit;
            break;
    }
}