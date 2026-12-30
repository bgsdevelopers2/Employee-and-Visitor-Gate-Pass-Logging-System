<?php
require_once dirname(__DIR__) . '/config.php';

class Users extends DBConnection
{
    /** @var SystemSettings */
    private $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    private function jsonResp(array $payload, int $statusCode = 200): string
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($payload);
    }

    public function save_users(): string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Method not allowed.'], 405);
        }

        require_auth_json([1, 2]);
        require_csrf_json();

        $currentId = current_user_id();
        $isAdmin = is_admin();
        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;

        // Non-admins can only update their own account (never create users or escalate role)
        if (!$isAdmin && $id !== $currentId) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Forbidden. You can only update your own account.'], 403);
        }

        $firstname = trim((string) ($_POST['firstname'] ?? ''));
        $middlename = trim((string) ($_POST['middlename'] ?? ''));
        $lastname = trim((string) ($_POST['lastname'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $type = $isAdmin && isset($_POST['type']) ? ((int) $_POST['type'] === 1 ? 1 : 2) : current_user_type();

        if ($firstname === '' || $lastname === '' || $username === '') {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'First name, last name, and username are required.']);
        }
        if ($id === 0 && strlen($password) < 6) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Password must be at least 6 characters.']);
        }
        if ($id > 0 && $password !== '' && strlen($password) < 6) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'New password must be at least 6 characters.']);
        }

        try {
            if ($id > 0) {
                $chk = (int) $this->conn->scalar(
                    'SELECT COUNT(*) FROM users WHERE LOWER(username) = LOWER(?) AND id != ?',
                    [$username, $id],
                    0
                );
            } else {
                $chk = (int) $this->conn->scalar(
                    'SELECT COUNT(*) FROM users WHERE LOWER(username) = LOWER(?)',
                    [$username],
                    0
                );
            }
            if ($chk > 0) {
                return $this->jsonResp(['status' => 'duplicate', 'msg' => 'Username already exists.']);
            }

            $now = date('Y-m-d H:i:s');
            if ($id === 0) {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $id = (int) $this->conn->insert(
                    'INSERT INTO users (firstname, middlename, lastname, username, password, type, date_added, date_updated) '
                    . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$firstname, $middlename !== '' ? $middlename : null, $lastname, $username, $hash, $type, $now, $now]
                );
                $msg = 'User details successfully saved.';
            } else {
                // Prevent self-demotion from locking out the primary admin
                if ($id === 1 && $type !== 1) {
                    $type = 1;
                }
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $this->conn->execute(
                        'UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, password = ?, type = ?, date_updated = ? WHERE id = ?',
                        [$firstname, $middlename !== '' ? $middlename : null, $lastname, $username, $hash, $type, $now, $id]
                    );
                } else {
                    $this->conn->execute(
                        'UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, type = ?, date_updated = ? WHERE id = ?',
                        [$firstname, $middlename !== '' ? $middlename : null, $lastname, $username, $type, $now, $id]
                    );
                }
                $msg = 'User details successfully updated.';
            }

            $avatarVal = null;
            if (isset($_FILES['img']) && !empty($_FILES['img']['name'])) {
                $fname = 'uploads/avatar-' . $id . '.png';
                $destPath = base_app . $fname;
                $uploadRes = validate_and_save_image($_FILES['img'], $destPath, 200, 200, true);
                if (!$uploadRes['ok']) {
                    $msg .= ' Note: Avatar upload skipped (' . $uploadRes['error'] . ')';
                } else {
                    $avatarVal = $fname . '?v=' . time();
                    $this->conn->execute('UPDATE users SET avatar = ? WHERE id = ?', [$avatarVal, $id]);
                }
            }

            // Refresh session data if user edited themselves
            if ($id === $currentId) {
                $this->settings->set_userdata('firstname', $firstname);
                $this->settings->set_userdata('middlename', $middlename);
                $this->settings->set_userdata('lastname', $lastname);
                $this->settings->set_userdata('username', $username);
                $this->settings->set_userdata('type', $type);
                $this->settings->set_userdata('login_type', $type);
                if ($avatarVal !== null) {
                    $this->settings->set_userdata('avatar', $avatarVal);
                }
            }

            $this->settings->set_flashdata('success', $msg);
            return $this->jsonResp(['status' => 'success', 'id' => $id, 'msg' => $msg]);
        } catch (Throwable $e) {
            error_log('save_users error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to save user details.'], 500);
        }
    }

    public function delete_users(): string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Method not allowed.'], 405);
        }

        require_auth_json([1]);
        require_csrf_json();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Invalid user ID.'], 400);
        }
        if ($id === 1 || $id === current_user_id()) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Cannot delete the primary administrator or your own account.'], 400);
        }

        try {
            $user = $this->conn->queryOne('SELECT avatar FROM users WHERE id = ?', [$id]);
            if ($user === null) {
                return $this->jsonResp(['status' => 'failed', 'msg' => 'User not found.'], 404);
            }

            $this->conn->batch([
                ['sql' => 'DELETE FROM user_meta WHERE user_id = ?', 'params' => [$id]],
                ['sql' => 'DELETE FROM users WHERE id = ?', 'params' => [$id]],
            ]);

            $avatarPath = explode('?', (string) ($user['avatar'] ?? ''))[0];
            if ($avatarPath !== '' && strpos($avatarPath, 'uploads/avatar-') === 0 && is_file(base_app . $avatarPath)) {
                @unlink(base_app . $avatarPath);
            }

            $this->settings->set_flashdata('success', 'User details successfully deleted.');
            return $this->jsonResp(['status' => 'success']);
        } catch (Throwable $e) {
            error_log('delete_users error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to delete user.'], 500);
        }
    }
}

$users = new Users();
$action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';

switch ($action) {
    case 'save':
        echo $users->save_users();
        break;
    case 'delete':
        echo $users->delete_users();
        break;
    default:
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'failed', 'msg' => 'Unknown action.']);
        break;
}
