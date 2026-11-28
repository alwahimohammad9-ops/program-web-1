<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../models/classroom.php';
require_once __DIR__ . '/../models/teacher.php';

class ClassController extends Controller
{
    private $classroom;
    private $teacher;

    public function __construct()
    {
        $this->classroom = new Classroom();
        $this->teacher = new Teacher();
    }

    private function checkLogin()
    {
        if (empty($_SESSION['admin'])) {
            $this->redirect('login');
        }
    }

    private function institutionId()
    {
        return (int)($_SESSION['admin']['institution_id'] ?? 0);
    }

    private function e($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    private function goToClasses()
    {
        header('Location: index.php?route=classes');
        exit;
    }

    // DAFTAR KELAS
    public function index()
    {
        $this->checkLogin();

        $institutionId = $this->institutionId();
        if ($institutionId <= 0) {
            die('Institusi admin tidak ditemukan.');
        }

        $classes = $this->classroom->all($institutionId);
        $institution = $_SESSION['admin']['institution_name'] ?? 'Institusi Pendidikan';

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Manajemen Kelas - EDUMANAGE</title>
            <style>
                *{box-sizing:border-box}
                body{margin:0;padding:30px;font-family:Arial,sans-serif;background:#f1f5f9;color:#17365d}
                .container{max-width:1400px;margin:auto}
                .header,.content{background:#fff;padding:30px;border-radius:15px;margin-bottom:20px}
                h1{margin:0 0 12px;font-size:32px}
                .muted{color:#64748b;line-height:1.6}
                .toolbar{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin:22px 0}
                .btn{display:inline-block;padding:11px 16px;border:0;border-radius:8px;text-decoration:none;cursor:pointer;font-size:14px;font-weight:bold;color:#fff}
                .primary{background:#2563eb}.secondary{background:#64748b}.edit{background:#f59e0b}.delete{background:#dc2626}
                table{width:100%;border-collapse:collapse;min-width:850px}
                th,td{padding:14px;border-bottom:1px solid #e2e8f0;text-align:left}
                th{background:#eff6ff}
                .empty{text-align:center;padding:30px;color:#64748b}
                .alert{padding:14px;border-radius:8px;margin:15px 0;background:#dcfce7;color:#166534}
                .alert.error{background:#fee2e2;color:#991b1b}
                .actions{display:flex;gap:7px;align-items:center}
                .actions form{margin:0}
                @media(max-width:600px){body{padding:12px}.header,.content{padding:18px}h1{font-size:25px}}
            </style>
        </head>
        <body>
        <div class="container">
            <div class="header">
                <h1>🏫 Manajemen Kelas</h1>
                <p class="muted">Sistem Manajemen Pendidikan EDUMANAGE</p>
                <p><?= $this->e($institution) ?></p>
            </div>

            <div class="content">
                <h2>Daftar Kelas</h2>

                <?php if ($flash): ?>
                    <div class="alert <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>">
                        <?= $this->e($flash['message'] ?? '') ?>
                    </div>
                <?php endif; ?>

                <div class="toolbar">
                    <p class="muted">Kelola data kelas dan rombongan belajar.</p>
                    <a href="index.php?route=classes/create" class="btn primary">+ Tambah Kelas</a>
                </div>

                <div style="overflow-x:auto">
                    <table>
                        <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kelas</th>
                            <th>Tingkat</th>
                            <th>Tahun Akademik</th>
                            <th>Wali Kelas</th>
                            <th>Kapasitas</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($classes)): ?>
                            <?php foreach ($classes as $i => $class): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= $this->e($class['class_name']) ?></td>
                                    <td><?= $this->e($class['level'] ?? '-') ?></td>
                                    <td><?= $this->e($class['academic_year']) ?></td>
                                    <td><?= $this->e($class['homeroom_teacher'] ?? '-') ?></td>
                                    <td><?= (int)$class['capacity'] ?></td>
                                    <td>
                                        <div class="actions">
                                            <a class="btn edit" href="index.php?route=classes/edit&id=<?= (int)$class['id'] ?>">Edit</a>
                                            <form method="POST" action="index.php?route=classes/delete"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                                <input type="hidden" name="id" value="<?= (int)$class['id'] ?>">
                                                <button type="submit" class="btn delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="empty">Belum ada data kelas.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="index.php?route=dashboard" class="btn secondary">← Kembali ke Dashboard</a>
        </div>
        </body>
        </html>
        <?php
    }

    // FORM TAMBAH KELAS
    public function create()
    {
        $this->checkLogin();
        $teachers = $this->teacher->all($this->institutionId());
        $this->showForm('Tambah Kelas', [], $teachers);
    }

    // SIMPAN KELAS BARU
    public function store()
    {
        $this->checkLogin();

        $institutionId = $this->institutionId();
        if ($institutionId <= 0) {
            die('Institusi admin tidak ditemukan.');
        }

        $data = $this->getFormData();

        if (!$this->validateData($data)) {
            $teachers = $this->teacher->all($institutionId);
            $this->showForm('Tambah Kelas', $data, $teachers, 'Lengkapi nama kelas, tahun akademik, dan kapasitas dengan benar.');
            return;
        }

        if (!$this->validTeacher($data['homeroom_teacher_id'], $institutionId)) {
            $teachers = $this->teacher->all($institutionId);
            $this->showForm('Tambah Kelas', $data, $teachers, 'Wali kelas yang dipilih tidak valid.');
            return;
        }

        $data['institution_id'] = $institutionId;

        try {
            $this->classroom->create($data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Data kelas berhasil ditambahkan.'];
            $this->goToClasses();
        } catch (PDOException $e) {
            $teachers = $this->teacher->all($institutionId);
            $this->showForm('Tambah Kelas', $data, $teachers, 'Gagal menyimpan data kelas. Periksa kembali data yang dimasukkan.');
        }
    }

    // FORM EDIT KELAS
    public function edit()
    {
        $this->checkLogin();

        $id = (int)($_GET['id'] ?? 0);
        $institutionId = $this->institutionId();

        $class = $this->classroom->find($id, $institutionId);
        if (!$class) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Data kelas tidak ditemukan.'];
            $this->goToClasses();
        }

        $teachers = $this->teacher->all($institutionId);
        $this->showForm('Edit Data Kelas', $class, $teachers);
    }

    // SIMPAN PERUBAHAN KELAS
    public function update()
    {
        $this->checkLogin();

        $id = (int)($_POST['id'] ?? 0);
        $institutionId = $this->institutionId();

        $class = $this->classroom->find($id, $institutionId);
        if (!$class) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Data kelas tidak ditemukan.'];
            $this->goToClasses();
        }

        $data = $this->getFormData();

        if (!$this->validateData($data)) {
            $data['id'] = $id;
            $teachers = $this->teacher->all($institutionId);
            $this->showForm('Edit Data Kelas', $data, $teachers, 'Lengkapi nama kelas, tahun akademik, dan kapasitas dengan benar.');
            return;
        }

        if (!$this->validTeacher($data['homeroom_teacher_id'], $institutionId)) {
            $data['id'] = $id;
            $teachers = $this->teacher->all($institutionId);
            $this->showForm('Edit Data Kelas', $data, $teachers, 'Wali kelas yang dipilih tidak valid.');
            return;
        }

        try {
            $this->classroom->update($id, $institutionId, $data);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Data kelas berhasil diperbarui.'];
        } catch (PDOException $e) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal memperbarui data kelas.'];
        }

        $this->goToClasses();
    }

    // HAPUS KELAS
    public function destroy()
    {
        $this->checkLogin();

        $id = (int)($_POST['id'] ?? 0);
        $institutionId = $this->institutionId();

        $class = $this->classroom->find($id, $institutionId);
        if (!$class) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Data kelas tidak ditemukan.'];
            $this->goToClasses();
        }

        try {
            $this->classroom->delete($id, $institutionId);
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Data kelas berhasil dihapus.'];
        } catch (PDOException $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Kelas tidak dapat dihapus karena masih digunakan oleh data siswa, absensi, atau data akademik.'
            ];
        }

        $this->goToClasses();
    }

    private function getFormData()
    {
        $teacherId = trim($_POST['homeroom_teacher_id'] ?? '');

        return [
            'class_name' => trim($_POST['class_name'] ?? ''),
            'level' => trim($_POST['level'] ?? ''),
            'academic_year' => trim($_POST['academic_year'] ?? ''),
            'homeroom_teacher_id' => $teacherId === '' ? null : (int)$teacherId,
            'capacity' => (int)($_POST['capacity'] ?? 30)
        ];
    }

    private function validateData($data)
    {
        return $data['class_name'] !== ''
            && $data['academic_year'] !== ''
            && $data['capacity'] >= 1;
    }

    private function validTeacher($teacherId, $institutionId)
    {
        if ($teacherId === null) {
            return true;
        }

        return (bool)$this->teacher->find((int)$teacherId, $institutionId);
    }

    // TAMPILAN FORM TAMBAH DAN EDIT
    private function showForm($heading, $data, $teachers, $error = '')
    {
        $isEdit = !empty($data['id']);
        $action = $isEdit ? 'classes/update' : 'classes';
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= $this->e($heading) ?> - EDUMANAGE</title>
            <style>
                *{box-sizing:border-box}
                body{margin:0;padding:30px;font-family:Arial,sans-serif;background:#f1f5f9;color:#17365d}
                .container{max-width:900px;margin:auto}
                .card{background:#fff;padding:30px;border-radius:15px}
                h1{margin-top:0}
                .form-group{margin-bottom:20px}
                label{display:block;font-weight:bold;margin-bottom:8px}
                input,select{width:100%;padding:13px;border:1px solid #cbd5e1;border-radius:8px;font-size:15px}
                .btn{display:inline-block;padding:13px 20px;border:0;border-radius:8px;text-decoration:none;cursor:pointer;font-weight:bold;font-size:15px}
                .primary{background:#2563eb;color:#fff}
                .secondary{background:#64748b;color:#fff;margin-left:8px}
                .error{background:#fee2e2;color:#991b1b;padding:14px;border-radius:8px;margin-bottom:20px}
                @media(max-width:600px){body{padding:12px}.card{padding:20px}}
            </style>
        </head>
        <body>
        <div class="container">
            <div class="card">
                <h1><?= $isEdit ? '✏️ ' : '＋ ' ?><?= $this->e($heading) ?></h1>
                <p>Isi informasi kelas di bawah ini.</p>

                <?php if ($error !== ''): ?>
                    <div class="error"><?= $this->e($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="index.php?route=<?= $action ?>">
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Nama Kelas *</label>
                        <input type="text" name="class_name" required
                               placeholder="Contoh: Kelas 1A / TI-1"
                               value="<?= $this->e($data['class_name'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Tingkat</label>
                        <input type="text" name="level"
                               placeholder="Contoh: Kelas 1 / Semester 1"
                               value="<?= $this->e($data['level'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Tahun Akademik *</label>
                        <input type="text" name="academic_year" required
                               placeholder="Contoh: 2026/2027"
                               value="<?= $this->e($data['academic_year'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label>Wali Kelas</label>
                        <select name="homeroom_teacher_id">
                            <option value="">-- Belum Ditentukan --</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?= (int)$teacher['id'] ?>"
                                    <?= ((int)($data['homeroom_teacher_id'] ?? 0) === (int)$teacher['id']) ? 'selected' : '' ?>>
                                    <?= $this->e($teacher['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kapasitas Siswa *</label>
                        <input type="number" name="capacity" min="1" required
                               value="<?= $this->e($data['capacity'] ?? 30) ?>">
                    </div>

                    <button type="submit" class="btn primary">
                        <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Kelas' ?>
                    </button>
                    <a href="index.php?route=classes" class="btn secondary">Batal</a>
                </form>
            </div>
        </div>
        </body>
        </html>
        <?php
    }
}
