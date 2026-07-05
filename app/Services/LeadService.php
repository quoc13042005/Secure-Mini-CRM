<?php
class LeadService {
    public function __construct(private LeadRepository $repo) {}
    
    public function getLeadList(array $query): array {
        $keyword = trim($query['q'] ?? '');
        $page = max(1, (int)($query['page'] ?? 1));
        
        $whitelistSort = ['id', 'name', 'email', 'created_at'];
        $sort = in_array($query['sort'] ?? '', $whitelistSort) ? $query['sort'] : 'created_at';
        
        $whitelistDir = ['asc', 'desc', 'ASC', 'DESC'];
        $dir = in_array(strtolower($query['direction'] ?? ''), $whitelistDir) ? strtoupper($query['direction']) : 'DESC';

        $perPage = 10;
        $totalItems = $this->repo->countAll($keyword);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'leads' => $this->repo->getPaginated($keyword, $perPage, $offset, $sort, $dir),
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'sort' => $sort,
            'direction' => $dir
        ];
    }

    private function validateLeadData(array $input): array {
        $errors = [];
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $status = trim($input['status'] ?? 'new');
        $note = trim($input['note'] ?? '');

        if ($name === '') $errors['name'] = 'Tên lead không được để trống.';
        if ($email === '') $errors['email'] = 'Email không được để trống.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }
        if (!in_array($status, ['new','contacted','qualified','lost'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }
        return compact('errors') + ['values' => compact('name','email','phone','status','note')];
    }

    public function createLead(array $input): array {
        $validation = $this->validateLeadData($input);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        try {
            $this->repo->create($validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => 'Email này đã tồn tại trong hệ thống.']];
        }
    }

    public function findById(int $id): ?array {
        return $this->repo->findById($id);
    }

    public function updateLead(int $id, array $input): array {
        if (!$this->repo->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Lead không tồn tại.']];
        }
        $validation = $this->validateLeadData($input);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        try {
            $this->repo->update($id, $validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => 'Email này đã tồn tại trong hệ thống.']];
        }
    }

    public function deleteLead(int $id): array {
        if ($id <= 0) return ['success' => false, 'errors' => ['general' => 'ID không hợp lệ.']];
        $this->repo->delete($id);
        return ['success' => true, 'errors' => []];
    }
}