<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <form 
        action="?page=sale_import_preview" 
        method="POST" 
        enctype="multipart/form-data"
        class="mt-5"
    >
        <div class="mb-3">
            <label for="csv_file" class="form-label">Arquivo CSV</label>

            <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv,text/csv" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Validar arquivo
        </button>

        <a href="?page=sales" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>