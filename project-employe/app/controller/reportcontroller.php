
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class ReportController extends Controller
{
    public function index()
    {
        if (empty($_SESSION['admin']['institution_id'])) {
            $this->redirect('login');
        }

        $institutionId = (int)$_SESSION['admin']['institution_id'];

        $db = Database::connect();

        // FILTER PERIODE
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        $dateValid =
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) &&
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) &&
            $startDate <= $endDate &&
            checkdate(
                (int)substr($startDate, 5, 2),
                (int)substr($startDate, 8, 2),
                (int)substr($startDate, 0, 4)
            ) &&
            checkdate(
                (int)substr($endDate, 5, 2),
                (int)substr($endDate, 8, 2),
                (int)substr($endDate, 0, 4)
            );

        if (!$dateValid) {
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-d');
        }

        // TOTAL SISWA
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM students
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $totalStudents = (int)$stmt->fetchColumn();

        // TOTAL GURU
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM teachers
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $totalTeachers = (int)$stmt->fetchColumn();

        // TOTAL KELAS
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM classes
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $totalClasses = (int)$stmt->fetchColumn();

        // LAPORAN SISWA
        $stmt = $db->prepare("
            SELECT nim, name, major, semester, gpa, student_type
            FROM students
            WHERE institution_id = ?
            ORDER BY name ASC
        ");
        $stmt->execute([$institutionId]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // LAPORAN GURU
        $stmt = $db->prepare("
            SELECT employee_number, name, gender,
                   phone, email, position
            FROM teachers
            WHERE institution_id = ?
            ORDER BY name ASC
        ");
        $stmt->execute([$institutionId]);
        $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // LAPORAN KELAS
        $stmt = $db->prepare("
            SELECT class_name, level, academic_year, capacity
            FROM classes
            WHERE institution_id = ?
            ORDER BY class_name ASC
        ");
        $stmt->execute([$institutionId]);
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // LAPORAN AKADEMIK
        $stmt = $db->prepare("
            SELECT
                COUNT(*) AS total_records,
                AVG(score) AS average_score,
                COUNT(DISTINCT student_id) AS total_students
            FROM academic_records
            WHERE institution_id = ?
        ");
        $stmt->execute([$institutionId]);
        $academicSummary = $stmt->fetch(PDO::FETCH_ASSOC);

        // REKAP KEHADIRAN
        $stmt = $db->prepare("
            SELECT
                status,
                COUNT(*) AS total
            FROM attendance
            WHERE institution_id = ?
            AND attendance_date BETWEEN ? AND ?
            GROUP BY status
        ");
        $stmt->execute([
            $institutionId,
            $startDate,
            $endDate
        ]);
        $attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // LAPORAN KEUANGAN
        $stmt = $db->prepare("
            SELECT
                transaction_type,
                COUNT(*) AS total_transactions,
                SUM(amount) AS total_amount
            FROM finance_transactions
            WHERE institution_id = ?
            AND transaction_date BETWEEN ? AND ?
            GROUP BY transaction_type
        ");
        $stmt->execute([
            $institutionId,
            $startDate,
            $endDate
        ]);
        $finance = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // TOTAL PEMBAYARAN
        $stmt = $db->prepare("
            SELECT
                COUNT(*) AS total_payments,
                COALESCE(SUM(amount), 0) AS total_amount
            FROM student_payments
            WHERE institution_id = ?
            AND payment_date BETWEEN ? AND ?
        ");
        $stmt->execute([
            $institutionId,
            $startDate,
            $endDate
        ]);
        $paymentSummary = $stmt->fetch(PDO::FETCH_ASSOC);

        // STATUS TAGIHAN
        $stmt = $db->prepare("
            SELECT
                status,
                COUNT(*) AS total_invoices,
                COALESCE(SUM(total_amount), 0) AS total_amount
            FROM student_invoices
            WHERE institution_id = ?
            GROUP BY status
        ");
        $stmt->execute([$institutionId]);
        $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // DATA INSTITUSI
        $stmt = $db->prepare("
            SELECT institution_name, institution_type,
                   profile_photo
            FROM institutions
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$institutionId]);
        $institution = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->view('reports/index', [
            'institution' => $institution,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalClasses' => $totalClasses,
            'students' => $students,
            'teachers' => $teachers,
            'classes' => $classes,
            'academicSummary' => $academicSummary,
            'attendance' => $attendance,
            'finance' => $finance,
            'paymentSummary' => $paymentSummary,
            'invoices' => $invoices
        ]);
    }
}
