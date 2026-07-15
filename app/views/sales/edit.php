<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-4">
    <h1 class="h3 mb-4">Editar Venda</h1>

    <form action="?page=sale_update" method="POST">
        <input type="hidden" name="id" value="<?= (int) $sale['id'] ?>">
        <div class="mb-3">
            <label for="seller_id" class="form_label">Vendedor</label>
            <select name="seller_id" id="seller_id" class="form-select" required>
                <option value="">Selecione</option>
                <?php foreach ($sellers as $seller): ?>
                <option 
                    value="<?= $seller['id'] ?>"
                    <?= (int) $sale['seller_id'] === (int) $seller['id']
                        ? 'selected'
                        : '' ?>
                >
                    <?= htmlspecialchars($seller['name'], ENT_QUOTES, 'UTF-8') ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="customer_name" class="form-label">Cliente</label>
            <input 
                type="text" 
                name="customer_name" 
                id="customer_name"
                value="<?= htmlspecialchars($sale['customer_name']) ?>" 
                class="form-control"
                placeholder="Insira o nome completo do cliente" 
                required>
        </div>

        <div class="mb-3">
            <label for="motorcycle_id" class="form-label">
                Modelo da moto
            </label>

            <select name="motorcycle_id" id="motorcycle_id" class="form-select" required>
                <option value="">Selecione um modelo</option>

                <?php foreach ($motorcycles as $model): ?>
                <option 
                    value="<?= (int) $model['id'] ?>"
                    data-default-price="<?= htmlspecialchars(
                        $model['default_price'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    <?= (int) $sale['motorcycle_id'] === (int) $model['id']
                    ? 'selected'
                    : '' ?>
                >
                    <?= htmlspecialchars(
                    $model['brand'] . ' - ' . $model['name'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="amount_display" class="form-label">Valor</label>

            <input type="text" id="amount_display" class="form-control" inputmode="numeric" autocomplete="off"
                placeholder="R$0,00" data-currency-input data-target="#amount" required>

            <input 
                type="hidden" 
                name="amount" 
                id="amount"
                value="<?= htmlspecialchars($sale['amount']) ?>">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="open"
                    <?= $sale['status'] === 'open' ? 'selected' : '' ?>>
                    Aberta
                </option>
                <option value="negotiation"
                    <?= $sale['status'] === 'negotiation' ? 'selected' : '' ?>>
                    Em negociação
                </option>
                <option value="closed"
                    <?= $sale['status'] === 'closed' ? 'selected' : '' ?>>
                    Fechada
                </option>
                <option value="lost"
                    <?= $sale['status'] === 'lost' ? 'selected' : '' ?>>
                    Perdida
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label for="sale_date" class="form-label">Data da venda</label>
            <input 
                type="date" 
                name="sale_date" 
                id="sale_date" 
                class="form-control" 
                value="<?= htmlspecialchars($sale['sale_date']) ?>"
                required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar venda</button>
        <a href="?page=sales" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>