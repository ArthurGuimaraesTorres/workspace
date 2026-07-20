<?php
    $oldInput = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']);
    require __DIR__ . '/../layouts/header.php';
?>

<div class="container mt-4">
    <h1 class="h3 mb-4">Criar Modelo</h1>

    <form action="?page=motorcycle_store" method="POST">
        <div class="mb-3">
            <label for="brand" class="form_label">Marca</label>
            <select name="brand" id="brand" class="form-select" required>
                <option value="">Selecione</option>
                <option value="honda" <?= ($oldInput['brand'] ?? '') === 'honda' ? 'selected' : '' ?>>Honda</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Modelo</label>
            <input type="text" name="name" id="name" class="form-control"
                value="<?= htmlspecialchars($oldInput['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Insira o nome do modelo de moto" required>
        </div>

        <div class="mb-3">
            <label for="code" class="form-label">Código</label>
            <input type="text" name="code" id="code" class="form-control"
                value="<?= htmlspecialchars($oldInput['code'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Insira um código interno para o modelo" required>
        </div>

        <div class="mb-3">
            <label for="model_year" class="form-label">Ano do Modelo</label>

            <select
                name="model_year"
                id="model_year"
                class="form-select"
                required
            >
                <option value="">Selecione o ano</option>

                <?php
                $maximumYear = (int) date('Y') + 1;

                for ($year = $maximumYear; $year >= 2000; $year--):
                ?>
                    <option value="<?= $year ?>"
                        <?= (int) ($oldInput['model_year'] ?? 0) === $year ? 'selected' : '' ?>>
                        <?= $year ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="mb-4">
            <label for="default_price_display" class="form-label">Valor Padrão</label>

            <input 
                type="text" 
                id="default_price_display" 
                class="form-control" 
                inputmode="numeric"
                placeholder="R$0,00" 
                data-currency-input 
                data-target="#default_price" 
                required
            >

            <input 
                type="hidden" 
                name="default_price" 
                id="default_price"
                value="<?= htmlspecialchars($oldInput['default_price'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <button type="submit" class="btn btn-primary">Salvar Modelo</button>
        <a href="?page=motorcycles" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
