<?php

    class User
    {
        private PDO $pdo;

        public function __construct(PDO $pdo)
        {
            $this->pdo = $pdo;
        }

        public function create(string $name, string $email, string $password): bool
        {
            $stmt = $this->pdo->prepare("INSERT INTO users (name, email, role, password) VALUES (:name, :email, :role, :password)");
            return $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':role' => 'user',
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
        }

        public function update(int $id, string $name, string $email, string $role): bool
        {
            $stmt = $this->pdo->prepare("
                UPDATE users 
                SET name = :name, email = :email, role = :role
                WHERE id = :id
            ");

            return $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':role' => $role,
            ]);
        } 

        public function updatePassword(int $id, string $password): bool
        {
            $stmt = $this->pdo->prepare("UPDATE users SET password = :password WHERE id = :id");

            return $stmt->execute([
                ':id' => $id,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
        }

        public function findById(int $id): ?array
        {
            $stmt = $this->pdo->prepare("
                SELECT id, name, email, role
                FROM users
                WHERE id = :id
                LIMIT 1
            ");

            $stmt->execute([
                ':id' => $id
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            return $user ?: null;
        }

        public function findByEmail(string $email): ?array
        {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        public function findAllForAdmin(array $filters = []): array
        {
            $sql = "SELECT id, name, email, role
                    FROM users
                    WHERE 1=1";

            $params = [];

            if (!empty($filters['search'])) {
                $sql .= " AND (name LIKE :search OR email LIKE :search)";
                $params[':search'] = '%' . $filters['search'] . '%';
            }

            if (!empty($filters['role'])) {
                $sql .= " AND role = :role";
                $params[':role'] = $filters['role'];
            }

            $sql .= " ORDER BY name ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        public function findAllByRole(string $role): array
        {
            $stmt = $this->pdo->prepare("
                SELECT id, name, email, role
                FROM users
                WHERE role = :role
                ORDER BY name ASC
            ");

            $stmt->execute([
                ':role' => $role
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }

        public function createForAdmin(string $name, string $email, string $role, string $password): bool
        {
            $stmt = $this->pdo->prepare("INSERT INTO users (name, email, role, password) VALUES (:name, :email, :role, :password)");
            return $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':role' => $role,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
        }
    }