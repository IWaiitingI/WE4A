<?php

require_once __DIR__ . '/../../core/Model.php';

class CategoryModel extends Model {

    public function getAll(): array {
        return $this->db->query("SELECT id_cat, libelle FROM categories ORDER BY libelle ASC")->fetchAll();
    }
}
