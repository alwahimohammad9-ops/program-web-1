
<?php
function classCreateEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Kelas - EDUMANAGE</title>
<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 30px;
    background: #f1f5f9;
    font-family: Arial, sans-serif;
    color: #17365d;
}
.card {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 14px;
}
.form-group { margin-bottom: 20px; }
label {
    display: block;
    font-weight: bold;
    margin-bottom: 8px;
}
input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 15px;
}
.btn {
    padding: 12px 20px;
    border: none;
    border-radius: 7px;
    color: white;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
.blue { background: #2563eb; }
.gray { background: #64748b; }
.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}
</style>
</head>
<body>

<div class="card">

<h1>➕ Tambah Kelas</h1>
<p>Masukkan informasi kelas baru.</p>

<?php if (!empty($error)): ?>
<div class="error"><?= classCreateEscape($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?route=classes/store">

    <div class="form-group">
        <label>Nama Kelas *</label>
        <input type="text" name="class_name" required
               value="<?= classCreateEscape($classData['class_name'] ?? '') ?>"
               placeholder="Contoh: XI IPA 1">
    </div>

    <div class="form-group">
        <label>Tingkat / Jenjang</label>
        <input type="text" name="level"
               value="<?= classCreateEscape($classData['level'] ?? '') ?>"
               placeholder="Contoh: XI atau Semester 1">
    </div>

    <div class="form-group">
        <label>Tahun Ajaran *</label>
        <input type="text" name="academic_year" required
               value="<?= classCreateEscape($classData['academic_year'] ?? '2026/2027') ?>"
               placeholder="2026/2027">
    </div>

    <div class="form-group">
        <label>Wali Kelas</label>
        <select name="homeroom_teacher_id">
            <option value="">-- Belum Ditentukan --</option>
            <?php foreach ($teachers as $teacher): ?>
                <option value="<?= (int)$teacher['id'] ?>"
                    <?= (string)($classData['homeroom_teacher_id'] ?? '') === (string)$teacher['id'] ? 'selected' : '' ?>>
                    <?= classCreateEscape($teacher['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Kapasitas Kelas *</label>
        <input type="number" name="capacity" min="1" required
               value="<?= classCreateEscape($classData['capacity'] ?? 30) ?>">
    </div>

    <button type="submit" class="btn blue">
        Simpan Kelas
    </button>

    <a href="index.php?route=classes" class="btn gray">
        Batal
    </a>

</form>
</div>
</body>
</html>
