<?php
session_start();
require_once __DIR__ . '/app/controllers/CartController.php';
(new CartController())->myOrders();
