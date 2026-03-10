<?php
class UserModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function save($data)
    {
        $sql = "
            INSERT INTO users (moodle_id, name, last_name, email)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                email = VALUES(email),
                updated_at = NOW()
        ";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            $data['user_id'],
            $data['lis_person_name_given'] ?? '',
            $data['lis_person_name_family'] ?? '',
            $data['lis_person_contact_email_primary'] ?? ''
        ]);
    }
}