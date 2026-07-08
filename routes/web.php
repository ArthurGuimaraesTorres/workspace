<?php

    require_once __DIR__ . '/../app/controllers/AuthController.php';
    require_once __DIR__ . '/../app/controllers/AdminController.php';

    $authController = new AuthController($pdo);
    $adminController = new AdminController($pdo);

    $page = $_GET['page'] ?? 'home';

    switch ($page) {
        case 'login':
            $authController->showLogin();
            break;

        case 'login_submit':
            $authController->login();
            break;

        case 'register':
            $authController->showRegister();
            break;

        case 'register_submit':
            $authController->register();
            break;

        case 'logout':
            $authController->logout();
            break;

        case 'home':
            require __DIR__ . '/../app/views/home.php';
            break;

        case 'dashboard':
            //DashboardController->index();
            break;

        case 'vendedores':
            //VendedorController->index();
            break;

        case 'vendedor_create':
            //VendedorController->create();
            break;

        case 'vendas':
            //VendaController->index();
            break;

        case 'venda_create':
            //VendaController->create();
            break;

        case 'admin_users':
            $authController->requireRole(['admin']);
            $adminController->users();
            break;

        case 'admin_create_users':
            $authController->requireRole(['admin']);
            $adminController->showCreateUsers();
            break;

        case 'admin_create_user_submit':
            $authController->requireRole(['admin']);
            $adminController->createUsers();
            break;

        case 'admin_update_user':
            $authController->requireRole(['admin']);
            $adminController->showUpdateUsers();
            break;

        case 'admin_update_user_submit':
            $authController->requireRole(['admin']);
            $adminController->updateUsers();
            break;

        default:
            echo 'Página não encontrada.';
    }

?>