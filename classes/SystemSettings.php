<?php
if (!class_exists('DBConnection')) {
    require_once dirname(__DIR__) . '/config.php';
}

class SystemSettings extends DBConnection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_connection()
    {
        return $this->conn;
    }

    public function load_system_info(): void
    {
        try {
            $rows = $this->conn->queryAll('SELECT meta_field, meta_value FROM system_info');
            $info = [];
            foreach ($rows as $row) {
                $info[$row['meta_field']] = $row['meta_value'];
            }
            if (!empty($info)) {
                $_SESSION['system_info'] = $info;
            }
        } catch (Throwable $e) {
            error_log('load_system_info failed: ' . $e->getMessage());
        }
        if (!isset($_SESSION['system_info']) || !is_array($_SESSION['system_info'])) {
            $_SESSION['system_info'] = [
                'name' => 'Employee and Visitor Gate Pass Logging System',
                'short_name' => 'EVGPLS',
                'logo' => 'uploads/logo-1635986546.png',
                'cover' => 'uploads/cover-1635986546.png',
            ];
        }
    }

    public function update_system_info(): bool
    {
        $this->load_system_info();
        return true;
    }

    public function update_settings_info(): array
    {
        require_auth_json([1]);
        require_csrf_json();

        $allowedFields = ['name', 'short_name', 'title'];
        $statements = [];
        $messages = [];

        foreach ($allowedFields as $field) {
            if (!array_key_exists($field, $_POST)) {
                continue;
            }
            $value = trim((string) $_POST[$field]);
            if ($field === 'name' && $value === '') {
                return ['status' => 'failed', 'msg' => 'System Name is required.'];
            }
            if ($field === 'short_name' && $value === '') {
                return ['status' => 'failed', 'msg' => 'System Short Name is required.'];
            }
            $statements[] = [
                'sql' => 'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) '
                    . 'ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                'params' => [$field, $value],
            ];
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['name'])) {
            $fname = 'uploads/logo-' . time() . '.png';
            $destPath = base_app . $fname;
            $uploadRes = validate_and_save_image($_FILES['img'], $destPath, 200, 200, true);
            if (!$uploadRes['ok']) {
                $messages[] = 'Logo upload skipped: ' . $uploadRes['error'];
            } else {
                $oldLogo = (string) $this->info('logo');
                if ($oldLogo !== '' && strpos($oldLogo, 'uploads/logo-') === 0 && is_file(base_app . $oldLogo)) {
                    @unlink(base_app . $oldLogo);
                }
                $statements[] = [
                    'sql' => 'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) '
                        . 'ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                    'params' => ['logo', $fname],
                ];
            }
        }

        if (isset($_FILES['cover']) && !empty($_FILES['cover']['name'])) {
            $fname = 'uploads/cover-' . time() . '.png';
            $destPath = base_app . $fname;
            $uploadRes = validate_and_save_image($_FILES['cover'], $destPath, 1280, 720, false);
            if (!$uploadRes['ok']) {
                $messages[] = 'Cover upload skipped: ' . $uploadRes['error'];
            } else {
                $oldCover = (string) $this->info('cover');
                if ($oldCover !== '' && strpos($oldCover, 'uploads/cover-') === 0 && is_file(base_app . $oldCover)) {
                    @unlink(base_app . $oldCover);
                }
                $statements[] = [
                    'sql' => 'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) '
                        . 'ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
                    'params' => ['cover', $fname],
                ];
            }
        }

        try {
            if (!empty($statements)) {
                $this->conn->batch($statements);
            }
            $this->update_system_info();
            $msg = 'System Info Successfully Updated.';
            if (!empty($messages)) {
                $msg .= ' ' . implode(' ', $messages);
            }
            $this->set_flashdata('success', $msg);
            return ['status' => 'success', 'msg' => $msg];
        } catch (Throwable $e) {
            error_log('update_settings_info failed: ' . $e->getMessage());
            return ['status' => 'failed', 'msg' => 'Failed to save system settings.'];
        }
    }

    public function set_userdata(string $field = '', $value = ''): void
    {
        if ($field !== '' && $field !== 'password') {
            $_SESSION['userdata'][$field] = $value;
        }
    }

    public function userdata(string $field = '')
    {
        if ($field === '') {
            return null;
        }
        return isset($_SESSION['userdata'][$field]) ? $_SESSION['userdata'][$field] : null;
    }

    public function set_flashdata(string $flash = '', $value = ''): bool
    {
        if ($flash !== '' && $value !== '') {
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    public function chk_flashdata(string $flash = ''): bool
    {
        return isset($_SESSION['flashdata'][$flash]);
    }

    public function flashdata(string $flash = '')
    {
        if ($flash !== '' && isset($_SESSION['flashdata'][$flash])) {
            $tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata'][$flash]);
            return $tmp;
        }
        return false;
    }

    public function sess_des(): bool
    {
        unset($_SESSION['userdata']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            session_destroy();
        }
        return true;
    }

    public function info(string $field = '')
    {
        if ($field !== '' && isset($_SESSION['system_info'][$field])) {
            return $_SESSION['system_info'][$field];
        }
        return false;
    }

    public function set_info(string $field = '', $value = ''): void
    {
        if ($field !== '') {
            $_SESSION['system_info'][$field] = $value;
        }
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();

// Only dispatch AJAX actions when SystemSettings.php is requested directly
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
    $action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';
    header('Content-Type: application/json; charset=utf-8');
    if ($action === 'update_settings') {
        echo json_encode($_settings->update_settings_info());
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'failed', 'msg' => 'Unknown action.']);
    }
    exit;
}
