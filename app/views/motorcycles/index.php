<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Modelos de Moto</h1>
            <p class="text-muted mb-0">Verifique os modelos de moto criados e crie novos</p>
        </div>

        <div class="d-flex gap-2">
            <a href="?page=motorcycle_create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Novo Modelo
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">
                <i class="bi bi-funnel me-2"></i>
                Filtros
            </h2>

            <form method="GET" action="index.php" class="row g-3 mb-4">
                <input type="hidden" name="page" value="motorcycles">

                <div class="col-md-5">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search"
                        value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Marca ou modelo da moto">
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filtrar
                    </button>

                    <a href="?page=motorcycles" class="btn btn-outline-secondary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <hr>

    <h2 class="h5 mb-3">Modelos de Moto</h2>

    <div class="table-responsive">
        <table class="table table-hover align-middle app-table">
            <thead>
                <tr>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th class="column-year">Ano do Modelo</th>
                    <th class="column-value">Valor de Venda</th>
                    <th class="column-status">Ativo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($motorcycles)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Nenhum modelo encontrado com esses filtros.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($motorcycles as $motorcycle): ?>
                <tr>
                    <td><?= htmlspecialchars($motorcycle['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($motorcycle['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="column-year"><?= htmlspecialchars($motorcycle['model_year']) ?></td>
                    <td class="column-value fw-semibold">
                        R$ <?= number_format((float) $motorcycle['default_price'], 2, ',', '.') ?>
                    </td>
                    <td class="column-status">
                        <form 
                            action="?page=motorcycle_update_active" 
                            method="POST" 
                            class="d-inline-block"
                        >
                            <input 
                                type="hidden" 
                                name="id" 
                                value="<?= (int) $motorcycle['id'] ?>"
                            >

                            <input 
                                type="hidden" 
                                name="active" 
                                value="<?= (int) $motorcycle['active'] ?>"
                            >

                            <div class="form-check form-switch m-0">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    role="switch"
                                    aria-label="Alterar status do modelo"
                                    <?= (int) $motorcycle['active'] === 1 ? 'checked' : '' ?> 
                                    onchange="
                                        this.form.elements['active'].value =
                                            this.checked ? '1' : '0';

                                        this.form.submit();
                                    "
                                >
                            </div>
                        </form>
                    </td>
                    <td class="column-actions">
                        <a href="?page=motorcycle_edit&id=<?= (int) $motorcycle['id'] ?>"
                            class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>