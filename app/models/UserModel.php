<?php
namespace App\Models;

use PDO;

class UserModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function saveSession($data)
    {
        $sql = "
            INSERT INTO users (moodle_id, name, last_name, email)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                email      = VALUES(email),
                updated_at = NOW()
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['user_id'],
            $data['lis_person_name_given']            ?? '',
            $data['lis_person_name_family']           ?? '',
            $data['lis_person_contact_email_primary'] ?? ''
        ]);
    }

    public function isProfileComplete(int $moodle_id): bool
    {
        $sql  = "SELECT profile_completed FROM users WHERE moodle_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$moodle_id]);
        $row  = $stmt->fetch();
        return $row ? (bool) $row['profile_completed'] : false;
    }

    public function completeProfile(array $data): bool
    {
        $sql = "
            UPDATE users SET
                document_type     = ?,
                document_number   = ?,
                phone             = ?,
                company_rol       = ?,
                profile_completed = TRUE,
                updated_at        = NOW()
            WHERE moodle_id = ?
        ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['document_type'],
            $data['document_number'],
            $data['phone'],
            $data['company_rol'],
            $data['moodle_id']
        ]);
    }
}