<?php
require_once __DIR__ . '/../core/db.php';

class User {
    public static function findByEmail($email) {
        $stmt = db()->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function all() {
        $stmt = db()->query("SELECT id, name, email, role FROM users ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $stmt = db()->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role']
        ]);
    }

    public static function update($id, $data) {
        $stmt = db()->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['role'],
            $id
        ]);
    }

    public static function delete($id) {
        $stmt = db()->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
    }
}