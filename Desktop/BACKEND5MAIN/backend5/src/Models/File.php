<?php
namespace Models;

use Core\Database;

class File {
    public static function savePdf(int $userId, array $file): array {
        if (($file['error'] ?? 1) !== UPLOAD_ERR_OK) return ['error' => 'Ошибка загрузки'];
        
        //проверка MIME-типа через finfo 
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        if ($mime !== 'application/pdf') return ['error' => 'Только PDF'];

        $content = file_get_contents($file['tmp_name']);
        $s = Database::getConnection()->prepare(
            "INSERT INTO files(user_id,filename,mime_type,content,size) VALUES(?,?,'application/pdf',?,?)"
        );
        $null = null;
        $s->bind_param('isbi', $userId, $file['name'], $null, $file['size']);
        $s->send_long_data(2, $content);
        $s->execute();
        
        return ['success' => true];
    }

    public static function findByUser(int $userId): array {
        $s = Database::getConnection()->prepare(
            "SELECT id,filename,size,uploaded_at FROM files WHERE user_id=? ORDER BY id DESC"
        );
        $s->bind_param('i', $userId);
        $s->execute();
        $result = $s->get_result();
        $files = [];
        while ($row = $result->fetch_assoc()) {
            $files[] = $row;
        }
        return $files;
    }

    public static function findById(int $id, int $userId): ?array {
        $s = Database::getConnection()->prepare(
            "SELECT * FROM files WHERE id=? AND user_id=?"
        );
        $s->bind_param('ii', $id, $userId);
        $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
}