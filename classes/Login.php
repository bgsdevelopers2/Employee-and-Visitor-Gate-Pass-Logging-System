<?php
require_once dirname(__DIR__) . '/config.php';

class Login extends DBConnection
{
    /** @var SystemSettings */
    private $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function index(): string
    {
        http_response_code(403);
        return '<h1>Access Denied</h1> <a href="' . e(base_url) . '">Go Back.</a>';
    }

    public function login(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return json_encode(['status' => 'failed', 'msg' => 'Method not allowed.']);
        }

        require_csrf_json();

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            return json_encode(['status' => 'incorrect', 'msg' => 'Username and password are required.']);
        }

        try {
            $user = $this->conn->queryOne(
                'SELECT id, firstname, middlename, lastname, username, password, avatar, type FROM users WHERE username = ? LIMIT 1',
                [$username]
            );

            if ($user !== null && password_verify($password, (string) $user['password'])) {
                session_regenerate_id(true);
                unset($_SESSION['userdata']);

                foreach ($user as $k => $v) {
                    if ($k !== 'password') {
                        $this->settings->set_userdata($k, $v);
                    }
                }
                $this->settings->set_userdata('login_type', (int) $user['type']);

                // Rotate CSRF token upon authentication
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                $now = date('Y-m-d H:i:s');
                $this->conn->execute(
                    'UPDATE users SET last_login = ? WHERE id = ?',
                    [$now, (int) $user['id']]
                );

                return json_encode(['status' => 'success']);
            }

            return json_encode(['status' => 'incorrect', 'msg' => 'Incorrect username or password.']);
        } catch (Throwable $e) {
            error_log('Login error: ' . $e->getMessage());
            http_response_code(500);
            return json_encode(['status' => 'failed', 'msg' => 'Unable to process login right now.']);
        }
    }

    public function logout(): void
    {
        $this->settings->sess_des();
        redirect('admin/login.php');
    }
}

$action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';
$auth = new Login();

switch ($action) {
    case 'login':
        echo $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    default:
        echo $auth->index();
        break;
}
