<?php
session_start();
require_once 'controllers/AuthController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'home';

if (!in_array($action, ['login', 'login_process'])) {
    AuthController::check();
}
require_once 'routes.php';
