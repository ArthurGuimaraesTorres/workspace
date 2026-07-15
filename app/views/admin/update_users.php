<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mt-5">
    <h2>Editar Usuário</h2>

    <form action="?page=admin_update_user_submit" method="POST">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input type="text" class="form-control" id="name" name="name"
                value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">E-mail</label>
            <input type="text" class="form-control" id="email" name="email"
                value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Perfil</label>
            <select name="role" id="role" class="form-select">
                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Usuário</option>
                <option value="seller" <?= $user['role'] === 'seller' ? 'selected' : '' ?>>Vendedor</option>
                <option value="manager" <?= $user['role'] === 'manager' ? 'selected' : '' ?>>Gerente</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nova senha</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="text-muted">Deixe em branco para manter a senha atual.</small>
        </div>

        <button type="submit" class="btn btn-primary">Salvar alterações</button>
        <a href="?page=admin_users" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>