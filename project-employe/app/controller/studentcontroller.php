
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../models/student.php';

class StudentController extends Controller
{
    private $student;
    private $institutionId;
    private $studentType;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin']['institution_id'])) {
            $this->redirect('login');
        }

        $this->institutionId = (int) $_SESSION['admin']['institution_id'];

        $this->student = new Student();

        $this->studentType = $this->student
            ->getStudentType($this->institutionId);
    }
    public function index()
    {
        $students = $this->student->all($this->institutionId);

        $label = $this->studentType === 'MAHASISWA'
            ? 'Data Mahasiswa'
            : 'Data Siswa';

        $this->view('student/index', [
            'students' => $students,
            'pageTitle' => $label
        ]);
    }
    public function create()
    {
        $student = [
            'nim' => '',
            'name' => '',
            'major' => '',
            'semester' => 1,
            'gpa' => '0.00'
        ];

        $this->view('student/create', [
            'student' => $student,
            'errors' => [],
            'pageTitle' => $this->studentType === 'MAHASISWA'
                ? 'Tambah Mahasiswa'
                : 'Tambah Siswa'
        ]);
    }
    public function store()
    {
        $data = $this->getInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(422);

            $this->view('student/create', [
                'student' => $data,
                'errors' => $errors
            ]);
            return;
        }

        try {
            $this->student->create(
                $data,
                $this->institutionId,
                $this->studentType
            );

            $this->flash('success', 'Data berhasil ditambahkan.');
            $this->redirect('students');

        } catch (PDOException $e) {
            $errors['general'] = $e->getCode() == '23000'
                ? 'NIM/NIS sudah terdaftar.'
                : 'Gagal menyimpan data.';

            http_response_code(422);

            $this->view('student/create', [
                'student' => $data,
                'errors' => $errors
            ]);
        }
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $student = $this->student->find(
            $id,
            $this->institutionId
        );

        if (!$student) {
            $this->flash('error', 'Data tidak ditemukan.');
            $this->redirect('students');
        }

        $this->view('student/edit', [
            'student' => $student,
            'errors' => []
        ]);
    }
    public function update()
    {
        $id = (int) ($_POST['id'] ?? 0);

        $student = $this->student->find(
            $id,
            $this->institutionId
        );

        if (!$student) {
            $this->flash('error', 'Data tidak ditemukan.');
            $this->redirect('students');
        }

        $data = $this->getInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            http_response_code(422);

            $student = array_merge($student, $data);

            $this->view('student/edit', [
                'student' => $student,
                'errors' => $errors
            ]);
            return;
        }

        try {
            $this->student->update(
                $id,
                $data,
                $this->institutionId
            );

            $this->flash('success', 'Data berhasil diperbarui.');
            $this->redirect('students');

        } catch (PDOException $e) {
            $errors['general'] = $e->getCode() == '23000'
                ? 'NIM/NIS sudah digunakan.'
                : 'Gagal memperbarui data.';

            $this->view('student/edit', [
                'student' => array_merge($student, $data),
                'errors' => $errors
            ]);
        }
    }
    public function destroy()
    {
        $id = (int) ($_POST['id'] ?? 0);

        $deleted = $this->student->delete(
            $id,
            $this->institutionId
        );

        if (!$deleted) {
            $this->flash('error', 'Data tidak ditemukan atau gagal dihapus.');
        } else {
            $this->flash('success', 'Data berhasil dihapus.');
        }

        $this->redirect('students');
    }
    private function getInput()
    {
        return [
            'nim' => trim($_POST['nim'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'major' => trim($_POST['major'] ?? ''),
            'semester' => trim($_POST['semester'] ?? ''),
            'gpa' => trim($_POST['gpa'] ?? '')
        ];
    }
    private function validate($data)
    {
        $errors = [];

        if ($data['nim'] === '') {
            $errors['nim'] = 'NIM/NIS wajib diisi.';
        } elseif (strlen($data['nim']) > 15) {
            $errors['nim'] = 'NIM/NIS maksimal 15 karakter.';
        }

        if ($data['name'] === '') {
            $errors['name'] = 'Nama wajib diisi.';
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'Nama maksimal 100 karakter.';
        }

        if ($data['major'] === '') {
            $errors['major'] = 'Jurusan wajib diisi.';
        } elseif (strlen($data['major']) > 100) {
            $errors['major'] = 'Jurusan maksimal 100 karakter.';
        }

        if (
            filter_var($data['semester'], FILTER_VALIDATE_INT) === false ||
            (int) $data['semester'] < 1 ||
            (int) $data['semester'] > 14
        ) {
            $errors['semester'] = 'Semester harus 1 sampai 14.';
        }

        if (
            !is_numeric($data['gpa']) ||
            (float) $data['gpa'] < 0 ||
            (float) $data['gpa'] > 4
        ) {
            $errors['gpa'] = 'Nilai harus 0.00 sampai 4.00.';
        }

        return $errors;
    }
}
