<?php
require_once __DIR__ . '/../core/db.php';

class News {
    public static function all() {
        $stmt = db()->query("SELECT * FROM news WHERE status='published' ORDER BY published_at DESC LIMIT 2");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = db()->prepare("SELECT * FROM news WHERE id=? AND status='published'");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $stmt = db()->prepare("INSERT INTO news (title, excerpt, content, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['title'],
            $data['excerpt'],
            $data['content'],
            $data['status']
        ]);
    }

    public static function update($id, $data) {
        $stmt = db()->prepare("UPDATE news SET title=?, excerpt=?, content=?, status=? WHERE id=?");
        $stmt->execute([
            $data['title'],
            $data['excerpt'],
            $data['content'],
            $data['status'],
            $id
        ]);
    }

    public static function delete($id) {
        $stmt = db()->prepare("DELETE FROM news WHERE id=?");
        $stmt->execute([$id]);
    }
}