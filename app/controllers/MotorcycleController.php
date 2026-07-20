<?php

    class MotorcycleController
    {
        private Motorcycle $motorcycleModel;

         public function __construct(PDO $pdo)
        {
            $this->motorcycleModel = new Motorcycle($pdo);
        }

        public function index(): void
        {
            $filters = [
                'search' => trim($_GET['search'] ?? ''),
            ];

            $motorcycles = $this->motorcycleModel->findAll($filters);

            require __DIR__ . '/../views/motorcycles/index.php';
        }

        public function create(): void
        {
            $motorcycles = $this->motorcycleModel->findAllActive();

            require __DIR__ . '/../views/motorcycles/create.php';
        }

        public function store(): void
        {
            $brand = trim($_POST['brand'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $code = trim($_POST['code'] ?? '');
            $defaultPrice = $_POST['default_price'] ?? '';

            $_SESSION['old_input'] = [
                'brand' => $brand,
                'name' => $name,
                'code' => $code,
                'model_year' => $_POST['model_year'] ?? '',
                'default_price' => $defaultPrice,
            ];

            $modelYear = filter_var(
                $_POST['model_year'] ?? null,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 2000,
                        'max_range' => (int) date('Y') + 1,
                    ],
                ]
            );

            if ($modelYear === false) {
                $_SESSION['error_message'] = 'Informe um ano de modelo válido.';

                header('Location: ?page=motorcycle_create');
                exit;
            }

            if (!is_numeric($defaultPrice) || (float) $defaultPrice <= 0) {
                $_SESSION['error_message'] = 'Informe um valor padrão válido.';

                header('Location: ?page=motorcycle_create');
                exit;
            }

            $created = $this->motorcycleModel->create([
                'brand' => $brand,
                'name' => $name,
                'code' => $code,
                'model_year' => $modelYear,
                'default_price' => $defaultPrice,
            ]);

            unset($_SESSION['old_input']);
            $_SESSION[$created ? 'success_message' : 'error_message'] = $created
                ? 'Modelo de moto cadastrado com sucesso.'
                : 'Não foi possível cadastrar o modelo de moto.';

            header('Location: ?page=motorcycles');
            exit;
        }

        public function edit(): void
        {
            $id = (int) ($_GET['id'] ?? 0);
            $motorcycle = $this->motorcycleModel->findById($id);

            if (!$motorcycle) {
                $_SESSION['error_message'] = 'Modelo de moto não encontrado.';

                header('Location: ?page=motorcycles');
                exit;
            }

            require __DIR__ . '/../views/motorcycles/edit.php';
        }

        public function update(): void
        {
            $id = (int) ($_POST['id'] ?? 0);
            $motorcycle = $this->motorcycleModel->findById($id);

            if (!$motorcycle) {
                $_SESSION['error_message'] = 'Modelo de moto não encontrado.';

                header('Location: ?page=motorcycles');
                exit;
            }

            $data = [
                'brand' => trim($_POST['brand'] ?? ''),
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'model_year' => (int) ($_POST['model_year'] ?? 0),
                'default_price' => $_POST['default_price'] ?? '',
                'active' => (int) $motorcycle['active'],
            ];

            if (
                $data['model_year'] < 2000
                || $data['model_year'] > (int) date('Y') + 1
                || !is_numeric($data['default_price'])
                || (float) $data['default_price'] <= 0
            ) {
                $_SESSION['error_message'] = 'Revise o ano e o valor padrão informados.';

                header('Location: ?page=motorcycle_edit&id=' . $id);
                exit;
            }

            $updated = $this->motorcycleModel->update($id, $data);

            $_SESSION[$updated ? 'success_message' : 'error_message'] = $updated
                ? 'Modelo de moto atualizado com sucesso.'
                : 'Não foi possível atualizar o modelo de moto.';

            header('Location: ?page=motorcycles');
            exit;
        }

        public function updateActive(): void
        {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                exit('Método não permitido.');
            }

            $id = (int) ($_POST['id'] ?? 0);
            $active = (int) ($_POST['active'] ?? -1);

            if ($id <= 0 || !in_array($active, [0, 1], true)) {
                $_SESSION['error_message'] = 'Não foi possível alterar o status do modelo.';

                header('Location: ?page=motorcycles');
                exit;
            }

            $motorcycle = $this->motorcycleModel->findById($id);

            if (!$motorcycle) {
                $_SESSION['error_message'] = 'Modelo de moto não encontrado.';

                header('Location: ?page=motorcycles');
                exit;
            }

            $updated = $this->motorcycleModel->updateActive($id, $active);

            $_SESSION[$updated ? 'success_message' : 'error_message'] = $updated
                ? ($active === 1 ? 'Modelo ativado com sucesso.' : 'Modelo desativado com sucesso.')
                : 'Não foi possível alterar o status do modelo.';

            header('Location: ?page=motorcycles');
            exit;
        }
    }

?>
