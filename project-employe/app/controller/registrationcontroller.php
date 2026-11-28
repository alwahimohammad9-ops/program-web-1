
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class RegistrationController extends Controller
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

        if (empty($_SESSION['csrf_registration'])) {
            $_SESSION['csrf_registration'] = bin2hex(random_bytes(32));
        }

        $this->view('auth/register', [
            'errors' => [],
            'data' => [],
            'success' => '',
            'csrfToken' => $_SESSION['csrf_registration']
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('register');
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_registration']) ||
            !hash_equals($_SESSION['csrf_registration'], $token)
        ) {
            http_response_code(403);
            die('Sesi tidak valid. Silakan muat ulang halaman.');
        }

        $data = [
            'institution_code' => strtoupper(trim($_POST['institution_code'] ?? '')),
            'employee_number' => trim($_POST['employee_number'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'gender' => trim($_POST['gender'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'position' => trim($_POST['position'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'password_confirmation' => $_POST['password_confirmation'] ?? ''
        ];

        $errors = [];

        if ($data['institution_code'] === '') {
            $errors[] = 'Kode sekolah wajib diisi.';
        }

        if ($data['employee_number'] === '' || strlen($data['employee_number']) > 30) {
            $errors[] = 'NIP/NUPTK wajib diisi, maksimal 30 karakter.';
        }

        if ($data['name'] === '' || mb_strlen($data['name']) > 100) {
            $errors[] = 'Nama lengkap wajib diisi, maksimal 100 karakter.';
        }

        if (!in_array($data['gender'], ['L', 'P'], true)) {
            $errors[] = 'Jenis kelamin wajib dipilih.';
        }

        if (strlen($data['phone']) > 20) {
            $errors[] = 'Nomor HP maksimal 20 karakter.';
        }

        if ($data['email'] !== '' &&
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }

        if (mb_strlen($data['position']) > 100) {
            $errors[] = 'Jabatan maksimal 100 karakter.';
        }

        if (strlen($data['username']) < 4 || strlen($data['username']) > 50) {
            $errors[] = 'Username harus 4 sampai 50 karakter.';
        }

        if (strlen($data['password']) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }

        if ($data['password'] !== $data['password_confirmation']) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        try {
            $db = Database::connect();
            $institution = null;

            if (empty($errors)) {
                $stmt = $db->prepare("
                    SELECT id, institution_name, institution_type
                    FROM institutions
                    WHERE institution_code = ?
                    AND status = 'active'
                    LIMIT 1
                ");

                $stmt->execute([$data['institution_code']]);
                $institution = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$institution) {
                    $errors[] = 'Kode sekolah tidak ditemukan atau sekolah tidak aktif.';
                } elseif (strtoupper($institution['institution_type']) === 'UNIVERSITAS') {
                    $errors[] = 'Institusi ini menggunakan pendaftaran Dosen, bukan Guru.';
                }
            }

            if (empty($errors)) {
                $stmt = $db->prepare("
                    SELECT COUNT(*)
                    FROM teachers
                    WHERE username = ?
                ");

                $stmt->execute([$data['username']]);

                if ((int)$stmt->fetchColumn() > 0) {
                    $errors[] = 'Username sudah digunakan.';
                }
            }

            if (empty($errors)) {
                $stmt = $db->prepare("
                    SELECT COUNT(*)
                    FROM teachers
                    WHERE institution_id = ?
                    AND employee_number = ?
                ");

                $stmt->execute([
                    $institution['id'],
                    $data['employee_number']
                ]);

                if ((int)$stmt->fetchColumn() > 0) {
                    $errors[] = 'NIP/NUPTK sudah terdaftar di sekolah tersebut.';
                }
            }

            if (empty($errors)) {
                $stmt = $db->prepare("
                    INSERT INTO teachers (
                        institution_id,
                        employee_number,
                        name,
                        gender,
                        phone,
                        email,
                        position,
                        username,
                        password,
                        account_status
                    ) VALUES (
                        :institution_id,
                        :employee_number,
                        :name,
                        :gender,
                        :phone,
                        :email,
                        :position,
                        :username,
                        :password,
                        'pending'
                    )
                ");

                $stmt->execute([
                    'institution_id' => $institution['id'],
                    'employee_number' => $data['employee_number'],
                    'name' => $data['name'],
                    'gender' => $data['gender'],
                    'phone' => $data['phone'] ?: null,
                    'email' => $data['email'] ?: null,
                    'position' => $data['position'] ?: null,
                    'username' => $data['username'],
                    'password' => password_hash(
                        $data['password'],
                        PASSWORD_DEFAULT
                    )
                ]);

                $_SESSION['csrf_registration'] = bin2hex(random_bytes(32));

                $this->view('auth/register', [
                    'errors' => [],
                    'data' => [],
                    'success' => 'Pendaftaran berhasil! Akun Anda menunggu persetujuan Admin ' .
                        $institution['institution_name'] . '. Anda belum dapat login sebelum disetujui.',
                    'csrfToken' => $_SESSION['csrf_registration']
                ]);

                return;
            }

        } catch (PDOException $e) {
            error_log('Registration error: ' . $e->getMessage());
            $errors[] = 'Pendaftaran gagal diproses. Silakan coba kembali.';
        }

        $safeData = $data;
        unset($safeData['password'], $safeData['password_confirmation']);

        $this->view('auth/register', [
            'errors' => $errors,
            'data' => $safeData,
            'success' => '',
            'csrfToken' => $_SESSION['csrf_registration']
        ]);
    }
}
