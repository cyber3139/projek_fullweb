<?php
require_once __DIR__ . '/../core/db.php';

class Testimonial {
    public static function all() {
        $stmt = db()->query("SELECT id, author_name, author_role, content, rating, is_featured, created_at FROM testimonials ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = db()->prepare("SELECT * FROM testimonials WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $stmt = db()->prepare("INSERT INTO testimonials (author_name, author_role, content, rating, is_featured) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['author_name'],
            $data['author_role'],
            $data['content'],
            $data['rating'],
            $data['is_featured']
        ]);
    }

    public static function update($id, $data) {
        $stmt = db()->prepare("UPDATE testimonials SET author_name=?, author_role=?, content=?, rating=?, is_featured=? WHERE id=?");
        $stmt->execute([
            $data['author_name'],
            $data['author_role'],
            $data['content'],
            $data['rating'],
            $data['is_featured'],
            $id
        ]);
    }

    public static function delete($id) {
        $stmt = db()->prepare("DELETE FROM testimonials WHERE id=?");
        $stmt->execute([$id]);
    }

    // 🔑 Tambahkan method featured()
    public static function featured($limit = 5) {
        $stmt = db()->prepare("SELECT id, author_name, author_role, content, rating 
                               FROM testimonials 
                               WHERE is_featured = 1 
                               ORDER BY created_at DESC 
                               LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}