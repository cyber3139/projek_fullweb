<?php
require_once __DIR__ . '/../core/rbac.php';
require_once __DIR__ . '/../models/News.php';

function news_router($route) {
    // hanya admin & publisher
    check_access(['admin','publisher']);

    switch ($route) {
        case 'admin/news':
            $title = 'Kelola Berita';
            $news = News::all();
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/news/index.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/news/create':
            $title = 'Tambah Berita';
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/news/create.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/news/edit':
            $title = 'Edit Berita';
            $id = $_GET['id'] ?? null;
            $item = $id ? News::find($id) : null;
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/news/edit.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/news/save':
            $id = $_POST['id'] ?? null;
            $data = [
                'title'   => $_POST['title'],
                'excerpt' => $_POST['excerpt'],
                'content' => $_POST['content'],
                'status'  => $_POST['status']
            ];
            if ($id) {
                News::update($id, $data);
            } else {
                News::create($data);
            }
            header("Location: /index.php?route=admin/news");
            exit;
            break;

        case 'admin/news/delete':
            $id = $_GET['id'] ?? null;
            if ($id) News::delete($id);
            header("Location: /index.php?route=admin/news");
            exit;
            break;
    }
}