<?php
class OrderController {
    public function __construct(private OrderService $service) {}

    public function index(): void {
        require_login();
        $data = $this->service->getOrderList($_GET);
        render('orders/index', ['title' => 'Order Management'] + $data);
    }

    public function create(): void {
        require_login();
        render('orders/create', ['title' => 'Create Order', 'errors' => []]);
    }

    public function store(): void {
        require_login();
        $result = $this->service->createOrder($_POST);
        if (!$result['success']) {
            $_SESSION['old'] = $_POST;
            render('orders/create', [
                'title' => 'Create Order',
                'errors' => $result['errors']
            ]);
            return;
        }
        clear_old();
        flash('success', 'Order đã được tạo thành công.');
        redirect('/orders');
    }

    public function edit(): void {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $order = $this->service->findById($id);
        if (!$order) {
            flash('error', 'Order không tồn tại.');
            redirect('/orders');
        }
        $_SESSION['old'] = $order;
        render('orders/edit', ['title' => 'Edit Order', 'order' => $order, 'errors' => []]);
    }

    public function update(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->updateOrder($id, $_POST);
        if (!$result['success']) {
            $_SESSION['old'] = $_POST; 
            render('orders/edit', [
                'title' => 'Edit Order',
                'order' => ['id' => $id], 
                'errors' => $result['errors']
            ]);
            return;
        }
        clear_old();
        flash('success', 'Order đã được cập nhật.');
        redirect('/orders');
    }

    public function delete(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->deleteOrder($id);
        if($result['success']) {
            flash('success', 'Xóa order thành công.');
        } else {
            flash('error', $result['errors']['general'] ?? 'Xóa thất bại');
        }
        redirect('/orders');
    }
}