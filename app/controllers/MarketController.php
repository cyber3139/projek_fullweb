<?php
require_once __DIR__ . '/../core/rbac.php';
require_once __DIR__ . '/../models/Market.php';
require_once __DIR__ . '/../core/upload_helper.php';

function market_router($route) {
    // hanya admin & shopkeeper
    check_access(['admin','shopkeeper']);

    switch ($route) {
        case 'admin/market':
            $title = 'Kelola Produk Market';
            $items = Market::all();
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/market/index.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/market/create':
            $title = 'Tambah Produk';
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/market/create.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/market/edit':
            $title = 'Edit Produk';
            $id = $_GET['id'] ?? null;
            $item = $id ? Market::find($id) : null;
            include __DIR__ . '/../views/layouts/admin_header.php';
            include __DIR__ . '/../views/layouts/admin_sidebar.php';
            include __DIR__ . '/../views/admin/market/edit.php';
            include __DIR__ . '/../views/layouts/admin_footer.php';
            break;

        case 'admin/market/save':
            $id = $_POST['id'] ?? null;

            try {
                $uploadDir = __DIR__ . '/../../public/uploads/market/';
                $imageName = upload_image('image', $uploadDir, $_POST['old_image'] ?? null);
            } catch (Exception $e) {
                die($e->getMessage());
            }

            $data = [
                'name'        => $_POST['name'],
                'sku'         => $_POST['sku'],
                'description' => $_POST['description'],
                'price'       => $_POST['price'],
                'stock'       => $_POST['stock'],
                'image'       => $imageName,
                'status'      => $_POST['status']
            ];

            if ($id) {
                Market::update($id, $data);
            } else {
                Market::create($data);
            }
            header("Location: /index.php?route=admin/market");
            exit;
            break;

        case 'admin/market/delete':
            $id = $_GET['id'] ?? null;
            if ($id) Market::delete($id);
            header("Location: /index.php?route=admin/market");
            exit;
            break;
    }
}