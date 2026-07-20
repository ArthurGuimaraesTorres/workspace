<?php

    require_once __DIR__ . '/../models/User.php';

    class AdminController
    {
        private User $userModel;

        public function __construct(PDO $pdo)
        {
            $this->userModel = new User($pdo);
        }

        public function users(): void
        {
            $filters = [
                'search' => trim($_GET['search'] ?? ''),
                'role' => $_GET['role'] ?? '',
            ];

            $users = $this->userModel->findAllForAdmin($filters);

            require __DIR__ . '/../views/admin/users.php';
        }
        
        public function showCreateUsers()
        {
            require __DIR__ . '/../views/admin/create_users.php';
        }

        public function createUsers(): void
        {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $role = $_POST['role'] ?? 'user';
            $password = $_POST['password'] ?? '';

            if ($this->userModel->createForAdmin($name, $email, $role, $password)) {
                $_SESSION['success_message'] = 'Usuário criado com sucesso.';

                header('Location: ?page=admin_users');
                exit;
            } else {
                $_SESSION['error_message'] = 'Não foi possível criar o usuário.';

                header('Location: ?page=admin_create_users');
                exit;
            }
        }

        public function showUpdateUsers(): void
        {
            $id = (int) ($_GET['id'] ?? 0);

            $user = $this->userModel->findById($id);

            if (!$user) {
                $_SESSION['error_message'] = 'Usuário não encontrado.';

                header('Location: ?page=admin_users');
                exit;
            }

            require __DIR__ . '/../views/admin/update_users.php';
        }

        public function updateUsers(): void
        {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = $_POST['role'] ?? 'user';
            $password = $_POST['password'] ?? '';

            $updated = $this->userModel->update($id, $name, $email, $role);

            if ($updated && !empty($password)) {
                $this->userModel->updatePassword($id, $password);
            }

            $_SESSION[$updated ? 'success_message' : 'error_message'] = $updated
                ? 'Usuário atualizado com sucesso.'
                : 'Não foi possível atualizar o usuário.';

            header('Location: ?page=admin_users');
            exit;
        }
    }

?>
