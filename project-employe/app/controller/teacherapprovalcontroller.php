
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class TeacherApprovalController extends Controller
{
    private function requireAdmin()
    {
        if (empty($_SESSION['admin']['institution_id'])) {
            $this->redirect('login');
            exit;
        }

        return (int) $_SESSION['admin']['institution_id'];
    }

    public function index()
    {
        $institutionId = $this->requireAdmin();
        $db = Database::connect();

        if (empty($_SESSION['csrf_teacher_approval'])) {
            $_SESSION['csrf_teacher_approval'] = bin2hex(random_bytes(32));
        }

        $stmt = $db->prepare("
            SELECT
                id,
                employee_number,
                name,
                gender,
                phone,
                email,
                position,
                username,
                created_at,
                account_status
            FROM teachers
            WHERE institution_id = ?
            AND account_status = 'pending'
            ORDER BY created_at DESC
        ");

        $stmt->execute([$institutionId]);

        $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('teacher/approval', [
            'teachers' => $teachers,
            'csrfToken' => $_SESSION['csrf_teacher_approval']
        ]);
    }

    public function approve()
    {
        $institutionId = $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('teacher-approvals');
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_teacher_approval']) ||
            !hash_equals($_SESSION['csrf_teacher_approval'], $token)
        ) {
            $this->flash('error', 'Sesi tidak valid. Silakan muat ulang halaman.');
            $this->redirect('teacher-approvals');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->flash('error', 'Data Guru tidak valid.');
            $this->redirect('teacher-approvals');
            return;
        }

        $db = Database::connect();

        $stmt = $db->prepare("
            UPDATE teachers
            SET account_status = 'active'
            WHERE id = ?
            AND institution_id = ?
            AND account_status = 'pending'
        ");

        $stmt->execute([$id, $institutionId]);

        if ($stmt->rowCount() > 0) {
            $this->flash('success', 'Pendaftaran Guru berhasil disetujui. Akun sekarang dapat digunakan untuk login.');
        } else {
            $this->flash('error', 'Pendaftaran tidak ditemukan atau sudah diproses.');
        }

        $this->redirect('teacher-approvals');
    }

    public function reject()
    {
        $institutionId = $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('teacher-approvals');
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_teacher_approval']) ||
            !hash_equals($_SESSION['csrf_teacher_approval'], $token)
        ) {
            $this->flash('error', 'Sesi tidak valid. Silakan muat ulang halaman.');
            $this->redirect('teacher-approvals');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->flash('error', 'Data Guru tidak valid.');
            $this->redirect('teacher-approvals');
            return;
        }

        $db = Database::connect();

        $stmt = $db->prepare("
            UPDATE teachers
            SET account_status = 'rejected'
            WHERE id = ?
            AND institution_id = ?
            AND account_status = 'pending'
        ");

        $stmt->execute([$id, $institutionId]);

        if ($stmt->rowCount() > 0) {
            $this->flash('success', 'Pendaftaran Guru berhasil ditolak.');
        } else {
            $this->flash('error', 'Pendaftaran tidak ditemukan atau sudah diproses.');
        }

        $this->redirect('teacher-approvals');
    }
}
