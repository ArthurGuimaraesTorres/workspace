<?php 

    $currentPage = $_GET['page'] ?? 'home'; 
    
    $roleLabels = [
        'user' => 'Usuário',
        'admin' => 'Administrador',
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
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="d-flex flex-column min-vh-100">
    <?php if (empty($hideNavbar)): ?>
    <nav class="navbar navbar-expand-lg navbar-color">
        <button class="btn btn-outline-light me-3" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#menuLateral">
            <i class="bi bi-list fs-4"></i>
        </button>

        <a class="navbar-brand" href="?page=home">GTs. | Workspace</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <button class="btn nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-person-circle fs-4"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu">
                            <li>
                                <div class="dropdown-item-text user-dropdown-header">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-circle fs-3 text-primary"></i>

                                        <div>
                                            <strong class="d-block user-dropdown-name"><?= htmlspecialchars($_SESSION["name"] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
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
                                <a class="dropdown-item" href="?page=profile">
                                    <i class="bi bi-person me-2"></i>
                                    Perfil
                                </a>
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