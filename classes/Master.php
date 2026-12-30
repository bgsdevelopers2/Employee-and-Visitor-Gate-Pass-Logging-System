<?php
require_once dirname(__DIR__) . '/config.php';

class Master extends DBConnection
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

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo $this->jsonResp(['status' => 'failed', 'msg' => 'Method not allowed.'], 405);
            exit;
        }
    }

    public function save_department(): string
    {
        $this->requirePost();
        require_auth_json([1]);
        require_csrf_json();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $status = isset($_POST['status']) && (int) $_POST['status'] === 0 ? 0 : 1;

        if ($name === '') {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Department name is required.']);
        }

        try {
            if ($id > 0) {
                $exists = $this->conn->scalar(
                    'SELECT COUNT(*) FROM department_list WHERE LOWER(name) = LOWER(?) AND id != ?',
                    [$name, $id],
                    0
                );
            } else {
                $exists = $this->conn->scalar(
                    'SELECT COUNT(*) FROM department_list WHERE LOWER(name) = LOWER(?)',
                    [$name],
                    0
                );
            }

            if ((int) $exists > 0) {
                return $this->jsonResp(['status' => 'failed', 'msg' => 'Department Name already exists.']);
            }

            $now = date('Y-m-d H:i:s');
            if ($id === 0) {
                $newId = $this->conn->insert(
                    'INSERT INTO department_list (name, description, status, date_created, date_updated) VALUES (?, ?, ?, ?, ?)',
                    [$name, $description, $status, $now, $now]
                );
                $msg = 'New Department successfully saved.';
                $this->settings->set_flashdata('success', $msg);
                return $this->jsonResp(['status' => 'success', 'id' => (int) $newId, 'msg' => $msg]);
            }

            $this->conn->execute(
                'UPDATE department_list SET name = ?, description = ?, status = ?, date_updated = ? WHERE id = ?',
                [$name, $description, $status, $now, $id]
            );
            $msg = 'Department successfully updated.';
            $this->settings->set_flashdata('success', $msg);
            return $this->jsonResp(['status' => 'success', 'id' => $id, 'msg' => $msg]);
        } catch (Throwable $e) {
            error_log('save_department error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to save department.'], 500);
        }
    }

    public function delete_department(): string
    {
        $this->requirePost();
        require_auth_json([1]);
        require_csrf_json();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Invalid department ID.'], 400);
        }

        try {
            $this->conn->execute('DELETE FROM department_list WHERE id = ?', [$id]);
            $this->settings->set_flashdata('success', 'Department successfully deleted.');
            return $this->jsonResp(['status' => 'success']);
        } catch (Throwable $e) {
            error_log('delete_department error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to delete department.'], 500);
        }
    }

    public function save_designation(): string
    {
        $this->requirePost();
        require_auth_json([1]);
        require_csrf_json();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $status = isset($_POST['status']) && (int) $_POST['status'] === 0 ? 0 : 1;

        if ($name === '') {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Designation name is required.']);
        }

        try {
            if ($id > 0) {
                $exists = $this->conn->scalar(
                    'SELECT COUNT(*) FROM designation_list WHERE LOWER(name) = LOWER(?) AND id != ?',
                    [$name, $id],
                    0
                );
            } else {
                $exists = $this->conn->scalar(
                    'SELECT COUNT(*) FROM designation_list WHERE LOWER(name) = LOWER(?)',
                    [$name],
                    0
                );
            }

            if ((int) $exists > 0) {
                return $this->jsonResp(['status' => 'failed', 'msg' => 'Designation already exists.']);
            }

            $now = date('Y-m-d H:i:s');
            if ($id === 0) {
                $newId = $this->conn->insert(
                    'INSERT INTO designation_list (name, description, status, date_created, date_updated) VALUES (?, ?, ?, ?, ?)',
                    [$name, $description, $status, $now, $now]
                );
                $msg = 'New Designation successfully saved.';
                $this->settings->set_flashdata('success', $msg);
                return $this->jsonResp(['status' => 'success', 'id' => (int) $newId, 'msg' => $msg]);
            }

            $this->conn->execute(
                'UPDATE designation_list SET name = ?, description = ?, status = ?, date_updated = ? WHERE id = ?',
                [$name, $description, $status, $now, $id]
            );
            $msg = 'Designation successfully updated.';
            $this->settings->set_flashdata('success', $msg);
            return $this->jsonResp(['status' => 'success', 'id' => $id, 'msg' => $msg]);
        } catch (Throwable $e) {
            error_log('save_designation error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to save designation.'], 500);
        }
    }

    public function delete_designation(): string
    {
        $this->requirePost();
        require_auth_json([1]);
        require_csrf_json();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Invalid designation ID.'], 400);
        }

        try {
            $this->conn->execute('DELETE FROM designation_list WHERE id = ?', [$id]);
            $this->settings->set_flashdata('success', 'Designation successfully deleted.');
            return $this->jsonResp(['status' => 'success']);
        } catch (Throwable $e) {
            error_log('delete_designation error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to delete designation.'], 500);
        }
    }

    public function save_employee(): string
    {
        $this->requirePost();
        require_auth_json([1, 2]);
        require_csrf_json();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $firstname = trim((string) ($_POST['firstname'] ?? ''));
        $middlename = trim((string) ($_POST['middlename'] ?? ''));
        $lastname = trim((string) ($_POST['lastname'] ?? ''));
        $gender = trim((string) ($_POST['gender'] ?? ''));
        $dob = trim((string) ($_POST['dob'] ?? ''));
        $contact = trim((string) ($_POST['contact'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $departmentId = isset($_POST['department_id']) ? (int) $_POST['department_id'] : 0;
        $designationId = isset($_POST['designation_id']) ? (int) $_POST['designation_id'] : 0;
        $status = isset($_POST['status']) ? ((int) $_POST['status'] === 0 ? 0 : 1) : 1;

        if ($firstname === '' || $lastname === '' || $departmentId <= 0 || $designationId <= 0) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Please fill out all required employee fields.']);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Please enter a valid email address.']);
        }
        if ($dob !== '' && !is_valid_date($dob)) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Please enter a valid date of birth.']);
        }
        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            $gender = 'Male';
        }

        $fullname = trim($lastname . ', ' . $firstname . ($middlename !== '' ? ' ' . $middlename : ''));
        $fullname = ucwords(strtolower($fullname));
        $now = date('Y-m-d H:i:s');

        try {
            // Verify referenced department and designation exist
            $deptExists = (int) $this->conn->scalar('SELECT COUNT(*) FROM department_list WHERE id = ?', [$departmentId], 0);
            $desigExists = (int) $this->conn->scalar('SELECT COUNT(*) FROM designation_list WHERE id = ?', [$designationId], 0);
            if ($deptExists === 0 || $desigExists === 0) {
                return $this->jsonResp(['status' => 'failed', 'msg' => 'Selected department or designation does not exist.']);
            }

            if ($id === 0) {
                $prefix = date('Y');
                $existingCodes = $this->conn->queryAll(
                    'SELECT employee_code FROM employee_list WHERE employee_code LIKE ?',
                    [$prefix . '-%']
                );
                $maxSeq = 0;
                foreach ($existingCodes as $row) {
                    $parts = explode('-', (string) $row['employee_code'], 2);
                    if (isset($parts[1]) && ctype_digit($parts[1])) {
                        $maxSeq = max($maxSeq, (int) $parts[1]);
                    }
                }
                $employeeCode = sprintf('%s-%04d', $prefix, $maxSeq + 1);

                $employeeId = (int) $this->conn->insert(
                    'INSERT INTO employee_list (employee_code, department_id, designation_id, fullname, status, date_created, date_updated) '
                    . 'VALUES (?, ?, ?, ?, ?, ?, ?)',
                    [$employeeCode, $departmentId, $designationId, $fullname, $status, $now, $now]
                );
            } else {
                $existing = $this->conn->queryOne('SELECT id FROM employee_list WHERE id = ?', [$id]);
                if ($existing === null) {
                    return $this->jsonResp(['status' => 'failed', 'msg' => 'Employee record not found.'], 404);
                }
                $this->conn->execute(
                    'UPDATE employee_list SET department_id = ?, designation_id = ?, fullname = ?, status = ?, date_updated = ? WHERE id = ?',
                    [$departmentId, $designationId, $fullname, $status, $now, $id]
                );
                $employeeId = $id;
            }

            $metaFields = [
                'lastname' => $lastname,
                'firstname' => $firstname,
                'middlename' => $middlename,
                'gender' => $gender,
                'dob' => $dob,
                'contact' => $contact,
                'address' => $address,
                'email' => $email,
            ];

            $batch = [
                ['sql' => 'DELETE FROM employee_meta WHERE employee_id = ?', 'params' => [$employeeId]],
            ];
            foreach ($metaFields as $field => $value) {
                $batch[] = [
                    'sql' => 'INSERT INTO employee_meta (employee_id, meta_field, meta_value) VALUES (?, ?, ?)',
                    'params' => [$employeeId, $field, $value],
                ];
            }
            $this->conn->batch($batch);

            $extraMsg = '';
            if (isset($_FILES['avatar']) && !empty($_FILES['avatar']['name'])) {
                $destPath = base_app . 'uploads/employee-' . $employeeId . '.png';
                $uploadRes = validate_and_save_image($_FILES['avatar'], $destPath, 200, 200, true);
                if (!$uploadRes['ok']) {
                    $extraMsg = ' Note: Image upload skipped (' . $uploadRes['error'] . ')';
                }
            }

            $msg = ($id === 0
                ? 'New Employee was successfully added.'
                : "Employee's Details successfully updated.") . $extraMsg;
            $this->settings->set_flashdata('success', $msg);

            return $this->jsonResp(['status' => 'success', 'id' => $employeeId, 'msg' => $msg]);
        } catch (Throwable $e) {
            error_log('save_employee error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Saving employee details failed.'], 500);
        }
    }

    public function delete_employee(): string
    {
        $this->requirePost();
        require_auth_json([1, 2]);
        require_csrf_json();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Invalid employee ID.'], 400);
        }

        try {
            $this->conn->batch([
                ['sql' => 'DELETE FROM logs WHERE employee_id = ?', 'params' => [$id]],
                ['sql' => 'DELETE FROM employee_meta WHERE employee_id = ?', 'params' => [$id]],
                ['sql' => 'DELETE FROM employee_list WHERE id = ?', 'params' => [$id]],
            ]);
            $avatarFile = base_app . 'uploads/employee-' . $id . '.png';
            if (is_file($avatarFile)) {
                @unlink($avatarFile);
            }
            $this->settings->set_flashdata('success', 'Employee Details successfully deleted.');
            return $this->jsonResp(['status' => 'success']);
        } catch (Throwable $e) {
            error_log('delete_employee error: ' . $e->getMessage());
            return $this->jsonResp(['status' => 'failed', 'msg' => 'Unable to delete employee.'], 500);
        }
    }

    /**
     * Public gate pass endpoint for employee IN/OUT logging.
     */
    public function log_employee(): string
    {
        $this->requirePost();
        require_csrf_json();

        $employeeCode = trim((string) ($_POST['employee_code'] ?? ''));
        $type = isset($_POST['type']) ? (int) $_POST['type'] : 0;

        if ($employeeCode === '') {
            return $this->jsonResp([
                'status' => 'failed',
                'title' => 'Employee Code Required',
                'msg' => 'Please enter your employee code.',
            ]);
        }
        if (!in_array($type, [1, 2], true)) {
            return $this->jsonResp([
                'status' => 'failed',
                'title' => 'Invalid Log Type',
                'msg' => 'Please click In or Out to record your gate pass.',
            ]);
        }

        try {
            $emp = $this->conn->queryOne(
                'SELECT id, fullname, status FROM employee_list WHERE LOWER(employee_code) = LOWER(?) LIMIT 1',
                [$employeeCode]
            );

            if ($emp === null) {
                return $this->jsonResp([
                    'status' => 'failed',
                    'title' => 'Unknown Employee Code',
                    'msg' => 'No employee found matching that code.',
                ]);
            }
            if ((int) $emp['status'] !== 1) {
                return $this->jsonResp([
                    'status' => 'failed',
                    'title' => 'Inactive Employee',
                    'msg' => 'This employee record is currently inactive. Please contact HR.',
                ]);
            }

            $now = date('Y-m-d H:i:s');
            $this->conn->insert(
                'INSERT INTO logs (employee_id, type, date_created) VALUES (?, ?, ?)',
                [(int) $emp['id'], $type, $now]
            );

            if ($type === 1) {
                return $this->jsonResp([
                    'status' => 'success',
                    'title' => 'Successfully Logged In',
                    'msg' => 'Welcome, ' . $emp['fullname'] . ' (' . $now . ')',
                ]);
            }
            return $this->jsonResp([
                'status' => 'success',
                'title' => 'Successfully Logged Out',
                'msg' => 'Goodbye, ' . $emp['fullname'] . ' (' . $now . ')',
            ]);
        } catch (Throwable $e) {
            error_log('log_employee error: ' . $e->getMessage());
            return $this->jsonResp([
                'status' => 'failed',
                'title' => 'Logging Error',
                'msg' => 'Could not record employee log. Please try again.',
            ], 500);
        }
    }

    /**
     * Public gate pass endpoint for visitor IN/OUT logging.
     */
    public function log_visitor(): string
    {
        $this->requirePost();
        require_csrf_json();

        $name = trim((string) ($_POST['name'] ?? ''));
        $contact = trim((string) ($_POST['contact'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $purpose = trim((string) ($_POST['purpose'] ?? ''));
        $type = isset($_POST['type']) ? (int) $_POST['type'] : 0;

        if ($name === '' || $contact === '' || $purpose === '') {
            return $this->jsonResp([
                'status' => 'failed',
                'title' => 'Missing Details',
                'msg' => 'Please enter your Name, Contact #, and Purpose.',
            ]);
        }
        if (!in_array($type, [1, 2], true)) {
            return $this->jsonResp([
                'status' => 'failed',
                'title' => 'Invalid Log Type',
                'msg' => 'Please click In or Out to record your gate pass.',
            ]);
        }

        try {
            $now = date('Y-m-d H:i:s');
            $this->conn->insert(
                'INSERT INTO visitor_logs (name, contact, address, purpose, type, date_created) VALUES (?, ?, ?, ?, ?, ?)',
                [$name, $contact, $address, $purpose, $type, $now]
            );

            if ($type === 1) {
                return $this->jsonResp([
                    'status' => 'success',
                    'title' => 'Successfully Logged In',
                    'msg' => 'Welcome, ' . $name . ' (' . $now . ')',
                ]);
            }
            return $this->jsonResp([
                'status' => 'success',
                'title' => 'Successfully Logged Out',
                'msg' => 'Goodbye, ' . $name . ' (' . $now . ')',
            ]);
        } catch (Throwable $e) {
            error_log('log_visitor error: ' . $e->getMessage());
            return $this->jsonResp([
                'status' => 'failed',
                'title' => 'Logging Error',
                'msg' => 'Could not record visitor log. Please try again.',
            ], 500);
        }
    }
}

$master = new Master();
$action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';

switch ($action) {
    case 'save_department':
        echo $master->save_department();
        break;
    case 'delete_department':
        echo $master->delete_department();
        break;
    case 'save_designation':
        echo $master->save_designation();
        break;
    case 'delete_designation':
        echo $master->delete_designation();
        break;
    case 'save_employee':
        echo $master->save_employee();
        break;
    case 'delete_employee':
        echo $master->delete_employee();
        break;
    case 'log_employee':
        echo $master->log_employee();
        break;
    case 'log_visitor':
        echo $master->log_visitor();
        break;
    default:
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'failed', 'msg' => 'Unknown action.']);
        break;
}
