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
                http_response_code(422);
                exit('O ano do modelo é inválido');
            }

            $defaultPrice = $_POST['default_price'] ?? '';

            if (!is_numeric($defaultPrice) || (float) $defaultPrice <= 0) {
                http_response_code(422);
                exit('O valor padrão é inválido.');
            }

            $this->motorcycleModel->create([
                'brand' => $brand,
                'name' => $name,
                'code' => $code,
                'model_year' => $modelYear,
                'default_price' => $defaultPrice,
            ]);

            header('Location: ?page=motorcycles');
            exit;
        }

        public function edit(): void
        {
            $id = (int) ($_GET['id'] ?? 0);
            $motorcycle = $this->motorcycleModel->findById($id);

            if (!$motorcycle) {
                http_response_code(404);
                exit('Modelo não encontrado.');
            }

            require __DIR__ . '/../views/motorcycles/edit.php';
        }

        public function update(): void
        {
            $id = (int) ($_POST['id'] ?? 0);

            $data = [
                'brand' => trim($_POST['brand'] ?? ''),
                'name' => trim($_POST['name'] ?? ''),
                'code' => trim($_POST['code'] ?? ''),
                'model_year' => (int) ($_POST['model_year'] ?? 0),
                'default_price' => $_POST['default_price'] ?? '',
            ];

            $this->motorcycleModel->update($id, $data);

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
                http_response_code(422);
                exit('Dados inválidos.');
            }

            $motorcycle = $this->motorcycleModel->findById($id);

            if (!$motorcycle) {
                http_response_code(404);
                exit('Modelo não encontrado.');
            }

            $this->motorcycleModel->updateActive($id, $active);

            header('Location: ?page=motorcycles');
            exit;
        }
    }

?>