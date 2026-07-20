<?php
class PatientController
{
    private function repository(): PatientRepository
    {
        $config = require __DIR__ . '/../../config/database.php';
        $pdo = (new Database($config))->getConnection();
        return new PatientRepository($pdo);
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
        $patients = $repo->getPaginated($q, $perPage, $offset, $sort, $direction, $statusFilter);
        
        view('patients/index', compact('patients', 'q', 'statusFilter', 'page', 'perPage', 'total', 'totalPages', 'sort', 'direction'));
    }

    public function create(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => '', 'phone' => '', 'gender' => 'other', 'status' => 'active'];
        view('patients/create', compact('errors', 'old'));
    }

    public function store(): void
    {
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('patients/create', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->create($data['values']);
            flash_set('success', 'Thêm mới bệnh nhân thành công!');
            redirect('/patients'); 
        } catch (DuplicateRecordException $e) {
            $errors['email'] = $e->getMessage();
            view('patients/create', compact('errors', 'old'));
        } catch (Exception $e) {
            error_log(date('Y-m-d H:i:s') . " - Store Patient Error: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../storage/logs/app.log');
            http_response_code(500);
            view('errors/500');
        }
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $patient = $this->repository()->findById($id);
        
        if (!$patient) {
            http_response_code(404);
            view('errors/404');
            return;
        }
        
        $errors = [];
        $old = $patient;
        view('patients/edit', compact('errors', 'old', 'id'));
    }

    public function update(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('patients/edit', compact('errors', 'old', 'id'));
            return;
        }

        try {
            $this->repository()->update($id, $data['values']);
            flash_set('success', 'Cập nhật thông tin thành công!');
            redirect('/patients');
        } catch (DuplicateRecordException $e) {
            $errors['email'] = $e->getMessage();
            view('patients/edit', compact('errors', 'old', 'id'));
        } catch (Exception $e) {
            error_log(date('Y-m-d H:i:s') . " - Update Patient Error: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../storage/logs/app.log');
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
            flash_set('success', 'Đã xóa bệnh nhân (Xóa mềm).');
        } catch (Exception $e) {
            error_log(date('Y-m-d H:i:s') . " - Delete Patient Error: " . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/../../storage/logs/app.log');
            flash_set('error', 'Không thể xóa dữ liệu.');
        }
        redirect('/patients');
    }

    private function validate(array $input): array
    {
        $values = [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
            'gender' => trim($input['gender'] ?? 'other'),
            'status' => trim($input['status'] ?? 'active'),
        ];
        $errors = [];

        if ($values['name'] === '') $errors['name'] = 'Vui lòng nhập họ tên.';
        if ($values['email'] === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }
        if ($values['phone'] === '') $errors['phone'] = 'Vui lòng nhập số điện thoại.';
        if (!in_array($values['gender'], ['male', 'female', 'other'], true)) $errors['gender'] = 'Giới tính không hợp lệ.';
        if (!in_array($values['status'], ['active', 'inactive'], true)) $errors['status'] = 'Trạng thái không hợp lệ.';

        return ['values' => $values, 'errors' => $errors];
    }
}