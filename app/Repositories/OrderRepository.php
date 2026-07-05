<?php
class OrderRepository {
    public function __construct(private PDO $db) {}
    
    public function countAll(string $keyword = ''): int {
        $sql = "SELECT COUNT(*) AS total FROM orders";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE order_code LIKE :keyword1 OR customer_name LIKE :keyword2 OR customer_email LIKE :keyword3";
            $params['keyword1'] = '%' . $keyword . '%';
            $params['keyword2'] = '%' . $keyword . '%';
            $params['keyword3'] = '%' . $keyword . '%';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) ($stmt->fetch()['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $dir): array {
        $sql = "SELECT id, order_code, customer_name, customer_email, total_amount, status, created_at FROM orders";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE order_code LIKE :keyword1 OR customer_name LIKE :keyword2 OR customer_email LIKE :keyword3";
            $params['keyword1'] = '%' . $keyword . '%';
            $params['keyword2'] = '%' . $keyword . '%';
            $params['keyword3'] = '%' . $keyword . '%';
        }
        $sql .= " ORDER BY {$sort} {$dir} LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function create(array $data): bool {
        $sql = "INSERT INTO orders (order_code, customer_name, customer_email, total_amount, status) VALUES (:order_code, :customer_name, :customer_email, :total_amount, :status)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Duplicate order_code.');
            }
            throw $e;
        }
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function update(int $id, array $data): bool {
        $data['id'] = $id;
        $sql = "UPDATE orders SET order_code=:order_code, customer_name=:customer_name, customer_email=:customer_email, total_amount=:total_amount, status=:status, updated_at=NOW() WHERE id=:id";
        try {
            return $this->db->prepare($sql)->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Duplicate order_code.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM orders WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}