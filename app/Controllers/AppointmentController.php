<?php
class AppointmentController
{
    private function repository(): AppointmentRepository
    {
        $config = require __DIR__ . '/../../config/database.php';
        $pdo = (new Database($config))->getConnection();
        return new AppointmentRepository($pdo);
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $statusFilter = trim($_GET['status_filter'] ?? '');
        
        $page = (int)($_GET['page'] ?? 1);
        if ($page < 1) $page = 1; 
        
        $perPage = 10;
        $sort = $_GET['sort'] ?? 'created_at';
        $direction = $_GET['direction'] ?? 'desc';
        
        $repo = $this->repository();
        $total = $repo->countAll($q, $statusFilter);
        $totalPages = max(1, (int)ceil($total / $perPage));
        
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        
        $offset = ($page - 1) * $perPage;
        $appointments = $repo->getPaginated($q, $perPage, $offset, $sort, $direction, $statusFilter);
        
        view('appointments/index', compact('appointments', 'q', 'statusFilter', 'page', 'perPage', 'total', 'totalPages', 'sort', 'direction'));
    }

    public function create(): void
    {
        $errors = [];
        $old = ['appointment_code' => '', 'patient_name' => '', 'patient_email' => '', 'appointment_date' => '', 'status' => 'pending', 'note' => ''];
        view('appointments/create', compact('errors', 'old'));
    }

    public function store(): void
    {
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('appointments/create', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->create($data['values']);
            flash_set('success', 'Thêm mới lịch hẹn thành công!');
            redirect('/appointments');
        } catch (DuplicateRecordException $e) {
            $errors['appointment_code'] = $e->getMessage();
            view('appointments/create', compact('errors', 'old'));
        } catch (Exception $e) {
            error_log(date('Y-m-d H:i:s') . " - Store Appt Error: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../storage/logs/app.log');
            http_response_code(500);
            view('errors/500');
        }
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $appointment = $this->repository()->findById($id);
        
        if (!$appointment) {
            http_response_code(404);
            view('errors/404');
            return;
        }
        
        $errors = [];
        $old = $appointment;
        // Chỉnh lại format ngày giờ để đổ dữ liệu vào input datetime-local
        $old['appointment_date'] = date('Y-m-d\TH:i', strtotime($old['appointment_date']));
        view('appointments/edit', compact('errors', 'old', 'id'));
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('appointments/edit', compact('errors', 'old', 'id'));
            return;
        }

        try {
            $this->repository()->update($id, $data['values']);
            flash_set('success', 'Cập nhật lịch hẹn thành công!');
            redirect('/appointments');
        } catch (DuplicateRecordException $e) {
            $errors['appointment_code'] = $e->getMessage();
            view('appointments/edit', compact('errors', 'old', 'id'));
        } catch (Exception $e) {
            error_log(date('Y-m-d H:i:s') . " - Update Appt Error: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../storage/logs/app.log');
            http_response_code(500);
            view('errors/500');
        }
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            view('errors/405');
            return;
        }
        
        $id = (int)($_POST['id'] ?? 0);
        try {
            $this->repository()->delete($id);
            flash_set('success', 'Đã xóa lịch hẹn (Xóa mềm).');
        } catch (Exception $e) {
            error_log(date('Y-m-d H:i:s') . " - Delete Appt Error: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../storage/logs/app.log');
            flash_set('error', 'Không thể xóa dữ liệu.');
        }
        redirect('/appointments');
    }

    private function validate(array $input): array
    {
        $values = [
            'appointment_code' => trim($input['appointment_code'] ?? ''),
            'patient_name' => trim($input['patient_name'] ?? ''),
            'patient_email' => trim($input['patient_email'] ?? ''),
            'appointment_date' => trim($input['appointment_date'] ?? ''),
            'status' => trim($input['status'] ?? 'pending'),
            'note' => trim($input['note'] ?? ''),
        ];
        $errors = [];

        if ($values['appointment_code'] === '') $errors['appointment_code'] = 'Vui lòng nhập mã lịch hẹn.';
        if ($values['patient_name'] === '') $errors['patient_name'] = 'Vui lòng nhập tên bệnh nhân.';
        if ($values['patient_email'] === '') {
            $errors['patient_email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($values['patient_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['patient_email'] = 'Email không hợp lệ.';
        }
        if ($values['appointment_date'] === '') $errors['appointment_date'] = 'Vui lòng chọn ngày giờ.';
        if (!in_array($values['status'], ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        return ['values' => $values, 'errors' => $errors];
    }
}