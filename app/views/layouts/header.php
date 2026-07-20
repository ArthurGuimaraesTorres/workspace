<?php 

    $currentPage = $_GET['page'] ?? 'home'; 

    $successMessage = $_SESSION['success_message'] ?? null;
    $errorMessage = $_SESSION['error_message'] ?? null;

    unset($_SESSION['success_message'], $_SESSION['error_message']);
    
    $roleLabels = [
        'user' => 'Usuário',
        'seller' => 'Vendedor',
        'manager' => 'Gerente',
        'admin' => 'Administrador',
    ];

    $statusLabels = [
    'open' => 'Aberta',
    'negotiation' => 'Em negociação',
    'closed' => 'Fechada',
    'lost' => 'Perdida',
    ];

    $statusClasses = [
        'open' => 'text-bg-primary',
        'negotiation' => 'text-bg-warning',
        'closed' => 'text-bg-success',
        'lost' => 'text-bg-danger',
    ];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GTs. | Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
    <?php if (empty($hideNavbar)): ?>
    <nav class="navbar navbar-expand-lg navbar-color">
        <div class="container-fluid px-3 px-md-4">
            <div class="d-flex align-items-center gap-3">
                <button class="btn menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral"
                    aria-label="Abrir menu">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <a class="navbar-brand fw-semibold mb-0" href="?page=home">
                    GTs. <span class="d-none d-sm-inline">| Workspace</span>
                </a>
            </div>

            <ul class="navbar-nav flex-row ms-auto">
                <li class="nav-item dropdown">
                    <button 
                        class="btn nav-link user-menu-toggle" 
                        type="button" 
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Abrir menu do usuário"    
                    >
                        <i class="bi bi-person-circle fs-4"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                        <li>
                            <div class="dropdown-item-text user-dropdown-header">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-3 text-primary"></i>

                                    <div>
                                        <strong
                                            class="d-block user-dropdown-name"><?= htmlspecialchars($_SESSION["name"] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <small class="d-block text-muted">
                                            <?= htmlspecialchars($roleLabels[$_SESSION['role']] ?? 'Sem perfil', ENT_QUOTES, 'UTF-8'); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item" href="?page=logout">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Sair
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="menuLateral">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <div class="mb-4">
                <h6 class="text-uppercase text-muted small fw-bold">Favoritos</h6>
            </div>

            <?php if (in_array($_SESSION['role'] ?? '', ['seller', 'manager', 'admin'], true)): ?>
            <div class="mb-4">
                <h6 class="text-uppercase text-muted small fw-bold">Comercial</h6>

                <a href="?page=sales"
                    class="btn w-100 text-start mb-2 <?= $currentPage === 'sales' ? 'btn-primary' : 'btn-light' ?>">
                    <i class="bi bi-cash-coin me-2"></i>
                    Vendas
                </a>

                <a href="?page=motorcycles"
                    class="btn w-100 text-start mb-2 <?= $currentPage === 'motorcycles' ? 'btn-primary' : 'btn-light' ?>">
                    <i class="bi bi-scooter me-2"></i>
                    Motos
                </a>
            </div>
            <?php endif; ?>

            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <div class="mb-4">
                <h6 class="text-uppercase text-muted small fw-bold">Administração</h6>

                <a href="?page=admin_dashboard"
                    class="btn w-100 text-start mb-2 <?= $currentPage === 'admin_dashboard' ? 'btn-primary' : 'btn-light' ?>">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Painel Administrativo
                </a>

                <a href="?page=admin_users"
                    class="btn w-100 text-start mb-2 <?= $currentPage === 'admin_users' ? 'btn-primary' : 'btn-light' ?>">
                    <i class="bi bi-people-fill me-2"></i>
                    Gerenciar Usuários
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($successMessage || $errorMessage): ?>
    <div class="container mt-3">
        <?php if ($successMessage): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
