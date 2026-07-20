<?php

    require_once __DIR__ . '/../app/controllers/AuthController.php';
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    require_once __DIR__ . '/../app/controllers/SaleController.php';
    require_once __DIR__ . '/../app/controllers/MotorcycleController.php';

    $authController = new AuthController($pdo);
    $adminController = new AdminController($pdo);
    $saleController = new SaleController($pdo);
    $motorcycleController = new MotorcycleController($pdo);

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
            if (!isset($_SESSION['user_id'])) {
                header('Location: ?page=login');
                exit;
            }
            require __DIR__ . '/../app/views/home.php';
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

        case 'sales':
            $authController->requireRole(['admin']);
            $saleController->index();
            break;

        case 'sale_create':
            $authController->requireRole(['admin']);
            $saleController->create();
            break;

        case 'sale_import':
            $authController->requireRole(['admin']);
            $saleController->showImport();
            break;

        case 'sale_import_preview':
            $saleController->previewImport();
            break;

        case 'sale_import_confirm':
            $saleController->confirmImport();
            break;

        case 'sale_store':
            $authController->requireRole(['admin']);
            $saleController->store();
            break;
        
        case 'sale_edit':
            $saleController->edit();
            break;

        case 'sale_update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $_SESSION['error_message'] = 'Método não permitido.';

                header('Location: ?page=sales');
                exit;
            }

            $saleController->update();
            break;

        case 'motorcycles':
            $motorcycleController->index();
            break;

        case 'motorcycle_create':
            $motorcycleController->create();
            break;

        case 'motorcycle_store':
            $motorcycleController->store();
            break;

        case 'motorcycle_edit':
            $motorcycleController->edit();
            break;

        case 'motorcycle_update':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $_SESSION['error_message'] = 'Método não permitido.';

                header('Location: ?page=motorcycles');
                exit;
            }

            $motorcycleController->update();
            break;

        case 'motorcycle_update_active':
            $motorcycleController->updateActive();
            break;

        default:
            echo 'Página não encontrada.';
    }

?>