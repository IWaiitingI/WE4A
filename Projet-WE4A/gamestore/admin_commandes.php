<?php
session_start();
require_once __DIR__ . '/app/controllers/AdminController.php';
(new AdminController())->listOrders();
