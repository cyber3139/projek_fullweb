<?php
require_once __DIR__ . '/../core/rbac.php';
require_once __DIR__ . '/../models/Testimonial.php';

function testimonial_router($route) {
    // hanya admin & publisher
    check_access(['admin','publisher']);

    switch ($route) {
        case 'admin/testimonials':
            $title = 'Kelola Testimonial';
            $testimonials = Testimonial::all();
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/testimonials/index.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/testimonials/create':
            $title = 'Tambah Testimonial';
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/testimonials/create.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/testimonials/edit':
            $title = 'Edit Testimonial';
            $id = $_GET['id'] ?? null;
            $item = $id ? Testimonial::find($id) : null;
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/testimonials/edit.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/testimonials/save':
            $id = $_POST['id'] ?? null;
            $data = [
                'author' => $_POST['author'],
                'content' => $_POST['content'],
                'status' => $_POST['status']
            ];
            if ($id) {
                Testimonial::update($id, $data);
            } else {
                Testimonial::create($data);
            }
            header("Location: /index.php?route=admin/testimonials");
            exit;
            break;

        case 'admin/testimonials/delete':
            $id = $_GET['id'] ?? null;
            if ($id) Testimonial::delete($id);
            header("Location: /index.php?route=admin/testimonials");
            exit;
            break;
    }
}