<?php
function user_router($route) {
  require_once __DIR__ . '/../models/User.php';

  switch ($route) {
    case 'admin/users':
      $title = 'Kelola User';
      $users = User::all();
      include __DIR__ . '/../views/layouts/admin_header.php';
      include __DIR__ . '/../views/layouts/admin_sidebar.php';
      include __DIR__ . '/../views/admin/users/index.php';
      include __DIR__ . '/../views/layouts/admin_footer.php';
      break;

    case 'admin/users/create':
      $title = 'Tambah User';
      include __DIR__ . '/../views/layouts/admin_header.php';
      include __DIR__ . '/../views/layouts/admin_sidebar.php';
      include __DIR__ . '/../views/admin/users/create.php';
      include __DIR__ . '/../views/layouts/admin_footer.php';
      break;

    case 'admin/users/edit':
      $title = 'Edit User';
      $id = $_GET['id'] ?? null;
      $item = $id ? User::find($id) : null;
      include __DIR__ . '/../views/layouts/admin_header.php';
      include __DIR__ . '/../views/layouts/admin_sidebar.php';
      include __DIR__ . '/../views/admin/users/edit.php';
      include __DIR__ . '/../views/layouts/admin_footer.php';
      break;

    case 'admin/users/save':
      $id = $_POST['id'] ?? null;
      $data = [
        'username' => $_POST['username'],
        'email' => $_POST['email'],
        'password' => $_POST['password'] ?? null,
        'role' => $_POST['role']
      ];
      if ($id) {
        User::update($id, $data);
      } else {
        User::create($data);
      }
      header("Location: /index.php?route=admin/users");
      exit;
      break;

    case 'admin/users/delete':
      $id = $_GET['id'] ?? null;
      if ($id) User::delete($id);
      header("Location: /index.php?route=admin/users");
      exit;
      break;
  }
}