<?php
require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class TeacherPortalController extends Controller
{
    private function teacherContext()
    {
        if (empty($_SESSION['teacher'])) {
            $this->redirect('login');
            return null;
        }
        $u = $_SESSION['teacher'];
        $iid = (int)($u['institution_id'] ?? 0);
        $tid = (int)($u['id'] ?? 0);
        if ($iid < 1 || $tid < 1) {
            $this->redirect('logout');
            return null;
        }
        return [$u, $iid, $tid];
    }

    private function db()
    {
        return Database::connect();
    }

    private function csrf()
    {
        if (empty($_SESSION['teacher_portal_csrf'])) {
            $_SESSION['teacher_portal_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['teacher_portal_csrf'];
    }

    private function postGuard()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || empty($_SESSION['teacher_portal_csrf']) ||
            !hash_equals($_SESSION['teacher_portal_csrf'], $token)) {
            http_response_code(419);
            exit('Sesi formulir tidak valid. Muat ulang halaman.');
        }
    }

    private function notice($type, $message)
    {
        $_SESSION['teacher_portal_flash'] = compact('type', 'message');
    }

    private function back()
    {
        header('Location: index.php?route=teacher-portal');
        exit;
    }

    public function teacher()
    {
        if (!empty($_SESSION['admin']) || !empty($_SESSION['lecturer'])) {
            $this->redirect('login');
            return;
        }
        $data = $this->portalData('teacher');
        if ($data === null) return;
        if (strtoupper($data['user']['institution_type'] ?? '') === 'UNIVERSITAS') {
            $this->redirect('login');
            return;
        }
        $this->view('teacher-portal/index', $data);
    }

    public function lecturer()
    {
        if (empty($_SESSION['lecturer']) || !empty($_SESSION['admin']) || !empty($_SESSION['teacher'])) {
            $this->redirect('login');
            return;
        }
        $data = $this->portalData('lecturer');
        if ($data === null) return;
        if (strtoupper($data['user']['institution_type'] ?? '') !== 'UNIVERSITAS') {
            $this->redirect('login');
            return;
        }
        $this->view('lecturer-portal/index', $data);
    }

    private function portalData($sessionKey)
    {
        if (empty($_SESSION[$sessionKey])) {
            $this->redirect('login');
            return null;
        }
        $user = $_SESSION[$sessionKey];
        $iid = (int)($user['institution_id'] ?? 0);
        $tid = (int)($user['id'] ?? 0);
        if ($iid < 1 || $tid < 1) {
            $this->redirect('logout');
            return null;
        }

        $db = $this->db();
        $q = $db->prepare("SELECT id, subject_code, subject_name FROM subjects WHERE institution_id=? AND teacher_id=? ORDER BY subject_name");
        $q->execute([$iid, $tid]);
        $subjects = $q->fetchAll(PDO::FETCH_ASSOC);

        $q = $db->prepare("SELECT id, class_name, level, academic_year, capacity FROM classes WHERE institution_id=? AND homeroom_teacher_id=? ORDER BY class_name");
        $q->execute([$iid, $tid]);
        $classes = $q->fetchAll(PDO::FETCH_ASSOC);
        $classIds = array_map('intval', array_column($classes, 'id'));

        $students = $summary = $recent = [];
        if ($classIds) {
            $marks = implode(',', array_fill(0, count($classIds), '?'));
            $sql = "SELECT s.id,s.nim,s.name,s.major,s.semester,c.id class_id,c.class_name,c.level
                    FROM student_classes sc
                    JOIN students s ON s.id=sc.student_id AND s.institution_id=sc.institution_id
                    JOIN classes c ON c.id=sc.class_id AND c.institution_id=sc.institution_id
                    WHERE sc.institution_id=? AND c.id IN ($marks)
                    ORDER BY c.class_name,s.name LIMIT 500";
            $q = $db->prepare($sql);
            $q->execute(array_merge([$iid], $classIds));
            $students = $q->fetchAll(PDO::FETCH_ASSOC);

            $q = $db->prepare("SELECT status,COUNT(*) total FROM attendance WHERE institution_id=? AND class_id IN ($marks) AND attendance_date>=? AND attendance_date<? GROUP BY status");
            $q->execute(array_merge([$iid], $classIds, [date('Y-m-01'), date('Y-m-01', strtotime('+1 month'))]));
            $summary = $q->fetchAll(PDO::FETCH_ASSOC);

            $sql = "SELECT a.attendance_date,a.status,a.note,s.name student_name,c.class_name
                    FROM attendance a JOIN students s ON s.id=a.student_id AND s.institution_id=a.institution_id
                    JOIN classes c ON c.id=a.class_id AND c.institution_id=a.institution_id
                    WHERE a.institution_id=? AND a.class_id IN ($marks)
                    ORDER BY a.attendance_date DESC,a.id DESC LIMIT 10";
            $q = $db->prepare($sql);
            $q->execute(array_merge([$iid], $classIds));
            $recent = $q->fetchAll(PDO::FETCH_ASSOC);
        }

        $q = $db->prepare("SELECT * FROM teacher_attendance WHERE institution_id=? AND teacher_id=? AND attendance_date=? LIMIT 1");
        $q->execute([$iid, $tid, date('Y-m-d')]);
        $todayAttendance = $q->fetch(PDO::FETCH_ASSOC) ?: null;

        $q = $db->prepare("SELECT attendance_date,check_in,check_out,status,notes FROM teacher_attendance WHERE institution_id=? AND teacher_id=? ORDER BY attendance_date DESC,id DESC LIMIT 10");
        $q->execute([$iid, $tid]);
        $teacherHistory = $q->fetchAll(PDO::FETCH_ASSOC);

        $flash = $_SESSION['teacher_portal_flash'] ?? null;
        unset($_SESSION['teacher_portal_flash']);

        return [
            'user'=>$user, 'subjects'=>$subjects, 'classes'=>$classes,
            'classStudents'=>$students, 'attendanceSummary'=>$summary,
            'recentAttendance'=>$recent, 'totalSubjects'=>count($subjects),
            'totalClasses'=>count($classes), 'totalStudents'=>count($students),
            'todayTeacherAttendance'=>$todayAttendance,
            'teacherAttendanceHistory'=>$teacherHistory,
            'csrfToken'=>$this->csrf(), 'flash'=>$flash
        ];
    }

    public function checkIn()
    {
        $ctx = $this->teacherContext();
        if (!$ctx) return;
        $this->postGuard();
        [, $iid, $tid] = $ctx;
        $db = $this->db();
        $date = date('Y-m-d');
        $now = date('Y-m-d H:i:s');

        try {
            $q = $db->prepare("SELECT id,check_in FROM teacher_attendance WHERE institution_id=? AND teacher_id=? AND attendance_date=? LIMIT 1");
            $q->execute([$iid, $tid, $date]);
            $row = $q->fetch(PDO::FETCH_ASSOC);
            if ($row && $row['check_in']) {
                $this->notice('error', 'Anda sudah check-in hari ini.');
                $this->back();
            }
            if ($row) {
                $q = $db->prepare("UPDATE teacher_attendance SET check_in=?,status='HADIR' WHERE id=? AND institution_id=? AND teacher_id=?");
                $q->execute([$now, $row['id'], $iid, $tid]);
            } else {
                $q = $db->prepare("INSERT INTO teacher_attendance (institution_id,teacher_id,attendance_date,check_in,status) VALUES (?,?,?,?,'HADIR')");
                $q->execute([$iid, $tid, $date, $now]);
            }
            $this->notice('success', 'Check-in berhasil dicatat pukul ' . date('H:i', strtotime($now)) . '.');
        } catch (Throwable $e) {
            $this->notice('error', 'Check-in gagal disimpan. Pastikan tabel teacher_attendance sudah dibuat.');
        }
        $this->back();
    }

    public function checkOut()
    {
        $ctx = $this->teacherContext();
        if (!$ctx) return;
        $this->postGuard();
        [, $iid, $tid] = $ctx;
        $db = $this->db();
        $date = date('Y-m-d');
        $now = date('Y-m-d H:i:s');

        try {
            $q = $db->prepare("SELECT id,check_in,check_out FROM teacher_attendance WHERE institution_id=? AND teacher_id=? AND attendance_date=? LIMIT 1");
            $q->execute([$iid, $tid, $date]);
            $row = $q->fetch(PDO::FETCH_ASSOC);
            if (!$row || !$row['check_in']) {
                $this->notice('error', 'Lakukan check-in terlebih dahulu.');
                $this->back();
            }
            if ($row['check_out']) {
                $this->notice('error', 'Anda sudah check-out hari ini.');
                $this->back();
            }
            $q = $db->prepare("UPDATE teacher_attendance SET check_out=? WHERE id=? AND institution_id=? AND teacher_id=?");
            $q->execute([$now, $row['id'], $iid, $tid]);
            $this->notice('success', 'Check-out berhasil dicatat pukul ' . date('H:i', strtotime($now)) . '.');
        } catch (Throwable $e) {
            $this->notice('error', 'Check-out gagal disimpan.');
        }
        $this->back();
    }

    public function storeStudentAttendance()
    {
        $ctx = $this->teacherContext();
        if (!$ctx) return;
        $this->postGuard();
        [, $iid, $tid] = $ctx;

        $classId = (int)($_POST['class_id'] ?? 0);
        $date = (string)($_POST['attendance_date'] ?? '');
        $statuses = $_POST['status'] ?? [];
        $notes = $_POST['note'] ?? [];
        $parsed = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$parsed || $parsed->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
            $this->notice('error', 'Tanggal absensi tidak valid.');
            $this->back();
        }
        if (!is_array($statuses) || !$statuses) {
            $this->notice('error', 'Data absensi siswa kosong.');
            $this->back();
        }

        $db = $this->db();
        $q = $db->prepare("SELECT id FROM classes WHERE id=? AND institution_id=? AND homeroom_teacher_id=? LIMIT 1");
        $q->execute([$classId, $iid, $tid]);
        if (!$q->fetchColumn()) {
            $this->notice('error', 'Kelas bukan tanggung jawab Anda.');
            $this->back();
        }

        try {
            $db->beginTransaction();
            $validStudent = $db->prepare("SELECT s.id FROM student_classes sc JOIN students s ON s.id=sc.student_id AND s.institution_id=sc.institution_id WHERE sc.institution_id=? AND sc.class_id=? AND sc.student_id=? LIMIT 1");
            $find = $db->prepare("SELECT id FROM attendance WHERE institution_id=? AND class_id=? AND student_id=? AND attendance_date=? LIMIT 1");
            $update = $db->prepare("UPDATE attendance SET status=?,note=? WHERE id=? AND institution_id=?");
            $insert = $db->prepare("INSERT INTO attendance (institution_id,class_id,student_id,attendance_date,status,note) VALUES (?,?,?,?,?,?)");
            $allowed = ['HADIR','IZIN','SAKIT','ALPA'];
            $saved = 0;

            foreach ($statuses as $studentKey=>$rawStatus) {
                $sid = (int)$studentKey;
                $status = strtoupper(trim((string)$rawStatus));
                if ($sid < 1 || !in_array($status, $allowed, true)) continue;
                $validStudent->execute([$iid, $classId, $sid]);
                if (!$validStudent->fetchColumn()) continue;
                $note = trim((string)($notes[$sid] ?? ''));
                $note = $note === '' ? null : mb_substr($note, 0, 500);
                $find->execute([$iid, $classId, $sid, $date]);
                $existing = $find->fetchColumn();
                if ($existing) $update->execute([$status, $note, $existing, $iid]);
                else $insert->execute([$iid, $classId, $sid, $date, $status, $note]);
                $saved++;
            }
            if (!$saved) throw new RuntimeException('Tidak ada data siswa valid untuk disimpan.');
            $db->commit();
            $this->notice('success', "Absensi tersimpan untuk {$saved} siswa.");
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            $this->notice('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal menyimpan absensi. Periksa struktur tabel attendance.');
        }
        $this->back();
    }
}
