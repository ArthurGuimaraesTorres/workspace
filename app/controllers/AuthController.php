<?php 

    require_once __DIR__ . '/../models/User.php';

    class AuthController
    {
        private User $userModel;

        public function __construct(PDO $pdo)
        {
            $this->userModel = new User($pdo);
        }

        public function login(): void
        {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header('Location: ?page=home');
                exit;
            } else {
                $_SESSION['error_message'] = 'E-mail ou senha inválidos.';
                $_SESSION['old_input'] = ['email' => $email];

                header('Location: ?page=login');
                exit;
            }
        }

        public function showLogin()
        {
            require __DIR__ . '/../views/auth/login.php';
        }

        public function register(): void
        {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->userModel->create($name, $email, $password)) {
                $_SESSION['success_message'] = 'Conta criada com sucesso. Faça login para continuar.';

                header('Location: ?page=login');
                exit;
            } else {
                $_SESSION['error_message'] = 'Não foi possível criar a conta.';
                $_SESSION['old_input'] = [
                    'name' => $name,
                    'email' => $email,
                ];

                header('Location: ?page=register');
                exit;
            }
        }

        public function showRegister()
        {
            require __DIR__ . '/../views/auth/register.php';
        }

        public function requireRole(array $roles): void
        {
            if (!isset($_SESSION['user_id'])) {
                header('Location: ?page=login');
                exit;
            }

            if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
                $_SESSION['error_message'] = 'Você não tem permissão para acessar essa página.';

                header('Location: ?page=home');
                exit;
            }
        }

        public function logout(): void
        {
            session_destroy();
            header('Location: ?page=login');
            exit;
        }
    }

?>
