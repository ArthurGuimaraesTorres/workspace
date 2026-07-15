<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-5">
    <h2>Criar Usuário</h2>
    <form action="?page=admin_create_user_submit" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Nome*</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-mail*</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Perfil*</label> 
            <select name="role" id="role" class="form-select" required>
                <option value="user">Usuário</option>
                <option value="seller">Vendedor</option>
                <option value="manager">Gerente</option>
                <option value="admin">Administrador</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Senha*</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Criar</button>
        <a href="?page=admin_users" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>