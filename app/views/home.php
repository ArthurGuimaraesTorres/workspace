<?php require __DIR__ . '/layouts/header.php' ?>

<main class="container py-4">
    <section class="text-center py-5">
        <h1 class="fw-bold mb-3">Workspace da GTs.</h1>

        <p class="lead text-muted mx-auto" style="max-width: 720px;">
            Centralize suas operações em um só lugar.
        </p>
    </section>

    <a href="?page=sales" class="card module-card text-decoration-none h-100 mb-4">
        <div class="card-body">
            <div class="module-icon mb-3">
                <i class="bi bi-graph-up-arrow"></i>
            </div>

            <h2 class="h5 text-dark">Comercial</h2>

            <p class="text-muted mb-0">
                Gerencie vendas, vendedores e resultados comerciais.
            </p>
        </div>
    </a>

    <a href="?page=motorcycles" class="card module-card text-decoration-none h-100">
        <div class="card-body">
            <div class="module-icon mb-3">
                <i class="bi bi-speedometer"></i>
            </div>

            <h2 class="h5 text-dark">Modelos de Moto</h2>

            <p class="text-muted mb-0">
                Gerencie seus modelos de moto.
            </p>
        </div>
    </a>
</main>

<?php require __DIR__ . '/layouts/footer.php' ?>