<?php

    require_once __DIR__ . '/../models/User.php';
    require_once __DIR__ . '/../models/Sale.php';
    require_once __DIR__ . '/../models/Motorcycle.php';

    class SaleController 
    {
        private User $userModel;
        private Sale $saleModel;
        private Motorcycle $motorcycleModel;

        public function __construct(PDO $pdo)
        {
            $this->userModel = new User($pdo);
            $this->saleModel = new Sale($pdo);
            $this->motorcycleModel = new Motorcycle($pdo);
        }

        public function index(): void
        {
            $filters = [
                'search' => trim($_GET['search'] ?? ''),
                'status' => $_GET['status'] ?? '',
                'sale_month' => $_GET['sale_month'] ?? date('Y-m'),
            ];

            $sales = $this->saleModel->findAll($filters);

            $stats = $this->saleModel->getStats([
                'search' => $filters['search'],
                'sale_month' => $filters['sale_month'],
            ]);

            require __DIR__ . '/../views/sales/index.php';
        }

        public function create(): void
        {
            $sellers = $this->userModel->findAllByRole('seller');
            $motorcycles = $this->motorcycleModel->findAllActive();

            require __DIR__ . '/../views/sales/create.php';
        }

        public function store(): void
        {
            $amountInput = $_POST['amount'] ?? '';

            if (!is_numeric($amountInput) || (float) $amountInput <= 0) {
                $_SESSION['error_message'] = 'Informe um valor de venda válido.';

                $_SESSION['old_input'] = [
                    'seller_id' => $_POST['seller_id'] ?? '',
                    'motorcycle_id' => $_POST['motorcycle_id'] ?? '',
                    'customer_name' => $_POst['customer_name'] ?? '',
                    'amount' => $_POST['amount'] ?? '',
                    'status' => $_POST['status'] ?? '',
                    'sale_date' => $_POST['sale_date'] ?? '',
                ];

                header('Location: ?page=sale_create');
                exit;
            }

            $sellerId = (int) ($_POST['seller_id'] ?? 0);
            $customerName = trim($_POST['customer_name'] ?? '');
            $amount = (float) $amountInput;
            $status = $_POST['status'] ?? 'open';
            $saleDate = $_POST['sale_date'] ?? date('Y-m-d');
            $createdBy = (int) ($_SESSION['user_id'] ?? 0);
            $motorcycleId = (int) ($_POST['motorcycle_id'] ?? 0);

            $this->saleModel->create([
                'seller_id' => $sellerId,
                'customer_name' => $customerName,
                'amount' => $amount,
                'status' => $status,
                'sale_date' => $saleDate,
                'created_by' => $createdBy,
                'motorcycle_id' => $motorcycleId,
            ]);

            header('Location: ?page=sales');
            exit;
        }

        public function edit(): void
        {
            $id = (int) ($_GET['id'] ?? 0);
            $sale = $this->saleModel->findById($id);

            if (!$sale) {
                http_response_code(404);
                exit('Venda não encontrada.');
            }

            $sellers = $this->userModel->findAllByRole('seller');
            $motorcycles = $this->motorcycleModel->findAll();

            require __DIR__ . '/../views/sales/edit.php';
        }

        public function update(): void
        {
            $amountInput = $_POST['amount'] ?? '';

            if (!is_numeric($amountInput) || (float) $amountInput <= 0) {
                http_response_code(422);
                exit('O valor da venda é inválido.');
            }

            $sellerId = (int) ($_POST['seller_id'] ?? 0);
            $customerName = trim($_POST['customer_name'] ?? '');
            $amount = (float) $amountInput;
            $status = $_POST['status'] ?? 'open';
            $saleDate = $_POST['sale_date'] ?? date('Y-m-d');
            $createdBy = (int) ($_SESSION['user_id'] ?? 0);
            $motorcycleId = (int) ($_POST['motorcycle_id'] ?? 0);

            $id = (int) ($_POST['id'] ?? 0);

            $this->saleModel->update($id, [
                'seller_id' => $sellerId,
                'customer_name' => $customerName,
                'amount' => $amount,
                'status' => $status,
                'sale_date' => $saleDate,
                'created_by' => $createdBy,
                'motorcycle_id' => $motorcycleId,
            ]);

            header('Location: ?page=sales');
            exit;
        }
    }

?>
