<?php 
    
    require __DIR__ . '/../layouts/header.php'; 

    $cards = [
        [
            'label' => 'Total vendido',
            'value' => 'R$ ' . number_format(
                (float) ($stats['total_closed_amount'] ?? 0),
                2,
                ',',
                '.'
            ),
            'icon' => 'bi-currency-dollar',
            'class' => 'stat-success',
        ],
        [
            'label' => 'Vendas cadastradas',
            'value' => (int) ($stats['total_sales'] ?? 0),
            'icon' => 'bi-receipt',
            'class' => 'stat-primary',
        ],
        [
            'label' => 'Fechadas',
            'value' => (int) ($stats['closed_sales'] ?? 0),
            'icon' => 'bi-check-circle',
            'class' => 'stat-success',
        ],
        [
            'label' => 'Perdidas',
            'value' => (int) ($stats['lost_sales'] ?? 0),
            'icon' => 'bi-x-circle',
            'class' => 'stat-danger',
        ],
    ];
?>

<div class="container mt-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Painel de Vendas</h1>
            <p class="text-muted mb-0">Acompanhe os resultados da equipe comercial</p>
        </div>

        <div class="d-flex gap-2">
            <a href="?page=sale_create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Nova Venda
            </a>

            <a href="?page=sale_import" class="btn btn-outline-primary">
                <i class="bi bi-upload me-2"></i>
                Importar Venda
            </a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
        <?php foreach ($cards as $card): ?>
        <div class="col">
            <div class="card dashboard-stat-card <?= $card['class'] ?> h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <div class="text-muted small">
                            <?= htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>

                        <div class="h4 fw-bold mt-2 mb-0">
                            <?= htmlspecialchars((string) $card['value'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi <?= $card['icon'] ?>"></i>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold mb-3">
                <i class="bi bi-funnel me-2"></i>
                Filtros
            </h2>

            <form method="GET" action="index.php" class="row g-3 mb-4">
                <input type="hidden" name="page" value="sales">

                <div class="col-md-5">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search"
                        value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Nome do vendedor ou cliente">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status de Venda</label>
                    <select name="status" id="role" class="form-select">
                        <option value="">Todos</option>
                        <option value="open" <?= ($filters['status'] ?? '') === 'open' ? 'selected' : '' ?>>Aberto
                        </option>
                        <option value="negotiation"
                            <?= ($filters['status'] ?? '') === 'negotiation' ? 'selected' : '' ?>>
                            Em
                            Negociação</option>
                        <option value="closed" <?= ($filters['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Fechado
                        </option>
                        <option value="lost" <?= ($filters['status'] ?? '') === 'lost' ? 'selected' : '' ?>>Perdido
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="sale_month" class="form-label">Mês</label>

                    <input type="month" name="sale_month" id="sale_month" class="form-control"
                        value="<?= htmlspecialchars($filters['sale_month'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filtrar
                    </button>

                    <a href="?page=sales" class="btn btn-outline-secondary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <hr>

    <h2 class="h5 mb-3">Vendas do Mês</h2>

    <?php
        $statusMap = [
            'open' => ['label' => 'Aberta', 'class' => 'text-bg-primary'],
            'negotiation' => ['label' => 'Em negociação', 'class' => 'text-bg-warning'],
            'closed' => ['label' => 'Fechada', 'class' => 'text-bg-success'],
            'lost' => ['label' => 'Perdida', 'class' => 'text-bg-danger'],
        ];
    ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle app-table">
            <thead>
                <tr>
                    <th>Vendedor</th>
                    <th>Cliente</th>
                    <th>Modelo</th>
                    <th class="column-value">Valor de Venda</th>
                    <th>Vendida em</th>
                    <th class="column-status">Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sales)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Nenhuma venda encontrada com esses filtros.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($sales as $sale): ?>
                <?php
                    $statusInfo = $statusMap[$sale['status']]
                        ?? ['label' => $sale['status'], 'class' => 'text-bg-secondary'];
                    ?>

                <tr>
                    <td><?= htmlspecialchars($sale['seller_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($sale['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <strong>
                            <?= htmlspecialchars($sale['motorcycle_name'] ?? 'Modelo não informado', ENT_QUOTES, 'UTF-8') ?>

                            <?php if (!empty($sale['model_year'])): ?>
                            · <?= (int) $sale['model_year'] ?>
                            <?php endif; ?>
                        </strong>

                        <div class="small text-muted">
                            <?= htmlspecialchars($sale['motorcycle_brand'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </td>
                    <td class="column-value fw-semibold">
                        R$ <?= number_format((float) $sale['amount'], 2, ',', '.') ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($sale['sale_date'])) ?></td>
                    <td class="column-status">
                        <span class="badge rounded-pill <?= $statusInfo['class'] ?>">
                            <?= htmlspecialchars($statusInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </td>
                    <td class="column-actions">
                        <a href="?page=sale_edit&id=<?= (int) $sale['id'] ?>" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <a href="?page=sale_view" class="btn btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>