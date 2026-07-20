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

            $_SESSION['old_input'] = [
                'seller_id' => $_POST['seller_id'] ?? '',
                'motorcycle_id' => $_POST['motorcycle_id'] ?? '',
                'customer_name' => $_POST['customer_name'] ?? '',
                'amount' => $amountInput,
                'status' => $_POST['status'] ?? 'open',
                'sale_date' => $_POST['sale_date'] ?? date('Y-m-d'),
            ];

            if (!is_numeric($amountInput) || (float) $amountInput <= 0) {
                $_SESSION['error_message'] = 'Informe um valor de venda válido.';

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

            $created = $this->saleModel->create([
                'seller_id' => $sellerId,
                'customer_name' => $customerName,
                'amount' => $amount,
                'status' => $status,
                'sale_date' => $saleDate,
                'created_by' => $createdBy,
                'motorcycle_id' => $motorcycleId,
            ]);

            unset($_SESSION['old_input']);
            $_SESSION[$created ? 'success_message' : 'error_message'] = $created
                ? 'Venda cadastrada com sucesso.'
                : 'Não foi possível cadastrar a venda.';

            header('Location: ?page=sales');
            exit;
        }

        public function edit(): void
        {
            $id = (int) ($_GET['id'] ?? 0);
            $sale = $this->saleModel->findById($id);

            if (!$sale) {
                $_SESSION['error_message'] = 'Venda não encontrada.';

                header('Location: ?page=sales');
                exit;
            }

            $sellers = $this->userModel->findAllByRole('seller');
            $motorcycles = $this->motorcycleModel->findAll();

            require __DIR__ . '/../views/sales/edit.php';
        }

        public function update(): void
        {
            $id = (int) ($_POST['id'] ?? 0);
            $amountInput = $_POST['amount'] ?? '';

            if (!is_numeric($amountInput) || (float) $amountInput <= 0) {
                $_SESSION['error_message'] = 'Informe um valor de venda válido.';

                header('Location: ?page=sale_edit&id=' . $id);
                exit;
            }

            $sellerId = (int) ($_POST['seller_id'] ?? 0);
            $customerName = trim($_POST['customer_name'] ?? '');
            $amount = (float) $amountInput;
            $status = $_POST['status'] ?? 'open';
            $saleDate = $_POST['sale_date'] ?? date('Y-m-d');
            $createdBy = (int) ($_SESSION['user_id'] ?? 0);
            $motorcycleId = (int) ($_POST['motorcycle_id'] ?? 0);

            $updated = $this->saleModel->update($id, [
                'seller_id' => $sellerId,
                'customer_name' => $customerName,
                'amount' => $amount,
                'status' => $status,
                'sale_date' => $saleDate,
                'created_by' => $createdBy,
                'motorcycle_id' => $motorcycleId,
            ]);

            $_SESSION[$updated ? 'success_message' : 'error_message'] = $updated
                ? 'Venda atualizada com sucesso.'
                : 'Não foi possível atualizar a venda.';

            header('Location: ?page=sales');
            exit;
        }

        public function showImport(): void
        {
            require __DIR__ . '/../views/sales/import.php';
        }

        public function previewImport()
        {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                header('Location: ?page=sale_import');
                exit;
            }

            $sellerMap = [];

            foreach ($this->userModel->findAllByRole('seller') as $seller) {
                $sellerMap[strtolowe(trim($seller['email']))] = (int) $seller['id'];
            }

            $motorcycleMap = [];

            foreach ($this->motorcycleModel->findAll() as $motorcycle) {
                $motorcycleMap[strtoupper(trim($motorcycle['code']))] = (int) $motorcycle['id'];
            }

            $file = $_FILES['csv_file'] ?? null;

            if (
                !$file
                || $file['error'] !== UPLOAD_ERR_OK
                || strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv'
                || $file['size'] > 2 * 1024 * 1024
            ) {
                $_SESSION['error_message'] = 'Envie um CSV válido de até 2 MB.';
                header('Location: ?page=sale_import');
                exit;
            }

            $handle = fopen($file['tmp_name'], 'r');

            if ($handle === false) {
                $_SESSION['error_message'] = 'Não foi possível ler o arquivo.';
                header('Location: ?page=sale_import');
                exit;
            }

            $header = fgetcsv($handle, 0, ';');
            $expectedHeader = [
                'sale_date',
                'customer_name',
                'seller_email',
                'motorcycle_code',
                'amount',
                'status',
            ];

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0] ?? '');
            $header = array_map('trim', $header ?: []);

            if ($header !== $expectedHeader) {
                fclose($handle);

                $_SESSION['error_message'] = 'As colunas do CSV estão incorretas.';
                header('Location: ?page=sale_import');
                exit;
            }

            $validRows = [];
            $errors = [];
            $lineNumber = 1;

            $allowedStatus = [
                'open',
                'negotiation',
                'closed',
                'lost',
            ];

            while (($row = fgetcsv($handle, 0, ';')) !== false) {
                $lineNumber++;

                if (count($row) !== count($expectedHeader)) {
                    $errors[] = "Linha {$lineNumber}: Quantidade de colunas inválida.";
                    continue;
                }

                $data = array_combine($expectedHeader, array_map('trim', $row));

                $sellerEmail = strtolower($data['seller_email']);
                $motorcycleCode = strtoupper($data['motorcycle_code']);
                $status = strtolower($data['status']);

                $date = DateTimeImmutable::createFromFormat('?Y-m-d', $data['sale_date']);
                $validDate = $date && $date->format('Y-m-d') === $data['sale_date'];

                if (!$validDate) {
                    $errors[] = "Linha {$lineNumber}: data inválida.";
                    continue;
                }

                if (!isset($sellerMap[$sellerEmail])) {
                    $errors[] = "Linha {$lineNumber}: vendedor não encontrado.";
                    continue;
                }

                if (!isset($motorcycleMap[$motorcycleCode])) {
                    $errors[] = "Linha {$lineNumber}: moto não encontrada.";
                    continue;
                }

                if (!in_array($status, $allowedStatus, true)) {
                    $errors[] = "Linha {$lineNumber}: status inválido.";
                    continue;
                }

                $amount = str_replace(['R$', ' '], '', $data['amount']);

                if (str_contains($amount, ',')) {
                    $amount = str_replace('.', '', $amount);
                    $amount = str_replace(',', '.', $amount);
                }

                if (!is_numeric($amount) || (float) $amount <=0) {
                    $errors[] = "Linha {$lineNumber}: valor inválido.";
                    continue;
                }

                $validRows[] = [
                    'seller_id' => $sellerMap[$sellerEmail],
                    'motorcycle_id' => $motorcycleMap[$motorcycleCode],
                    'customer_name' => $data['customer_name'],
                    'amount' => (float) $amount,
                    'status' => $status,
                    'sale_date' => $data['sale_date'],
                    'created_by' => (int) $_SESSION['user_id'],
                    'seller_email' => $sellerEmail,
                    'motorcycle_code' => $MotorcycleCode,
                ];
            }

            fclose($handle);

            $canImport = empty($errors) && !empty($validRows);

            if ($canImport) {
                $_SESSION['sale_import_rows'] = $validRows;
            } else {
                unset($_SESSION['sale_import_rows']);
            }

            require __DIR__ . '/../views/sales/import_preview.php';
        }
    }

?>
