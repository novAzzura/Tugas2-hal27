<?php
require_once 'controllers/ProductController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/AuthController.php';

$productController = new ProductController();
$userController = new UserController();

$action = isset($_GET['action']) ? $_GET['action'] : 'home';
$id = isset($_GET['id']) ? $_GET['id'] : null;

switch ($action) {
    case 'home':
        include 'views/home.php';
        break;
    case 'index':
        $productController->index();
        break;
    case 'create':
        $productController->create();
        break;
    case 'store':
        $productController->store();
        break;
    case 'edit':
        $productController->edit($id);
        break;
    case 'update':
        $productController->update($id);
        break;
    case 'delete':
        $productController->delete($id);
        break;
    case 'user_index':
        $userController->index();
        break;
    case 'user_create':
        $userController->create();
        break;
    case 'user_store':
        $userController->store();
        break;
    case 'user_edit':
        $userController->edit($id);
        break;
    case 'user_update':
        $userController->update($id);
        break;
    case 'user_delete':
        $userController->delete($id);
        break;
    case 'login':
        $userController->login();
        break;
    case 'login_process':
        $userController->login_process();
        break;
    case 'logout':
        $userController->logout();
        break;
    default:
        include 'views/home.php';
        break;
}
