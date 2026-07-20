<?php
class PatientRepository
{
    public function __construct(private PDO $db) {}

    public function countAll(string $keyword = '', string $statusFilter = ''): int
    {
        $sql = "SELECT COUNT(*) AS total FROM patients WHERE deleted_at IS NULL";
        $params = [];

        if ($keyword !== '') {
            // FIX LỖI HY093: Tách thành kw1, kw2, kw3
            $sql .= " AND (name LIKE :kw1 OR email LIKE :kw2 OR phone LIKE :kw3)";
            $params['kw1'] = '%' . $keyword . '%';
            $params['kw2'] = '%' . $keyword . '%';
            $params['kw3'] = '%' . $keyword . '%';
        }
        if ($statusFilter !== '') {
            $sql .= " AND status = :status";
            $params['status'] = $statusFilter;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)($stmt->fetch()['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $direction, string $statusFilter = ''): array
    {
        $allowedSorts = ['id', 'name', 'email', 'phone', 'status', 'created_at'];
        $allowedDirections = ['asc', 'desc'];

        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = in_array(strtolower($direction), $allowedDirections, true) ? $direction : 'desc';

        $sql = "SELECT * FROM patients WHERE deleted_at IS NULL";
        $params = [];

        if ($keyword !== '') {
            // FIX LỖI HY093: Tách thành kw1, kw2, kw3
            $sql .= " AND (name LIKE :kw1 OR email LIKE :kw2 OR phone LIKE :kw3)";
            $params['kw1'] = '%' . $keyword . '%';
            $params['kw2'] = '%' . $keyword . '%';
            $params['kw3'] = '%' . $keyword . '%';
        }
        if ($statusFilter !== '') {
            $sql .= " AND status = :status";
            $params['status'] = $statusFilter;
        }

        $sql .= " ORDER BY {$sort} {$direction} LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO patients (name, email, phone, gender, status) 
                VALUES (:name, :email, :phone, :gender, :status)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'gender' => $data['gender'],
                'status' => $data['status'],
            ]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                throw new DuplicateRecordException('Email này đã tồn tại. Vui lòng dùng email khác.');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE patients SET name = :name, email = :email, phone = :phone, 
                gender = :gender, status = :status 
                WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                'id' => $id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'gender' => $data['gender'],
                'status' => $data['status'],
            ]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                throw new DuplicateRecordException('Email này đã bị trùng với bệnh nhân khác.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE patients SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}