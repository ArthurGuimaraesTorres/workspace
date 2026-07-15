<?php

    class Sale
    {
        public function __construct(private PDO $pdo)
        {
        }

        public function findAll(array $filters = []): array
        {
            $sql = "
                SELECT
                    sales.id,
                    sales.customer_name,
                    sales.amount,
                    sales.status,
                    sales.sale_date,
                    sales.created_at,
                    users.name AS seller_name,
                    motorcycles.name AS motorcycle_name,
                    motorcycles.brand AS motorcycle_brand,
                    motorcycles.model_year
                FROM sales
                INNER JOIN users ON users.id = sales.seller_id
                LEFT JOIN motorcycles
                    ON motorcycles.id = sales.motorcycle_id
                WHERE 1=1
            ";

            $params = [];

            if (!empty($filters['search'])) {
                $sql .= " AND (users.name LIKE :search OR sales.customer_name LIKE :search)";
                $params[':search'] = '%' . $filters['search'] . '%';
            }

            if (!empty($filters['status'])) {
                $sql .= " AND sales.status = :status";
                $params[':status'] = $filters['status'];
            }

            if (
                !empty($filters['sale_month']) 
                && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $filters['sale_month'])
            ) {
                $startDate = $filters['sale_month'] . '-01';

                $endDate = (new DateTimeImmutable($startDate))
                    ->modify('+1 month')
                    ->format('Y-m-d');

                $sql .= "
                    AND sales.sale_date >= :start_date
                    AND sales.sale_date < :end_date
                ";

                $params[':start_date'] = $startDate;
                $params[':end_date'] = $endDate;
            }

            $sql .= " ORDER BY sales.sale_date DESC, sales.id DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        public function findById(int $id): array|false
        {
            $stmt = $this->pdo->prepare("
                SELECT id, seller_id, motorcycle_id, customer_name, amount, status, sale_date
                FROM sales
                WHERE id = :id
                LIMIT 1
            ");

            $stmt->execute([':id' => $id]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getStats(array $filters = []): array
        {
            $sql = "
                SELECT
                    COUNT(*) AS total_sales,

                    COALESCE(SUM(
                        CASE WHEN sales.status = 'negotiation' THEN 1 ELSE 0 END
                    ), 0) AS negotiation_sales,

                    COALESCE(SUM(
                        CASE WHEN sales.status = 'closed' THEN 1 ELSE 0 END
                    ), 0) AS closed_sales,

                    COALESCE(SUM(
                        CASE WHEN sales.status = 'lost' THEN 1 ELSE 0 END
                    ), 0) AS lost_sales,

                    COALESCE(SUM(
                        CASE WHEN sales.status = 'closed' THEN sales.amount ELSE 0 END
                    ), 0) AS total_closed_amount

                FROM sales
                INNER JOIN users ON users.id = sales.seller_id
                WHERE 1=1
            ";

            $params = [];

            if (!empty($filters['search'])) {
                $sql .= "
                    AND (
                        users.name LIKE :search
                        OR sales.customer_name LIKE :search
                    )
                ";

                $params[':search'] = '%' . $filters['search'] . '%';
            }

            if (
                !empty($filters['sale_month'])
                && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $filters['sale_month'])
            ) {
                $startDate = $filters['sale_month'] . '-01';

                $endDate = (new DateTimeImmutable($startDate))
                    ->modify('+1 month')
                    ->format('Y-m-d');

                $sql .= "
                    AND sales.sale_date >= :stats_start_date
                    AND sales.sale_date < :stats_end_date
                ";

                $params[':stats_start_date'] = $startDate;
                $params[':stats_end_date'] = $endDate;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        }

        public function create(array $data): bool
        {
            $stmt = $this->pdo->prepare("
                INSERT INTO sales (
                    seller_id,
                    motorcycle_id, 
                    customer_name, 
                    amount, 
                    status, 
                    sale_date, 
                    created_by
                )
                VALUES (
                    :seller_id, 
                    :motorcycle_id,
                    :customer_name, 
                    :amount, 
                    :status, 
                    :sale_date, 
                    :created_by
                )
            ");

            return $stmt->execute([
                ':seller_id' => $data['seller_id'],
                ':customer_name' => $data['customer_name'],
                ':motorcycle_id' => $data['motorcycle_id'],
                ':amount' => $data['amount'],
                ':status' => $data['status'],
                ':sale_date' => $data['sale_date'],
                ':created_by' => $data['created_by'],
            ]);
        }

        public function update(int $id, array $data): bool
        {
            $stmt = $this->pdo->prepare("
                UPDATE sales
                SET
                    seller_id = :seller_id,
                    motorcycle_id = :motorcycle_id,
                    customer_name = :customer_name,
                    amount = :amount,
                    status = :status,
                    sale_date = :sale_date
                WHERE id = :id
            ");

            return $stmt->execute([
                ':id' => $id,
                ':seller_id' => $data['seller_id'],
                ':motorcycle_id' => $data['motorcycle_id'],
                ':customer_name' => $data['customer_name'],
                ':amount' => $data['amount'],
                ':status' => $data['status'],
                ':sale_date' => $data['sale_date'],
            ]);
        }
    }

?>