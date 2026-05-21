<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/GameModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/PlatformModel.php';
require_once __DIR__ . '/../models/OrderModel.php';

class AdminController extends Controller {

    private GameModel     $gameModel;
    private CategoryModel $categoryModel;
    private PlatformModel $platformModel;

    public function __construct() {
        $this->gameModel     = new GameModel();
        $this->categoryModel = new CategoryModel();
        $this->platformModel = new PlatformModel();
    }

    /**
     * Tableau de bord admin.
     */
    public function dashboard(): void {
        $this->requireAdmin();
        $this->render('layouts/main', ['content' => 'admin/dashboard']);
    }

    /**
     * Liste des jeux (admin).
     */
    public function listGames(): void {
        $this->requireAdmin();
        $jeux = $this->gameModel->getAllForAdmin();
        $msg  = $_GET['msg'] ?? null;

        $this->render('layouts/main', [
            'content' => 'admin/list_games',
            'jeux'    => $jeux,
            'msg'     => $msg,
        ]);
    }

    /**
     * Formulaire ajout + traitement.
     */
    public function addGame(): void {
        $this->requireAdmin();
        $categories = $this->categoryModel->getAll();
        $plateformes = $this->platformModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gameModel->create([
                'titre'       => $_POST['titre'],
                'description' => $_POST['description'],
                'prix'        => $_POST['prix'],
                'stock'       => $_POST['stock'],
                'image_url'   => $_POST['image_url'],
                'nouveau'     => isset($_POST['nouveau']) ? 1 : 0,
                'categories'  => $_POST['categories'] ?? [],
                'plateformes' => $_POST['plateformes'] ?? [],
            ]);
            $this->redirect('admin_gestion_jeux.php?msg=added');
        }

        $this->render('layouts/main', [
            'content'     => 'admin/add_game',
            'categories'  => $categories,
            'plateformes' => $plateformes,
        ]);
    }

    /**
     * Formulaire modification + traitement.
     */
    public function editGame(): void {
        $this->requireAdmin();

        if (!isset($_GET['id'])) {
            $this->redirect('admin_gestion_jeux.php');
        }

        $id          = (int)$_GET['id'];
        $jeu         = $this->gameModel->getById($id);
        $categories  = $this->categoryModel->getAll();
        $plateformes = $this->platformModel->getAll();
        $currentCats = $this->categoryModel->getAll(); // filtrés après
        $currentCatsIds  = $this->db_getCurrent('categories_jeux', 'id_categorie', 'id_jeu', $id);
        $currentPlatsIds = $this->db_getCurrent('dispos_platforme', 'id_plateforme', 'id_jeux', $id);

        if (!$jeu) {
            $this->redirect('admin_gestion_jeux.php');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gameModel->update($id, [
                'titre'       => $_POST['titre'],
                'description' => $_POST['description'],
                'prix'        => $_POST['prix'],
                'ancien_prix' => $_POST['ancien_prix'] ?? null,
                'stock'       => $_POST['stock'],
                'image_url'   => $_POST['image_url'],
                'nouveau'     => isset($_POST['nouveau']) ? 1 : 0,
                'categories'  => $_POST['categories'] ?? [],
                'plateformes' => $_POST['plateformes'] ?? [],
            ]);
            $this->redirect('admin_gestion_jeux.php?msg=updated');
        }

        $this->render('layouts/main', [
            'content'         => 'admin/edit_game',
            'jeu'             => $jeu,
            'categories'      => $categories,
            'plateformes'     => $plateformes,
            'currentCatsIds'  => $currentCatsIds,
            'currentPlatsIds' => $currentPlatsIds,
        ]);
    }

    /**
     * Historique de toutes les commandes (admin).
     */
    public function listOrders(): void {
        $this->requireAdmin();
        $orderModel = new OrderModel();
        $commandes  = $orderModel->getAllOrders();

        $this->render('layouts/main', [
            'content'   => 'admin/orders',
            'commandes' => $commandes,
        ]);
    }

    /**
     * Suppression d'un jeu.
     */
    public function deleteGame(): void {
        $this->requireAdmin();
        if (isset($_GET['delete_id'])) {
            $this->gameModel->delete((int)$_GET['delete_id']);
            $this->redirect('admin_gestion_jeux.php?msg=deleted');
        }
        $this->redirect('admin_gestion_jeux.php');
    }

    /**
     * Helper pour récupérer les IDs courants d'une relation.
     */
    private function db_getCurrent(string $table, string $col, string $fk, int $id): array {
        require_once __DIR__ . '/../../core/Database.php';
        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT $col FROM $table WHERE $fk = ?");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
