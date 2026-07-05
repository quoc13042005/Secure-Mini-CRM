<?php
class OrderService {
    public function __construct(private OrderRepository $repo) {}
    
    public function getOrderList(array $query): array {
        $keyword = trim($query['q'] ?? '');
        $page = max(1, (int)($query['page'] ?? 1));
        
        $whitelistSort = ['id', 'order_code', 'customer_name', 'total_amount', 'created_at'];
        $sort = in_array($query['sort'] ?? '', $whitelistSort) ? $query['sort'] : 'created_at';
        
        $whitelistDir = ['asc', 'desc', 'ASC', 'DESC'];
        $dir = in_array(strtolower($query['direction'] ?? ''), $whitelistDir) ? strtoupper($query['direction']) : 'DESC';

        $perPage = 10;
        $totalItems = $this->repo->countAll($keyword);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'orders' => $this->repo->getPaginated($keyword, $perPage, $offset, $sort, $dir),
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'sort' => $sort,
            'direction' => $dir
        ];
    }

    private function validateOrderData(array $input): array {
        $errors = [];
        $order_code = trim($input['order_code'] ?? '');
        $customer_name = trim($input['customer_name'] ?? '');
        $customer_email = trim($input['customer_email'] ?? '');
        $total_amount = trim($input['total_amount'] ?? '0');
        $status = trim($input['status'] ?? 'pending');

        if ($order_code === '') $errors['order_code'] = 'Mã đơn không được để trống.';
        if ($customer_name === '') $errors['customer_name'] = 'Tên khách hàng không được để trống.';
        if ($customer_email !== '' && !filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
            $errors['customer_email'] = 'Email không đúng định dạng.';
        }
        if (!is_numeric($total_amount) || $total_amount < 0) {
            $errors['total_amount'] = 'Tổng tiền phải lớn hơn hoặc bằng 0.';
        }
        if (!in_array($status, ['pending','paid','shipping','completed','cancelled'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }
        return compact('errors') + ['values' => compact('order_code','customer_name','customer_email','total_amount','status')];
    }

    public function createOrder(array $input): array {
        $validation = $this->validateOrderData($input);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        try {
            $this->repo->create($validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['order_code' => 'Mã đơn này đã tồn tại trong hệ thống.']];
        }
    }

    public function findById(int $id): ?array {
        return $this->repo->findById($id);
    }

    public function updateOrder(int $id, array $input): array {
        if (!$this->repo->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Đơn hàng không tồn tại.']];
        }
        $validation = $this->validateOrderData($input);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        try {
            $this->repo->update($id, $validation['values']);
            return ['success' => true, 'errors' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['order_code' => 'Mã đơn này đã tồn tại trong hệ thống.']];
        }
    }

    public function deleteOrder(int $id): array {
        if ($id <= 0) return ['success' => false, 'errors' => ['general' => 'ID không hợp lệ.']];
        $this->repo->delete($id);
        return ['success' => true, 'errors' => []];
    }
}