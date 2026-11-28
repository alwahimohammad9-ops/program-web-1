
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class LoginController extends Controller
{
    public function index()
    {
        if (!empty($_SESSION['admin'])) {
            $this->redirect('dashboard');
            return;
        }

        if (!empty($_SESSION['teacher'])) {
            $this->redirect('teacher-portal');
            return;
        }

        if (!empty($_SESSION['lecturer'])) {
            $this->redirect('lecturer-portal');
            return;
        }

        $this->view('auth/login', [
            'error' => ''
        ]);
    }

    public function authenticate()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['login_role'] ?? 'admin';

        if ($username === '' || $password === '') {
            $this->view('auth/login', [
                'error' => 'Username dan password wajib diisi.'
            ]);
            return;
        }

        if (!in_array($role, ['admin', 'teacher', 'lecturer'], true)) {
            $this->view('auth/login', [
                'error' => 'Jenis akun tidak valid.'
            ]);
            return;
        }

        try {
            $db = Database::connect();

            // LOGIN ADMIN
            if ($role === 'admin') {
                $sql = "SELECT
                            admins.id,
                            admins.username,
                            admins.password,
                            admins.institution_id,
                            institutions.institution_name,
                            institutions.institution_type
                        FROM admins
                        INNER JOIN institutions
                            ON admins.institution_id = institutions.id
                        WHERE admins.username = :username
                        AND institutions.status = 'active'
                        LIMIT 1";

                $stmt = $db->prepare($sql);
                $stmt->execute(['username' => $username]);
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($admin && password_verify($password, $admin['password'])) {
                    session_regenerate_id(true);

                    unset($_SESSION['teacher'], $_SESSION['lecturer']);

                    $_SESSION['admin'] = [
                        'id' => (int)$admin['id'],
                        'username' => $admin['username'],
                        'institution_id' => (int)$admin['institution_id'],
                        'institution_name' => $admin['institution_name'],
                        'institution_type' => strtoupper($admin['institution_type'])
                    ];

                    $this->redirect('dashboard');
                    return;
                }
            }

            // LOGIN GURU / DOSEN
            if ($role === 'teacher' || $role === 'lecturer') {
                $sql = "SELECT
                            t.id,
                            t.institution_id,
                            t.employee_number,
                            t.name,
                            t.gender,
                            t.email,
                            t.phone,
                            t.position,
                            t.username,
                            t.password,
                            t.account_status,
                            i.institution_name,
                            i.institution_type
                        FROM teachers t
                        INNER JOIN institutions i
                            ON t.institution_id = i.id
                        WHERE t.username = :username
                        AND i.status = 'active'
                        AND t.account_status = 'active'
                        LIMIT 1";

                $stmt = $db->prepare($sql);
                $stmt->execute(['username' => $username]);
                $person = $stmt->fetch(PDO::FETCH_ASSOC);

                $institutionType = strtoupper(
                    $person['institution_type'] ?? ''
                );

                $correctRole = $role === 'lecturer'
                    ? $institutionType === 'UNIVERSITAS'
                    : $institutionType !== 'UNIVERSITAS';

                if (
                    $person &&
                    $correctRole &&
                    !empty($person['password']) &&
                    password_verify($password, $person['password'])
                ) {
                    session_regenerate_id(true);

                    unset($_SESSION['admin'], $_SESSION['teacher'], $_SESSION['lecturer']);

                    $sessionData = [
                        'id' => (int)$person['id'],
                        'institution_id' => (int)$person['institution_id'],
                        'employee_number' => $person['employee_number'],
                        'name' => $person['name'],
                        'gender' => $person['gender'],
                        'email' => $person['email'],
                        'phone' => $person['phone'],
                        'position' => $person['position'],
                        'username' => $person['username'],
                        'institution_name' => $person['institution_name'],
                        'institution_type' => $institutionType
                    ];

                    if ($role === 'lecturer') {
                        $_SESSION['lecturer'] = $sessionData;
                        $this->redirect('lecturer-portal');
                    } else {
                        $_SESSION['teacher'] = $sessionData;
                        $this->redirect('teacher-portal');
                    }

                    return;
                }
            }

            $this->view('auth/login', [
                'error' => 'Username, password, atau jenis akun tidak sesuai.'
            ]);

        } catch (PDOException $e) {
            error_log('Login error: ' . $e->getMessage());

            $this->view('auth/login', [
                'error' => 'Terjadi kesalahan saat mengakses database.'
            ]);
        }
    }

    public function logout()
    {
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

        $this->redirect('login');
    }
}
