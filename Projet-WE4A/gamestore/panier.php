<?php
session_start();
require_once __DIR__ . '/app/controllers/CartController.php';

$ctrl = new CartController();

// Route POST /panier.php?action=checkout → enregistre la commande en AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'checkout') {
    $ctrl->checkout();
} else {
    $ctrl->index();
}