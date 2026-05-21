<?php

require_once __DIR__ . '/../../core/Model.php';

class OrderModel extends Model {

    /**
     * Crée une commande pour chaque article du panier en transaction.
     * Décrémente le stock de chaque jeu.
     * Retourne ['success' => true] ou ['success' => false, 'error' => '...']
     */
    public function createFromCart(array $cartItems, int $userId): array {
        try {
            $this->db->beginTransaction();

            foreach ($cartItems as $item) {
                $id  = (int)$item['id'];
                $qty = (int)$item['quantity'];

                // Vérifie le stock actuel avec verrou
                $stmt = $this->db->prepare(
                    "SELECT stock FROM jeux WHERE id_jeu = ? FOR UPDATE"
                );
                $stmt->execute([$id]);
                $row = $stmt->fetch();

                if (!$row) {
                    $this->db->rollBack();
                    return ['success' => false, 'error' => "Jeu introuvable (id=$id)."];
                }

                if ($row['stock'] < $qty) {
                    $this->db->rollBack();
                    return [
                        'success' => false,
                        'error'   => "Stock insuffisant pour « {$item['title']} » "
                                   . "(demandé : $qty, disponible : {$row['stock']})."
                    ];
                }

                // Insère la ligne de commande
                $this->db->prepare(
                    "INSERT INTO commandes (qty, date_com, id_user, id_jeu)
                     VALUES (?, NOW(), ?, ?)"
                )->execute([$qty, $userId, $id]);

                // Décrémente le stock
                $this->db->prepare(
                    "UPDATE jeux SET stock = stock - ? WHERE id_jeu = ?"
                )->execute([$qty, $id]);
            }

            $this->db->commit();
            return ['success' => true];

        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => 'Erreur base de données : ' . $e->getMessage()];
        }
    }

    /**
     * Retourne toutes les commandes (admin) avec infos user et jeu.
     */
    public function getAllOrders(): array {
        $stmt = $this->db->query(
            "SELECT c.id_com, c.qty, c.date_com,
                    u.nom AS user_nom, u.email AS user_email,
                    j.titre AS jeu_titre, j.prix AS jeu_prix,
                    (c.qty * j.prix) AS total_ligne
             FROM commandes c
             JOIN utilisateurs u ON u.id_user = c.id_user
             JOIN jeux j ON j.id_jeu = c.id_jeu
             ORDER BY c.date_com DESC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Retourne les commandes d'un utilisateur spécifique.
     */
    public function getOrdersByUser(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT c.id_com, c.qty, c.date_com,
                    j.titre AS jeu_titre, j.prix AS jeu_prix, j.image_url,
                    (c.qty * j.prix) AS total_ligne
             FROM commandes c
             JOIN jeux j ON j.id_jeu = c.id_jeu
             WHERE c.id_user = ?
             ORDER BY c.date_com DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}