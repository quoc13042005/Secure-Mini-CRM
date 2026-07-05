<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/DuplicateRecordException.php';

spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../app/' . str_replace('\\', '/', $class) . '.php';
});

$coreFiles = ['Database', 'DuplicateRecordException'];
foreach($coreFiles as $f) require_once __DIR__ . '/../app/Core/' . $f . '.php';
$repoFiles = ['UserRepository', 'LeadRepository', 'OrderRepository'];
foreach($repoFiles as $f) require_once __DIR__ . '/../app/Repositories/' . $f . '.php';
$serviceFiles = ['AuthService', 'LeadService', 'OrderService'];
foreach($serviceFiles as $f) require_once __DIR__ . '/../app/Services/' . $f . '.php';
$controllerFiles = ['AuthController', 'DashboardController', 'LeadController', 'OrderController', 'HealthController'];
foreach($controllerFiles as $f) {
    if(file_exists(__DIR__ . '/../app/Controllers/' . $f . '.php')) {
        require_once __DIR__ . '/../app/Controllers/' . $f . '.php';
    }
}

$dbConfig = require __DIR__ . '/../config/database.php';
$db = Database::connect($dbConfig);

$container = [];
$container['UserRepository'] = new UserRepository($db);
$container['LeadRepository'] = new LeadRepository($db);
$container['OrderRepository'] = new OrderRepository($db);

$container['AuthService'] = new AuthService($container['UserRepository']);
$container['LeadService'] = new LeadService($container['LeadRepository']);
$container['OrderService'] = new OrderService($container['OrderRepository']);

$container['HomeController'] = new class {
    public function index() {
        if (!empty($_SESSION['user_id'])) redirect('/dashboard');
        redirect('/login');
    }
};
$container['AuthController'] = new AuthController($container['AuthService']);
$container['DashboardController'] = new DashboardController();
$container['LeadController'] = new LeadController($container['LeadService']);
$container['OrderController'] = new OrderController($container['OrderService']);
$container['HealthController'] = new class($db) {
    private $db;
    public function __construct($db) { $this->db = $db; }
    public function index() {
        header('Content-Type: application/json');
        try {
            $this->db->query("SELECT 1");
            echo json_encode(['status' => 'ok', 'database' => 'connected']);
        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'database' => 'disconnected']);
        }
    }
};

$routes = [
    'GET' => [
        '/' => ['HomeController', 'index'],
        '/login' => ['AuthController', 'login'],
        '/dashboard' => ['DashboardController', 'index'],
        '/leads' => ['LeadController', 'index'],
        '/leads/create' => ['LeadController', 'create'],
        '/leads/edit' => ['LeadController', 'edit'],
        '/orders' => ['OrderController', 'index'],
        '/orders/create' => ['OrderController', 'create'],
        '/orders/edit' => ['OrderController', 'edit'],
        '/health' => ['HealthController', 'index'],
    ],
    'POST' => [
        '/login' => ['AuthController', 'handleLogin'],
        '/logout' => ['AuthController', 'logout'],
        '/leads/store' => ['LeadController', 'store'],
        '/leads/update' => ['LeadController', 'update'],
        '/leads/delete' => ['LeadController', 'delete'],
        '/orders/store' => ['OrderController', 'store'],
        '/orders/update' => ['OrderController', 'update'],
        '/orders/delete' => ['OrderController', 'delete'],
    ],
];

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (!isset($routes[$method])) {
    http_response_code(405);
    render('errors/405', ['title' => '405 Method Not Allowed']);
    exit;
}

if (!isset($routes[$method][$path])) {
    http_response_code(404);
    render('errors/404', ['title' => '404 Not Found']);
    exit;
}

try {
    [$class, $action] = $routes[$method][$path];
    $container[$class]->$action();
} catch (Exception $e) {
    http_response_code(500);
    error_log($e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    $debug = true; 
    render('errors/500', ['title' => '500 Internal Server Error', 'error' => $debug ? $e->getMessage() : null]);
}