
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class AcademicController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();

        if (empty($_SESSION['csrf_academic'])) {
            $_SESSION['csrf_academic'] = bin2hex(random_bytes(32));
        }
    }

    private function guard()
    {
        if (empty($_SESSION['admin'])) {
            $this->redirect('login');
            exit;
        }

        if ($this->institutionId() <= 0) {
            http_response_code(403);
            exit('Institusi tidak valid.');
        }
    }

    private function institutionId()
    {
        return (int)($_SESSION['admin']['institution_id'] ?? 0);
    }

    private function csrfValid()
    {
        $token = $_POST['csrf_token'] ?? '';

        return is_string($token)
            && isset($_SESSION['csrf_academic'])
            && hash_equals($_SESSION['csrf_academic'], $token);
    }

    private function verifyPost()
    {
        $this->guard();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }

        if (!$this->csrfValid()) {
            $this->setFlash('error', 'Sesi formulir tidak valid. Silakan coba kembali.');
            $this->redirect('academic');
            exit;
        }
    }

    private function setFlash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    private function finish($type = 'success', $message = 'Data berhasil diproses.')
    {
        $this->setFlash($type, $message);
        $this->redirect('academic');
        exit;
    }

    private function validTeacher($teacherId)
    {
        if ((int)$teacherId === 0) {
            return true;
        }

        $stmt = $this->db->prepare("
            SELECT id
            FROM teachers
            WHERE id = ?
              AND institution_id = ?
              AND account_status = 'active'
            LIMIT 1
        ");

        $stmt->execute([
            (int)$teacherId,
            $this->institutionId()
        ]);

        return (bool)$stmt->fetchColumn();
    }

    private function validStudent($studentId)
    {
        $stmt = $this->db->prepare("
            SELECT id
            FROM students
            WHERE id = ?
              AND institution_id = ?
            LIMIT 1
        ");

        $stmt->execute([
            $studentId,
            $this->institutionId()
        ]);

        return (bool)$stmt->fetchColumn();
    }

    private function validSubject($subjectId)
    {
        $stmt = $this->db->prepare("
            SELECT id
            FROM subjects
            WHERE id = ?
              AND institution_id = ?
            LIMIT 1
        ");

        $stmt->execute([
            $subjectId,
            $this->institutionId()
        ]);

        return (bool)$stmt->fetchColumn();
    }

    public function index()
    {
        $this->guard();

        $institutionId = $this->institutionId();

        $stmt = $this->db->prepare("
            SELECT id, nim, name
            FROM students
            WHERE institution_id = ?
            ORDER BY name ASC
        ");

        $stmt->execute([$institutionId]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("
            SELECT id, name
            FROM teachers
            WHERE institution_id = ?
              AND account_status = 'active'
            ORDER BY name ASC
        ");

        $stmt->execute([$institutionId]);
        $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("
            SELECT
                s.*,
                t.name AS teacher_name
            FROM subjects s
            LEFT JOIN teachers t
                ON t.id = s.teacher_id
                AND t.institution_id = s.institution_id
            WHERE s.institution_id = ?
            ORDER BY s.id DESC
        ");

        $stmt->execute([$institutionId]);
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("
            SELECT
                ar.*,
                st.name AS student_name,
                st.nim,
                su.subject_name
            FROM academic_records ar
            INNER JOIN students st
                ON st.id = ar.student_id
                AND st.institution_id = ar.institution_id
            INNER JOIN subjects su
                ON su.id = ar.subject_id
                AND su.institution_id = ar.institution_id
            WHERE ar.institution_id = ?
            ORDER BY ar.id DESC
        ");

        $stmt->execute([$institutionId]);
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $editSubject = null;
        $editRecord = null;

        if (isset($_GET['edit_subject'])) {
            $stmt = $this->db->prepare("
                SELECT
                    s.*,
                    t.name AS teacher_name
                FROM subjects s
                LEFT JOIN teachers t
                    ON t.id = s.teacher_id
                    AND t.institution_id = s.institution_id
                WHERE s.id = ?
                  AND s.institution_id = ?
                LIMIT 1
            ");

            $stmt->execute([
                (int)$_GET['edit_subject'],
                $institutionId
            ]);

            $editSubject = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        if (isset($_GET['edit_record'])) {
            $stmt = $this->db->prepare("
                SELECT *
                FROM academic_records
                WHERE id = ?
                  AND institution_id = ?
                LIMIT 1
            ");

            $stmt->execute([
                (int)$_GET['edit_record'],
                $institutionId
            ]);

            $editRecord = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        $this->view('academic/index', [
            'students' => $students,
            'teachers' => $teachers,
            'subjects' => $subjects,
            'records' => $records,
            'editSubject' => $editSubject,
            'editRecord' => $editRecord,
            'institution' => $_SESSION['admin']['institution_name']
                ?? 'Institusi Pendidikan'
        ]);
    }

    public function storeSubject()
    {
        $this->verifyPost();

        $code = trim($_POST['subject_code'] ?? '');
        $name = trim($_POST['subject_name'] ?? '');
        $teacherId = (int)($_POST['teacher_id'] ?? 0);

        if ($name === '') {
            $this->finish('error', 'Nama mata pelajaran wajib diisi.');
        }

        if (!$this->validTeacher($teacherId)) {
            $this->finish('error', 'Guru pengampu tidak valid atau belum disetujui Admin.');
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO subjects
                (
                    institution_id,
                    subject_code,
                    subject_name,
                    teacher_id
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $this->institutionId(),
                $code,
                $name,
                $teacherId > 0 ? $teacherId : null
            ]);

            $this->finish('success', 'Mata pelajaran berhasil ditambahkan.');

        } catch (Throwable $e) {
            error_log('Academic storeSubject: ' . $e->getMessage());
            $this->finish('error', 'Mata pelajaran gagal ditambahkan.');
        }
    }

    public function updateSubject()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);
        $code = trim($_POST['subject_code'] ?? '');
        $name = trim($_POST['subject_name'] ?? '');
        $teacherId = (int)($_POST['teacher_id'] ?? 0);

        if ($id <= 0 || $name === '') {
            $this->finish('error', 'Data mata pelajaran tidak lengkap.');
        }

        if (!$this->validTeacher($teacherId)) {
            $this->finish('error', 'Guru pengampu tidak valid atau belum disetujui Admin.');
        }

        try {
            $stmt = $this->db->prepare("
                UPDATE subjects
                SET
                    subject_code = ?,
                    subject_name = ?,
                    teacher_id = ?
                WHERE id = ?
                  AND institution_id = ?
            ");

            $stmt->execute([
                $code,
                $name,
                $teacherId > 0 ? $teacherId : null,
                $id,
                $this->institutionId()
            ]);

            $this->finish('success', 'Mata pelajaran berhasil diperbarui.');

        } catch (Throwable $e) {
            error_log('Academic updateSubject: ' . $e->getMessage());
            $this->finish('error', 'Mata pelajaran gagal diperbarui.');
        }
    }

    public function deleteSubject()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);

        try {
            $stmt = $this->db->prepare("
                DELETE FROM subjects
                WHERE id = ?
                  AND institution_id = ?
            ");

            $stmt->execute([
                $id,
                $this->institutionId()
            ]);

            $this->finish('success', 'Mata pelajaran berhasil dihapus.');

        } catch (PDOException $e) {
            $this->finish(
                'error',
                'Mata pelajaran tidak dapat dihapus karena masih digunakan dalam data akademik.'
            );
        }
    }

    public function storeRecord()
    {
        $this->verifyPost();

        $studentId = (int)($_POST['student_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $semester = (int)($_POST['semester'] ?? 0);
        $year = trim($_POST['academic_year'] ?? '');
        $score = $_POST['score'] ?? '';
        $grade = trim($_POST['grade'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (
            !$this->validStudent($studentId) ||
            !$this->validSubject($subjectId)
        ) {
            $this->finish('error', 'Siswa atau mata pelajaran tidak valid.');
        }

        if (
            !in_array($semester, [1, 2], true) ||
            !is_numeric($score) ||
            (float)$score < 0 ||
            (float)$score > 100 ||
            $year === '' ||
            $grade === ''
        ) {
            $this->finish('error', 'Periksa kembali semester, tahun ajaran, nilai, dan predikat.');
        }

        $stmt = $this->db->prepare("
            INSERT INTO academic_records
            (
                institution_id,
                student_id,
                subject_id,
                semester,
                academic_year,
                score,
                grade,
                description
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $this->institutionId(),
            $studentId,
            $subjectId,
            $semester,
            $year,
            (float)$score,
            $grade,
            $description
        ]);

        $this->finish('success', 'Nilai akademik berhasil ditambahkan.');
    }

    public function updateRecord()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);
        $studentId = (int)($_POST['student_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $semester = (int)($_POST['semester'] ?? 0);
        $year = trim($_POST['academic_year'] ?? '');
        $score = $_POST['score'] ?? '';
        $grade = trim($_POST['grade'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (
            $id <= 0 ||
            !$this->validStudent($studentId) ||
            !$this->validSubject($subjectId)
        ) {
            $this->finish('error', 'Data akademik tidak valid.');
        }

        if (
            !in_array($semester, [1, 2], true) ||
            !is_numeric($score) ||
            (float)$score < 0 ||
            (float)$score > 100 ||
            $year === '' ||
            $grade === ''
        ) {
            $this->finish('error', 'Periksa kembali data nilai.');
        }

        $stmt = $this->db->prepare("
            UPDATE academic_records
            SET
                student_id = ?,
                subject_id = ?,
                semester = ?,
                academic_year = ?,
                score = ?,
                grade = ?,
                description = ?
            WHERE id = ?
              AND institution_id = ?
        ");

        $stmt->execute([
            $studentId,
            $subjectId,
            $semester,
            $year,
            (float)$score,
            $grade,
            $description,
            $id,
            $this->institutionId()
        ]);

        $this->finish('success', 'Nilai akademik berhasil diperbarui.');
    }

    public function deleteRecord()
    {
        $this->verifyPost();

        $stmt = $this->db->prepare("
            DELETE FROM academic_records
            WHERE id = ?
              AND institution_id = ?
        ");

        $stmt->execute([
            (int)($_POST['id'] ?? 0),
            $this->institutionId()
        ]);

        $this->finish('success', 'Data nilai berhasil dihapus.');
    }
}
