<?php

require_once __DIR__ . '/../../core/Model.php';

class ReviewModel extends Model {

    public function getByGame(int $gameId): array {
        $stmt = $this->db->prepare(
            "SELECT a.*, u.nom
             FROM avis a
             JOIN utilisateurs u ON a.id_utilisateur = u.id_user
             WHERE a.id_jeu = ?
             ORDER BY a.id_avis DESC"
        );
        $stmt->execute([$gameId]);
        return $stmt->fetchAll();
    }

    public function userAlreadyReviewed(int $userId, int $gameId): bool {
        $stmt = $this->db->prepare("SELECT id_avis FROM avis WHERE id_utilisateur = ? AND id_jeu = ?");
        $stmt->execute([$userId, $gameId]);
        return (bool)$stmt->fetch();
    }

    public function create(int $userId, int $gameId, string $comment, int $rating): void {
        $stmt = $this->db->prepare(
            "INSERT INTO avis (id_utilisateur, id_jeu, com, note) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $gameId, $comment, $rating]);
        $this->updateGameAverage($gameId);
    }

    private function updateGameAverage(int $gameId): void {
        $stmt = $this->db->prepare("SELECT AVG(note) AS moyenne FROM avis WHERE id_jeu = ?");
        $stmt->execute([$gameId]);
        $moyenne = $stmt->fetch()['moyenne'];

        $this->db->prepare("UPDATE jeux SET note = ? WHERE id_jeu = ?")
            ->execute([$moyenne, $gameId]);
    }
}
