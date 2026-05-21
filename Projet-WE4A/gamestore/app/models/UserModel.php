<?php

require_once __DIR__ . '/../../core/Model.php';

class UserModel extends Model {

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare("SELECT id_user FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return (bool)$stmt->fetch();
    }

    public function create(string $nom, string $email, string $password): int {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO utilisateurs (nom, email, password, role) VALUES (:nom, :email, :password, 'client')"
        );
        $stmt->execute([':nom' => $nom, ':email' => $email, ':password' => $hash]);
        return (int)$this->db->lastInsertId();
    }
}
