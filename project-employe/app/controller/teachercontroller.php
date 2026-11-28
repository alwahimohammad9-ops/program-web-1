
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../models/teacher.php';

class TeacherController extends Controller
{
    private $teacher;

    public function __construct()
    {
        $this->teacher = new Teacher();
    }

    private function institutionId()
    {
        return (int) ($_SESSION['admin']['institution_id'] ?? 0);
    }

    // HALAMAN DAFTAR
    public function index()
    {
        $institutionId = $this->institutionId();

        $teachers = $this->teacher->all($institutionId);

        $this->view('teacher/index', [
            'teachers' => $teachers,
            'institution' => $_SESSION['admin']['institution_name'] ?? 'Institusi Pendidikan'
        ]);
    }

    // HALAMAN TAMBAH
    public function create()
    {
        $this->view('teacher/create', [
            'teacher' => [],
            'errors' => []
        ]);
    }

    // SIMPAN DATA DAN BUAT AKUN
    public function store()
    {
        $data = $this->getInput();
        $data['institution_id'] = $this->institutionId();

        if ($data['institution_id'] <= 0) {
            die('Institusi admin tidak ditemukan.');
        }

        $errors = $this->validate($data, true);

        if (!empty($errors)) {
            $this->view('teacher/create', [
                'teacher' => $data,
                'errors' => $errors
            ]);
            return;
        }

        if ($this->teacher->usernameExists($data['username'])) {
            $this->view('teacher/create', [
                'teacher' => $data,
                'errors' => ['Username sudah digunakan. Silakan pilih username lain.']
            ]);
            return;
        }

        try {
            // Password disimpan dalam bentuk hash
            $data['password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );

            unset($data['password_confirmation']);

            $this->teacher->create($data);

            $this->flash('success', 'Data dan akun Guru/Dosen berhasil dibuat.');
            $this->redirect('teachers');

        } catch (PDOException $e) {
            $this->view('teacher/create', [
                'teacher' => $data,
                'errors' => ['Data gagal disimpan. Periksa kembali username atau nomor pegawai.']
            ]);
        }
    }

    // HALAMAN EDIT
    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $teacher = $this->teacher->find(
            $id,
            $this->institutionId()
        );

        if (!$teacher) {
            $this->redirect('teachers');
            return;
        }

        $this->view('teacher/edit', [
            'teacher' => $teacher,
            'errors' => []
        ]);
    }

    // PERBARUI DATA DAN AKUN
    public function update()
    {
        $id = (int) ($_POST['id'] ?? 0);

        $data = $this->getInput();

        $institutionId = $this->institutionId();

        $teacher = $this->teacher->find($id, $institutionId);

        if (!$teacher) {
            $this->redirect('teachers');
            return;
        }

        $errors = $this->validate($data, false);

        if (!empty($errors)) {
            $this->view('teacher/edit', [
                'teacher' => array_merge($teacher, $data, ['id' => $id]),
                'errors' => $errors
            ]);
            return;
        }

        if ($this->teacher->usernameExists($data['username'], $id)) {
            $this->view('teacher/edit', [
                'teacher' => array_merge($teacher, $data, ['id' => $id]),
                'errors' => ['Username sudah digunakan oleh akun lain.']
            ]);
            return;
        }

        try {
            // Password lama dipertahankan jika tidak diisi
            if ($data['password'] !== '') {
                $data['password'] = password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                );
            } else {
                $data['password'] = '';
            }

            unset($data['password_confirmation']);

            $this->teacher->update(
                $id,
                $institutionId,
                $data
            );

            $this->flash('success', 'Data Guru/Dosen berhasil diperbarui.');
            $this->redirect('teachers');

        } catch (PDOException $e) {
            $this->view('teacher/edit', [
                'teacher' => array_merge($teacher, $data, ['id' => $id]),
                'errors' => ['Gagal memperbarui data. Periksa kembali informasi yang dimasukkan.']
            ]);
        }
    }

    // HAPUS DATA
    public function destroy()
    {
        $id = (int) ($_POST['id'] ?? 0);

        $this->teacher->delete(
            $id,
            $this->institutionId()
        );

        $this->flash('success', 'Data Guru/Dosen berhasil dihapus.');
        $this->redirect('teachers');
    }

    // MENGAMBIL INPUT FORM
    private function getInput()
    {
        return [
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
    }

    // VALIDASI DATA
    private function validate($data, $isCreate = true)
    {
        $errors = [];

        if ($data['employee_number'] === '') {
            $errors[] = 'Nomor pegawai wajib diisi.';
        }

        if ($data['name'] === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }

        if (!in_array($data['gender'], ['L', 'P'], true)) {
            $errors[] = 'Jenis kelamin tidak valid.';
        }

        if ($data['position'] === '') {
            $errors[] = 'Jabatan wajib diisi.';
        }

        if ($data['username'] === '') {
            $errors[] = 'Username wajib diisi.';
        } elseif (strlen($data['username']) < 4 || strlen($data['username']) > 50) {
            $errors[] = 'Username harus terdiri dari 4 sampai 50 karakter.';
        }

        if ($data['email'] !== '' &&
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }

        if ($isCreate || $data['password'] !== '') {

            if (strlen($data['password']) < 8) {
                $errors[] = 'Password minimal 8 karakter.';
            }

            if ($data['password'] !== $data['password_confirmation']) {
                $errors[] = 'Konfirmasi password tidak cocok.';
            }
        }

        return $errors;
    }
}
