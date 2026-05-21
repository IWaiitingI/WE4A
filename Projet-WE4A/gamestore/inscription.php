<?php
session_start();
require_once __DIR__ . '/app/controllers/AuthController.php';
(new AuthController())->register();
