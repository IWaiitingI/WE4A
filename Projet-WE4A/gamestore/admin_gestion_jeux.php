<?php
session_start();
require_once __DIR__ . '/app/controllers/AdminController.php';
$ctrl = new AdminController();
if (isset($_GET['delete_id'])) {
    $ctrl->deleteGame();
} else {
    $ctrl->listGames();
}
