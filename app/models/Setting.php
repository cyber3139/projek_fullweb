<?php
require_once __DIR__ . '/../core/db.php';

class Setting {
    public static function get() {
        $stmt = db()->query("SELECT * FROM settings LIMIT 1");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($data) {
        $stmt = db()->prepare("UPDATE settings 
                               SET site_name=?, tagline=?, logo=?, contact_email=?, contact_phone=? 
                               WHERE id=1");
        $stmt->execute([
            $data['site_name'],
            $data['tagline'],
            $data['logo'],
            $data['contact_email'],
            $data['contact_phone']
        ]);
    }
}