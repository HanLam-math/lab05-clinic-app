<?php
class AppointmentRepository
{
    public function __construct(private PDO $db) {}

    public function countAll(string $keyword = '', string $statusFilter = ''): int
    {
        $sql = "SELECT COUNT(*) AS total FROM appointments WHERE deleted_at IS NULL";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (appointment_code LIKE :kw1 OR patient_name LIKE :kw2 OR patient_email LIKE :kw3)";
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
        $allowedSorts = ['id', 'appointment_code', 'patient_name', 'appointment_date', 'status', 'created_at'];
        $allowedDirections = ['asc', 'desc'];

        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = in_array(strtolower($direction), $allowedDirections, true) ? $direction : 'desc';

        $sql = "SELECT * FROM appointments WHERE deleted_at IS NULL";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (appointment_code LIKE :kw1 OR patient_name LIKE :kw2 OR patient_email LIKE :kw3)";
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
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO appointments (appointment_code, patient_name, patient_email, appointment_date, status, note) 
                VALUES (:appointment_code, :patient_name, :patient_email, :appointment_date, :status, :note)";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                'appointment_code' => $data['appointment_code'],
                'patient_name' => $data['patient_name'],
                'patient_email' => $data['patient_email'],
                'appointment_date' => $data['appointment_date'],
                'status' => $data['status'],
                'note' => $data['note'] ?: null,
            ]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                // Task T15: Báo lỗi trùng mã lịch hẹn
                throw new DuplicateRecordException('Mã lịch hẹn này đã tồn tại. Vui lòng nhập mã khác.');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE appointments SET appointment_code = :appointment_code, patient_name = :patient_name, 
                patient_email = :patient_email, appointment_date = :appointment_date, status = :status, note = :note 
                WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        try {
            return $stmt->execute([
                'id' => $id,
                'appointment_code' => $data['appointment_code'],
                'patient_name' => $data['patient_name'],
                'patient_email' => $data['patient_email'],
                'appointment_date' => $data['appointment_date'],
                'status' => $data['status'],
                'note' => $data['note'] ?: null,
            ]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                throw new DuplicateRecordException('Mã lịch hẹn này đã bị trùng.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE appointments SET deleted_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}