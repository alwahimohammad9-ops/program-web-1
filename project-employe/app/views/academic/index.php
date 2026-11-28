
<?php
/**
 * EDUMANAGE - Halaman Akademik
 * Manajemen mata pelajaran dan nilai akademik.
 * Pengampu menggunakan teacher_id dari akun Guru aktif.
 */

if (!function_exists('academicEscape')) {
    function academicEscape($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$students    = is_array($students ?? null) ? $students : [];
$teachers    = is_array($teachers ?? null) ? $teachers : [];
$subjects    = is_array($subjects ?? null) ? $subjects : [];
$records     = is_array($records ?? null) ? $records : [];
$editSubject = is_array($editSubject ?? null) ? $editSubject : null;
$editRecord  = is_array($editRecord ?? null) ? $editRecord : null;
$institution = $institution ?? ($_SESSION['admin']['institution_name'] ?? 'Institusi Pendidikan');

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$csrfToken = $_SESSION['csrf_academic'] ?? '';
$subjectEditing = $editSubject !== null;
$recordEditing = $editRecord !== null;

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

$academicUrl = $baseUrl . '/index.php?route=academic';
$dashboardUrl = $baseUrl . '/index.php?route=dashboard';

$isUniversity = strtoupper($_SESSION['admin']['institution_type'] ?? '') === 'UNIVERSITAS';

$studentLabel = $isUniversity ? 'Mahasiswa' : 'Siswa';
$teacherLabel = $isUniversity ? 'Dosen' : 'Guru';

$subjectFormAction = $subjectEditing
    ? $baseUrl . '/index.php?route=academic/update'
    : $baseUrl . '/index.php?route=academic/store';

$recordFormAction = $recordEditing
    ? $baseUrl . '/index.php?route=academic/record/update'
    : $baseUrl . '/index.php?route=academic/record/store';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Akademik - EDUMANAGE</title>

<style>
:root {
    --navy:#17365d;
    --navy-2:#214b78;
    --blue:#2563eb;
    --blue-soft:#eff6ff;
    --bg:#f1f5f9;
    --text:#1e293b;
    --muted:#64748b;
    --line:#e2e8f0;
    --white:#fff;
    --green:#15803d;
    --red:#b91c1c;
    --orange:#b45309;
    --shadow:0 8px 24px rgba(15,23,42,.06);
}

* {box-sizing:border-box}

body {
    margin:0;
    background:var(--bg);
    font-family:Arial,Helvetica,sans-serif;
    color:var(--text);
}

a {color:inherit}

.topbar {
    background:var(--navy);
    color:#fff;
    padding:18px 30px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
}

.brand {
    font-size:22px;
    font-weight:800;
    letter-spacing:.4px;
}

.brand span {color:#93c5fd}

.top-actions {
    display:flex;
    gap:10px;
    align-items:center;
    flex-wrap:wrap;
}

.top-actions a {
    color:#fff;
    text-decoration:none;
    padding:9px 13px;
    border:1px solid rgba(255,255,255,.28);
    border-radius:8px;
    font-size:13px;
}

.top-actions a:hover {
    background:rgba(255,255,255,.12);
}

.container {
    max-width:1400px;
    margin:0 auto;
    padding:28px;
}

.page-head {
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:16px;
    flex-wrap:wrap;
    margin-bottom:22px;
}

.page-head h1 {
    margin:0 0 8px;
    color:var(--navy);
    font-size:28px;
}

.page-head p {
    margin:0;
    color:var(--muted);
    line-height:1.5;
}

.institution {
    background:#dbeafe;
    color:#1d4ed8;
    border-radius:999px;
    padding:10px 15px;
    font-size:13px;
    font-weight:700;
}

.stats {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px;
    margin-bottom:22px;
}

.stat {
    background:#fff;
    border-radius:13px;
    padding:19px;
    box-shadow:var(--shadow);
    border:1px solid #edf2f7;
}

.stat-label {
    font-size:13px;
    color:var(--muted);
    margin-bottom:10px;
}

.stat-value {
    font-size:27px;
    font-weight:800;
    color:var(--navy);
}

.stat-note {
    font-size:12px;
    color:var(--muted);
    margin-top:5px;
}

.flash {
    padding:14px 16px;
    border-radius:10px;
    margin-bottom:18px;
    font-size:14px;
}

.flash.success {
    background:#dcfce7;
    color:#166534;
    border:1px solid #bbf7d0;
}

.flash.error {
    background:#fee2e2;
    color:#991b1b;
    border:1px solid #fecaca;
}

.tabs {
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    margin:0 0 18px;
}

.tab-btn {
    border:1px solid #cbd5e1;
    background:#fff;
    color:var(--navy);
    padding:11px 16px;
    border-radius:9px;
    font-weight:700;
    cursor:pointer;
}

.tab-btn.active {
    background:var(--navy);
    color:#fff;
    border-color:var(--navy);
}

.tab-panel {display:none}
.tab-panel.active {display:block}

.layout {
    display:grid;
    grid-template-columns:minmax(280px,360px) minmax(0,1fr);
    gap:18px;
    align-items:start;
}

.card {
    background:#fff;
    border:1px solid #e8eef5;
    border-radius:14px;
    padding:21px;
    box-shadow:var(--shadow);
    margin-bottom:18px;
}

.card h2 {
    font-size:18px;
    color:var(--navy);
    margin:0 0 7px;
}

.card-subtitle {
    font-size:13px;
    color:var(--muted);
    margin:0 0 18px;
    line-height:1.5;
}

.form-group {margin-bottom:14px}

label {
    display:block;
    font-size:13px;
    font-weight:700;
    color:#334155;
    margin-bottom:7px;
}

input,select,textarea {
    width:100%;
    border:1px solid #cbd5e1;
    border-radius:8px;
    padding:11px 12px;
    font:inherit;
    font-size:14px;
    background:#fff;
    color:var(--text);
}

input:focus,select:focus,textarea:focus {
    outline:2px solid #bfdbfe;
    border-color:var(--blue);
}

textarea {
    min-height:82px;
    resize:vertical;
}

.form-row {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    border:0;
    border-radius:8px;
    padding:10px 14px;
    font-weight:700;
    font-size:13px;
    text-decoration:none;
    cursor:pointer;
}

.btn-primary {
    background:var(--blue);
    color:#fff;
}

.btn-primary:hover {background:#1d4ed8}

.btn-secondary {
    background:#e2e8f0;
    color:#334155;
}

.btn-warning {
    background:#fef3c7;
    color:#92400e;
}

.btn-danger {
    background:#fee2e2;
    color:#991b1b;
}

.btn-small {
    padding:7px 10px;
    font-size:12px;
}

.form-actions {
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    margin-top:6px;
}

.table-card {
    background:#fff;
    border:1px solid #e8eef5;
    border-radius:14px;
    padding:20px;
    box-shadow:var(--shadow);
}

.table-head {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    margin-bottom:15px;
}

.table-head h2 {
    margin:0;
    color:var(--navy);
    font-size:18px;
}

.search {max-width:270px}

.table-wrap {overflow-x:auto}

table {
    width:100%;
    border-collapse:collapse;
    min-width:680px;
}

th,td {
    padding:12px 13px;
    border-bottom:1px solid var(--line);
    text-align:left;
    font-size:13px;
    vertical-align:middle;
}

th {
    background:#eff6ff;
    color:var(--navy);
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:.3px;
}

tbody tr:hover {background:#f8fafc}

.empty {
    text-align:center;
    padding:28px;
    color:var(--muted);
}

.actions {
    display:flex;
    gap:6px;
    align-items:center;
    flex-wrap:wrap;
}

.actions form {margin:0}

.pill {
    display:inline-block;
    border-radius:999px;
    padding:5px 9px;
    font-size:11px;
    font-weight:700;
    background:#e0f2fe;
    color:#075985;
}

.score {
    font-weight:800;
    color:var(--navy);
}

.muted {color:var(--muted)}

.section-help {
    background:#f8fafc;
    border:1px dashed #cbd5e1;
    padding:12px;
    border-radius:9px;
    font-size:12px;
    color:var(--muted);
    line-height:1.5;
    margin-bottom:14px;
}

@media(max-width:1000px) {
    .stats {grid-template-columns:repeat(2,minmax(0,1fr))}
    .layout {grid-template-columns:1fr}
}

@media(max-width:600px) {
    .topbar {padding:15px 17px}
    .container {padding:16px}
    .page-head h1 {font-size:23px}
    .stats {gap:10px}
    .stat {padding:14px}
    .stat-value {font-size:23px}
    .form-row {grid-template-columns:1fr}
    .card,.table-card {padding:16px}
    .search {max-width:none;width:100%}
}
</style>
</head>

<body>

<header class="topbar">
    <div class="brand">EDU<span>MANAGE</span></div>

    <nav class="top-actions">
        <a href="<?= academicEscape($dashboardUrl) ?>">← Kembali ke Dashboard</a>
        <a href="<?= academicEscape($baseUrl . '/index.php?route=logout') ?>">Keluar</a>
    </nav>
</header>

<main class="container">

    <section class="page-head">
        <div>
            <h1>Manajemen Akademik</h1>
            <p>
                Kelola mata pelajaran, pengampu, dan nilai
                <?= academicEscape(strtolower($studentLabel)) ?>
                dalam satu halaman.
            </p>
        </div>

        <div class="institution">
            <?= academicEscape($institution) ?>
        </div>
    </section>

    <?php if (is_array($flash) && !empty($flash['message'])): ?>
        <div class="flash <?= academicEscape(($flash['type'] ?? '') === 'error' ? 'error' : 'success') ?>">
            <?= academicEscape($flash['message']) ?>
        </div>
    <?php endif; ?>

    <section class="stats">

        <div class="stat">
            <div class="stat-label">Total <?= academicEscape($studentLabel) ?></div>
            <div class="stat-value"><?= count($students) ?></div>
            <div class="stat-note">Terdaftar pada institusi</div>
        </div>

        <div class="stat">
            <div class="stat-label">Total <?= academicEscape($teacherLabel) ?></div>
            <div class="stat-value"><?= count($teachers) ?></div>
            <div class="stat-note">Tenaga pengajar aktif</div>
        </div>

        <div class="stat">
            <div class="stat-label">Mata Pelajaran</div>
            <div class="stat-value"><?= count($subjects) ?></div>
            <div class="stat-note">Mata pelajaran tersedia</div>
        </div>

        <div class="stat">
            <div class="stat-label">Data Nilai</div>
            <div class="stat-value"><?= count($records) ?></div>
            <div class="stat-note">Catatan nilai tersimpan</div>
        </div>

    </section>

    <div class="tabs" role="tablist" aria-label="Menu akademik">
        <button type="button" class="tab-btn active" data-tab="subjects">
            Mata Pelajaran
        </button>

        <button type="button" class="tab-btn" data-tab="records">
            Nilai Akademik
        </button>
    </div>

    <!-- MATA PELAJARAN -->
    <section id="subjects" class="tab-panel active">

        <div class="layout">

            <div class="card">

                <h2><?= $subjectEditing ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' ?></h2>

                <p class="card-subtitle">
                    Masukkan kode, nama mata pelajaran, dan pilih akun pengampu.
                </p>

                <form method="POST" action="<?= academicEscape($subjectFormAction) ?>">

                    <input type="hidden" name="csrf_token" value="<?= academicEscape($csrfToken) ?>">

                    <?php if ($subjectEditing): ?>
                        <input type="hidden" name="id" value="<?= (int)($editSubject['id'] ?? 0) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="subject_code">Kode Mata Pelajaran</label>

                        <input
                            id="subject_code"
                            type="text"
                            name="subject_code"
                            value="<?= academicEscape($editSubject['subject_code'] ?? '') ?>"
                            placeholder="Contoh: MTK-01"
                        >
                    </div>

                    <div class="form-group">
                        <label for="subject_name">Nama Mata Pelajaran *</label>

                        <input
                            id="subject_name"
                            type="text"
                            name="subject_name"
                            required
                            value="<?= academicEscape($editSubject['subject_name'] ?? '') ?>"
                            placeholder="Contoh: Matematika"
                        >
                    </div>

                    <div class="form-group">
                        <label for="teacher_id">
                            <?= academicEscape($teacherLabel) ?> Pengampu
                        </label>

                        <select id="teacher_id" name="teacher_id">

                            <option value="">-- Pilih <?= academicEscape($teacherLabel) ?> --</option>

                            <?php foreach ($teachers as $teacher): ?>
                                <option
                                    value="<?= (int)$teacher['id'] ?>"
                                    <?= (int)($editSubject['teacher_id'] ?? 0) === (int)$teacher['id'] ? 'selected' : '' ?>
                                >
                                    <?= academicEscape($teacher['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="section-help">
                        Pilihan hanya menampilkan akun <?= academicEscape(strtolower($teacherLabel)) ?>
                        aktif yang terdaftar pada institusi ini. Akun baru tidak dibuat melalui formulir ini.
                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn btn-primary">
                            <?= $subjectEditing ? 'Simpan Perubahan' : '+ Simpan Mata Pelajaran' ?>
                        </button>

                        <?php if ($subjectEditing): ?>
                            <a class="btn btn-secondary" href="<?= academicEscape($academicUrl) ?>">
                                Batal
                            </a>
                        <?php endif; ?>

                    </div>

                </form>

            </div>

            <div class="table-card">

                <div class="table-head">
                    <h2>Daftar Mata Pelajaran</h2>

                    <input
                        class="search"
                        type="search"
                        placeholder="Cari mata pelajaran..."
                        data-filter="subjectTable"
                    >
                </div>

                <div class="table-wrap">

                    <table id="subjectTable">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode</th>
                                <th>Mata Pelajaran</th>
                                <th><?= academicEscape($teacherLabel) ?> Pengampu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($subjects): ?>

                            <?php foreach ($subjects as $i => $subject): ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <?= academicEscape($subject['subject_code'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <strong><?= academicEscape($subject['subject_name'] ?? '') ?></strong>
                                    </td>

                                    <td>
                                        <?= academicEscape($subject['teacher_name'] ?? 'Belum ditugaskan') ?>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a
                                                class="btn btn-warning btn-small"
                                                href="<?= academicEscape($academicUrl . '&edit_subject=' . (int)$subject['id']) ?>"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="<?= academicEscape($baseUrl . '/index.php?route=academic/delete') ?>"
                                                onsubmit="return confirm('Hapus mata pelajaran ini?')"
                                            >

                                                <input type="hidden" name="csrf_token" value="<?= academicEscape($csrfToken) ?>">

                                                <input type="hidden" name="id" value="<?= (int)$subject['id'] ?>">

                                                <button type="submit" class="btn btn-danger btn-small">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada mata pelajaran.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

    <!-- NILAI AKADEMIK -->
    <section id="records" class="tab-panel">

        <div class="layout">

            <div class="card">

                <h2><?= $recordEditing ? 'Edit Nilai Akademik' : 'Tambah Nilai Akademik' ?></h2>

                <p class="card-subtitle">
                    Masukkan nilai <?= academicEscape(strtolower($studentLabel)) ?> sesuai mata pelajaran.
                </p>

                <form method="POST" action="<?= academicEscape($recordFormAction) ?>">

                    <input type="hidden" name="csrf_token" value="<?= academicEscape($csrfToken) ?>">

                    <?php if ($recordEditing): ?>
                        <input type="hidden" name="id" value="<?= (int)($editRecord['id'] ?? 0) ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="student_id"><?= academicEscape($studentLabel) ?> *</label>

                        <select id="student_id" name="student_id" required>

                            <option value="">-- Pilih <?= academicEscape($studentLabel) ?> --</option>

                            <?php foreach ($students as $student): ?>

                                <option
                                    value="<?= (int)$student['id'] ?>"
                                    <?= (int)($editRecord['student_id'] ?? 0) === (int)$student['id'] ? 'selected' : '' ?>
                                >
                                    <?= academicEscape($student['name']) ?>
                                    (<?= academicEscape($student['nim'] ?? '-') ?>)
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subject_id">Mata Pelajaran *</label>

                        <select id="subject_id" name="subject_id" required>

                            <option value="">-- Pilih Mata Pelajaran --</option>

                            <?php foreach ($subjects as $subject): ?>

                                <option
                                    value="<?= (int)$subject['id'] ?>"
                                    <?= (int)($editRecord['subject_id'] ?? 0) === (int)$subject['id'] ? 'selected' : '' ?>
                                >
                                    <?= academicEscape($subject['subject_name']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="semester">Semester *</label>

                            <select id="semester" name="semester" required>
                                <option value="">-- Pilih --</option>

                                <option value="1" <?= (int)($editRecord['semester'] ?? 0) === 1 ? 'selected' : '' ?>>
                                    Semester 1
                                </option>

                                <option value="2" <?= (int)($editRecord['semester'] ?? 0) === 2 ? 'selected' : '' ?>>
                                    Semester 2
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="academic_year">Tahun Ajaran *</label>

                            <input
                                id="academic_year"
                                type="text"
                                name="academic_year"
                                required
                                value="<?= academicEscape($editRecord['academic_year'] ?? '') ?>"
                                placeholder="Contoh: 2026/2027"
                            >
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="score">Nilai (0-100) *</label>

                            <input
                                id="score"
                                type="number"
                                name="score"
                                min="0"
                                max="100"
                                step="0.01"
                                required
                                value="<?= academicEscape($editRecord['score'] ?? '') ?>"
                                placeholder="Contoh: 85"
                            >
                        </div>

                        <div class="form-group">
                            <label for="grade">Predikat *</label>

                            <input
                                id="grade"
                                type="text"
                                name="grade"
                                required
                                value="<?= academicEscape($editRecord['grade'] ?? '') ?>"
                                placeholder="Contoh: A atau Baik"
                            >
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="description">Keterangan</label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Catatan tambahan (opsional)"
                        ><?= academicEscape($editRecord['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn btn-primary">
                            <?= $recordEditing ? 'Simpan Perubahan' : '+ Simpan Nilai' ?>
                        </button>

                        <?php if ($recordEditing): ?>
                            <a class="btn btn-secondary" href="<?= academicEscape($academicUrl) ?>#records">
                                Batal
                            </a>
                        <?php endif; ?>

                    </div>

                </form>

            </div>

            <div class="table-card">

                <div class="table-head">
                    <h2>Rekap Nilai Akademik</h2>

                    <input
                        class="search"
                        type="search"
                        placeholder="Cari nama atau mata pelajaran..."
                        data-filter="recordTable"
                    >
                </div>

                <div class="table-wrap">

                    <table id="recordTable">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th><?= academicEscape($studentLabel) ?></th>
                                <th>Mata Pelajaran</th>
                                <th>Semester</th>
                                <th>Tahun Ajaran</th>
                                <th>Nilai</th>
                                <th>Predikat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($records): ?>

                            <?php foreach ($records as $i => $record): ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <strong>
                                            <?= academicEscape($record['student_name'] ?? '') ?>
                                        </strong>

                                        <div class="muted" style="font-size:11px">
                                            <?= academicEscape($record['nim'] ?? '') ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?= academicEscape($record['subject_name'] ?? '') ?>
                                    </td>

                                    <td>
                                        <span class="pill">
                                            Semester <?= (int)($record['semester'] ?? 0) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= academicEscape($record['academic_year'] ?? '') ?>
                                    </td>

                                    <td class="score">
                                        <?= academicEscape($record['score'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= academicEscape($record['grade'] ?? '') ?>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a
                                                class="btn btn-warning btn-small"
                                                href="<?= academicEscape($academicUrl . '&edit_record=' . (int)$record['id']) ?>#records"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="<?= academicEscape($baseUrl . '/index.php?route=academic/record/delete') ?>"
                                                onsubmit="return confirm('Hapus data nilai ini?')"
                                            >

                                                <input type="hidden" name="csrf_token" value="<?= academicEscape($csrfToken) ?>">

                                                <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">

                                                <button type="submit" class="btn btn-danger btn-small">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada data nilai akademik.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</main>

<script>
(function () {

    const buttons = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-panel');

    function activateTab(name) {

        buttons.forEach(button => {
            button.classList.toggle('active', button.dataset.tab === name);
        });

        panels.forEach(panel => {
            panel.classList.toggle('active', panel.id === name);
        });
    }

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            activateTab(button.dataset.tab);

            if (button.dataset.tab === 'records') {
                history.replaceState(null, '', '#records');
            } else {
                history.replaceState(null, '', location.pathname + location.search);
            }
        });
    });

    document.querySelectorAll('[data-filter]').forEach(input => {

        input.addEventListener('input', function () {

            const table = document.getElementById(this.dataset.filter);

            if (!table) return;

            const query = this.value.toLowerCase();

            table.querySelectorAll('tbody tr').forEach(row => {

                row.style.display = row.innerText
                    .toLowerCase()
                    .includes(query) ? '' : 'none';

            });

        });

    });

    if (
        window.location.hash === '#records' ||
        <?= $recordEditing ? 'true' : 'false' ?>
    ) {
        activateTab('records');
    }

})();
</script>

</body>
</html>
