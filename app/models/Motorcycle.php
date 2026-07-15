<?php

    class Motorcycle
    {
        public function __construct(private PDO $pdo)
        {
        }

        public function findAll(array $filters = []): array
        {
            $sql = "
                SELECT
                    motorcycles.id,
                    motorcycles.code,
                    motorcycles.name,
                    motorcycles.brand,
                    motorcycles.model_year,
                    motorcycles.default_price,
                    motorcycles.active,
                    motorcycles.created_at
                FROM motorcycles
                WHERE 1=1
            ";

            $params = [];

            if (!empty($filters['search'])) {
                $sql .= " AND (motorcycles.name LIKE :search OR motorcycles.brand LIKE :search)";
                $params[':search'] = '%' . $filters['search'] . '%';
            }

            $sql .= " ORDER BY motorcycles.created_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        public function findAllActive(): array
        {
            $stmt = $this->pdo->query("
                SELECT id, code, name, brand, model_year, default_price
                FROM motorcycles
                WHERE active = 1
                ORDER BY brand, name, model_year DESC
            ");

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        public function findById(int $id): array|false
        {
            $stmt = $this->pdo->prepare("
                SELECT id, code, name, brand, model_year, default_price, active
                FROM motorcycles
                WHERE id = :id
                LIMIT 1
            ");

            $stmt->execute([':id' => $id]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function create(array $data): bool
        {
            $stmt = $this->pdo->prepare("
                INSERT INTO motorcycles (
                    code, 
                    name, 
                    brand, 
                    model_year,
                    default_price
                )
                VALUES (
                    :code, 
                    :name, 
                    :brand, 
                    :model_year,
                    :default_price
                )
            ");

            return $stmt->execute([
                ':code' => $data['code'],
                ':name' => $data['name'],
                ':brand' => $data['brand'],
                ':model_year' => $data['model_year'],
                ':default_price' => $data['default_price'],
            ]);
        }

        public function update(int $id, array $data): bool
        {
            $stmt = $this->pdo->prepare("
                UPDATE motorcycles
                SET
                    code = :code,
                    name = :name,
                    brand = :brand,
                    model_year = :model_year,
                    default_price = :default_price,
                WHERE id = :id
            ");

            return $stmt->execute([
                ':id' => $id,
                ':code' => $data['code'],
                ':name' => $data['name'],
                ':brand' => $data['brand'],
                ':model_year' => $data['model_year'],
                ':default_price' => $data['default_price'],
            ]);
        }

        public function updateActive(int $id, int $active): bool
        {
            $stmt = $this->pdo->prepare("
                UPDATE motorcycles
                SET active = :active
                WHERE id = :id
            ");

            return $stmt->execute([
                ':id' => $id,
                ':active' => $active,
            ]);
        }
    }

?>