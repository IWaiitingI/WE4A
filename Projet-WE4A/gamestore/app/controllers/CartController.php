<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/OrderModel.php';

class CartController extends Controller {

    /**
     * Page panier (le panier est géré côté client en localStorage).
     */
    public function index(): void {
        $this->render('layouts/main', ['content' => 'cart/index']);
    }

    /**
     * Historique des commandes de l'utilisateur connecté.
     */
    public function myOrders(): void {
        $this->requireAuth();
        $orderModel = new OrderModel();
        $commandes  = $orderModel->getOrdersByUser((int)$_SESSION['user_id']);

        $this->render('layouts/main', [
            'content'   => 'cart/my_orders',
            'commandes' => $commandes,
        ]);
    }

    /**
     * Point d'entrée AJAX POST : valide et enregistre la commande.
     * Attend un JSON { "cart": [ { id, title, quantity, price, stock }, … ] }
     * Répond en JSON { success, error? }
     */
    public function checkout(): void {
        header('Content-Type: application/json');

        // Utilisateur connecté ?
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Vous devez être connecté pour commander.']);
            exit;
        }

        // Lecture du body JSON
        $body = file_get_contents('php://input');
        $data = json_decode($body, true);

        if (empty($data['cart']) || !is_array($data['cart'])) {
            echo json_encode(['success' => false, 'error' => 'Panier vide ou invalide.']);
            exit;
        }

        // Validation légère de chaque item
        foreach ($data['cart'] as $item) {
            if (empty($item['id']) || empty($item['quantity']) || (int)$item['quantity'] < 1) {
                echo json_encode(['success' => false, 'error' => 'Données du panier invalides.']);
                exit;
            }
        }

        $orderModel = new OrderModel();
        $result     = $orderModel->createFromCart($data['cart'], (int)$_SESSION['user_id']);

        echo json_encode($result);
        exit;
    }
}