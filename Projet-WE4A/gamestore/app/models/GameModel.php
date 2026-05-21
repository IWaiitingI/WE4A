<?php

require_once __DIR__ . '/../../core/Model.php';

class GameModel extends Model {

    /**
     * Récupère tous les jeux avec filtres optionnels.
     */
    public function getAll(array $filters = []): array {
        $platform = $filters['platform'] ?? null;
        $catId    = isset($filters['category']) ? (int)$filters['category'] : 0;
        $search   = isset($filters['search']) ? trim($filters['search']) : '';
        $sort     = $filters['sort'] ?? 'news';

        $sql = "SELECT j.*, GROUP_CONCAT(c.libelle SEPARATOR ', ') AS categories_noms
                FROM jeux j
                LEFT JOIN categories_jeux cj ON j.id_jeu = cj.id_jeu
                LEFT JOIN categories c ON cj.id_categorie = c.id_cat
                LEFT JOIN dispos_platforme pj ON j.id_jeu = pj.id_jeux
                LEFT JOIN plateforme p ON pj.id_plateforme = p.id_plateforme";

        $conditions = [];
        $params     = [];

        if ($platform === 'PC') {
            $conditions[] = "p.nom_plateforme = 'PC'";
        } elseif ($platform === 'Console') {
            $conditions[] = "p.nom_plateforme != 'PC'";
        }

        if ($catId > 0) {
            $conditions[] = "j.id_jeu IN (SELECT id_jeu FROM categories_jeux WHERE id_categorie = :cat_id)";
            $params[':cat_id'] = $catId;
        }

        if ($search !== '') {
            $conditions[] = "j.titre LIKE :search";
            $params[':search'] = '%' . $search . '%';
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " GROUP BY j.id_jeu";

        switch ($sort) {
            case 'price-asc':  $sql .= " ORDER BY j.prix ASC"; break;
            case 'price-desc': $sql .= " ORDER BY j.prix DESC"; break;
            default:           $sql .= " ORDER BY j.id_jeu DESC"; break;
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupère un jeu par son ID avec ses catégories.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT j.*, GROUP_CONCAT(c.libelle SEPARATOR ', ') AS categories_noms
             FROM jeux j
             LEFT JOIN categories_jeux cj ON j.id_jeu = cj.id_jeu
             LEFT JOIN categories c ON cj.id_categorie = c.id_cat
             WHERE j.id_jeu = ?
             GROUP BY j.id_jeu"
        );
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Récupère les plateformes d'un jeu.
     */
    public function getPlatforms(int $id): array {
        $stmt = $this->db->prepare(
            "SELECT p.nom_plateforme
             FROM plateforme p
             INNER JOIN dispos_platforme dp ON p.id_plateforme = dp.id_plateforme
             WHERE dp.id_jeux = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    /**
     * Récupère tous les jeux pour l'admin (avec catégories).
     */
    public function getAllForAdmin(): array {
        $sql = "SELECT j.*, GROUP_CONCAT(c.libelle SEPARATOR ', ') AS noms_categories
                FROM jeux j
                LEFT JOIN categories_jeux cj ON j.id_jeu = cj.id_jeu
                LEFT JOIN categories c ON cj.id_categorie = c.id_cat
                GROUP BY j.id_jeu
                ORDER BY j.id_jeu DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Crée un nouveau jeu.
     */
    public function create(array $data): int {
        $sql = "INSERT INTO jeux (titre, description, prix, stock, image_url, nouveau, note)
                VALUES (:titre, :description, :prix, :stock, :image_url, :nouveau, 0)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':titre'       => $data['titre'],
            ':description' => $data['description'],
            ':prix'        => $data['prix'],
            ':stock'       => $data['stock'],
            ':image_url'   => $data['image_url'],
            ':nouveau'     => $data['nouveau'],
        ]);
        $id = (int)$this->db->lastInsertId();
        $this->syncRelations($id, $data['categories'] ?? [], $data['plateformes'] ?? []);
        return $id;
    }

    /**
     * Met à jour un jeu existant.
     */
    public function update(int $id, array $data): void {
        $sql = "UPDATE jeux SET titre = :t, description = :d, prix = :p, ancien_prix = :ap,
                stock = :s, image_url = :img, nouveau = :n WHERE id_jeu = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':t'   => $data['titre'],
            ':d'   => $data['description'],
            ':p'   => $data['prix'],
            ':ap'  => !empty($data['ancien_prix']) ? $data['ancien_prix'] : null,
            ':s'   => $data['stock'],
            ':img' => $data['image_url'],
            ':n'   => $data['nouveau'],
            ':id'  => $id,
        ]);
        $this->syncRelations($id, $data['categories'] ?? [], $data['plateformes'] ?? []);
    }

    /**
     * Supprime un jeu et ses relations.
     */
    public function delete(int $id): void {
        $this->db->prepare("DELETE FROM categories_jeux WHERE id_jeu = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM dispos_platforme WHERE id_jeux = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM avis WHERE id_jeu = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM jeux WHERE id_jeu = ?")->execute([$id]);
    }

    /**
     * Synchronise catégories et plateformes d'un jeu.
     */
    private function syncRelations(int $id, array $cats, array $plats): void {
        $this->db->prepare("DELETE FROM categories_jeux WHERE id_jeu = ?")->execute([$id]);
        foreach ($cats as $catId) {
            $this->db->prepare("INSERT INTO categories_jeux (id_jeu, id_categorie) VALUES (?, ?)")
                ->execute([$id, $catId]);
        }

        $this->db->prepare("DELETE FROM dispos_platforme WHERE id_jeux = ?")->execute([$id]);
        foreach ($plats as $platId) {
            $this->db->prepare("INSERT INTO dispos_platforme (id_jeux, id_plateforme) VALUES (?, ?)")
                ->execute([$id, $platId]);
        }
    }
}
