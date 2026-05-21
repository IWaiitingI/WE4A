<?php
session_start();
require_once __DIR__ . '/app/controllers/GameController.php';
(new GameController())->ajaxGames();
