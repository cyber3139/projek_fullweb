<?php
require_once __DIR__ . '/../core/db.php';

class Market {
    // Ambil semua produk (admin)
    public static function all() {
        $stmt = db()->query("SELECT id, name, sku, description, price, stock, image, status, created_at, updated_at 
                             FROM market_items 
                             ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil produk aktif untuk halaman depan
    public static function active($limit = 10) {
        $stmt = db()->prepare("SELECT id, name, sku, description, price, stock, image, status 
                               FROM market_items 
                               WHERE status='active' 
                               ORDER BY created_at DESC 
                               LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cari produk berdasarkan ID
    public static function find($id) {
        $stmt = db()->prepare("SELECT * FROM market_items WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambah produk baru
    public static function create($data) {
        $stmt = db()->prepare("INSERT INTO market_items (name, sku, description, price, stock, image, status) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['sku'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['image'],
            $data['status']
        ]);
    }

    // Update produk
    public static function update($id, $data) {
        $stmt = db()->prepare("UPDATE market_items 
                               SET name=?, sku=?, description=?, price=?, stock=?, image=?, status=? 
                               WHERE id=?");
        $stmt->execute([
            $data['name'],
            $data['sku'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['image'],
            $data['status'],
            $id
        ]);
    }

    // Hapus produk
    public static function delete($id) {
        $stmt = db()->prepare("DELETE FROM market_items WHERE id=?");
        $stmt->execute([$id]);
    }
}