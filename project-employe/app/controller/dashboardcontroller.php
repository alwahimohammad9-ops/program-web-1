
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class DashboardController extends Controller
{
    public function index()
    {
        if (empty($_SESSION['admin'])) {
            $this->redirect('login');
        }

        $admin = $_SESSION['admin'];
        $institutionId = (int)($admin['institution_id'] ?? 0);

        $db = Database::connect();

        // Ambil data institusi
        $stmt = $db->prepare("
            SELECT *
            FROM institutions
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$institutionId]);

        $institution = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$institution) {
            $this->flash('error', 'Data institusi tidak ditemukan.');
            $this->redirect('login');
        }

        // Total siswa / mahasiswa
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM students
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $totalStudents = (int)$stmt->fetchColumn();

        // Total guru / dosen
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM teachers
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $totalTeachers = (int)$stmt->fetchColumn();

        // Total kelas
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM classes
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $totalClasses = (int)$stmt->fetchColumn();

        // Jenis institusi
        $institutionType = strtoupper(
            $institution['institution_type'] ?? 'SD'
        );

        $studentLabel = $institutionType === 'UNIVERSITAS'
            ? 'Mahasiswa' : 'Siswa';

        $teacherLabel = $institutionType === 'UNIVERSITAS'
            ? 'Dosen' : 'Guru';

        // Tampilkan dashboard
        $this->view('dashboard/index', [
            'institution' => $institution,
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalClasses' => $totalClasses,
            'studentLabel' => $studentLabel,
            'teacherLabel' => $teacherLabel
        ]);
    }
}
