<?php
class LeadRepository {
    public function __construct(private PDO $db) {}
    
    public function countAll(string $keyword = ''): int {
        $sql = "SELECT COUNT(*) AS total FROM leads";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE name LIKE :keyword1 OR email LIKE :keyword2 OR phone LIKE :keyword3";
            $params['keyword1'] = '%' . $keyword . '%';
            $params['keyword2'] = '%' . $keyword . '%';
            $params['keyword3'] = '%' . $keyword . '%';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) ($stmt->fetch()['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $dir): array {
        $sql = "SELECT id, name, email, phone, status, created_at FROM leads";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE name LIKE :keyword1 OR email LIKE :keyword2 OR phone LIKE :keyword3";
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
        $sql = "INSERT INTO leads (name, email, phone, status, note) VALUES (:name, :email, :phone, :status, :note)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Duplicate lead email.');
            }
            throw $e;
        }
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM leads WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $lead = $stmt->fetch();
        return $lead ?: null;
    }

    public function update(int $id, array $data): bool {
        $data['id'] = $id;
        $sql = "UPDATE leads SET name=:name, email=:email, phone=:phone, status=:status, note=:note, updated_at=NOW() WHERE id=:id";
        try {
            return $this->db->prepare($sql)->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Duplicate lead email.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM leads WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}