<?php

require_once __DIR__ . '/../../core/Model.php';

class PlatformModel extends Model {

    public function getAll(): array {
        return $this->db->query("SELECT * FROM plateforme ORDER BY nom_plateforme ASC")->fetchAll();
    }

    public function getByGame(int $gameId): array {
        $stmt = $this->db->prepare(
            "SELECT id_plateforme FROM dispos_platforme WHERE id_jeux = ?"
        );
        $stmt->execute([$gameId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
