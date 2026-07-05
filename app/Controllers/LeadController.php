<?php
class LeadController {
    public function __construct(private LeadService $service) {}

    public function index(): void {
        require_login();
        $data = $this->service->getLeadList($_GET);
        render('leads/index', ['title' => 'Lead Management'] + $data);
    }

    public function create(): void {
        require_login();
        render('leads/create', ['title' => 'Create Lead', 'errors' => []]);
    }

    public function store(): void {
        require_login();
        
        // Anti-spam Honeypot Check
        if (!empty($_POST['website_hp'])) {
            flash('error', 'Spam detected.');
            redirect('/leads/create');
        }
        // Rate limiting
        if (isset($_SESSION['last_submit']) && (time() - $_SESSION['last_submit']) < 5) {
            flash('error', 'Vui lòng đợi 5 giây trước khi submit lại.');
            $_SESSION['old'] = $_POST;
            redirect('/leads/create');
        }
        $_SESSION['last_submit'] = time();

        $result = $this->service->createLead($_POST);
        if (!$result['success']) {
            $_SESSION['old'] = $_POST;
            render('leads/create', [
                'title' => 'Create Lead',
                'errors' => $result['errors']
            ]);
            return;
        }
        clear_old();
        flash('success', 'Lead đã được tạo thành công.');
        redirect('/leads'); 
    }

    public function edit(): void {
        require_login();
        $id = (int)($_GET['id'] ?? 0);
        $lead = $this->service->findById($id);
        if (!$lead) {
            flash('error', 'Lead không tồn tại.');
            redirect('/leads');
        }
        $_SESSION['old'] = $lead;
        render('leads/edit', ['title' => 'Edit Lead', 'lead' => $lead, 'errors' => []]);
    }

    public function update(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->updateLead($id, $_POST);
        if (!$result['success']) {
            $_SESSION['old'] = $_POST;
            render('leads/edit', [
                'title' => 'Edit Lead',
                'lead' => ['id' => $id],
                'errors' => $result['errors']
            ]);
            return;
        }
        clear_old();
        flash('success', 'Lead đã được cập nhật.');
        redirect('/leads');
    }

    public function delete(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        $result = $this->service->deleteLead($id);
        if($result['success']) {
            flash('success', 'Xóa lead thành công.');
        } else {
            flash('error', $result['errors']['general'] ?? 'Xóa thất bại');
        }
        redirect('/leads');
    }
}