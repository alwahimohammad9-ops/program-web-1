
<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
?>

<h2>Tambah Mahasiswa</h2>

<?php if (!empty($errors)): ?>
    <div style="color: red;">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="<?= $baseUrl ?>/index.php?route=students" method="POST">

    <p>
        <label>NIM</label><br>
        <input
            type="text"
            name="nim"
            maxlength="15"
            value="<?= e($student['nim'] ?? '') ?>"
            required
        >
    </p>

    <p>
        <label>Nama Mahasiswa</label><br>
        <input
            type="text"
            name="name"
            value="<?= e($student['name'] ?? '') ?>"
            required
        >
    </p>

    <p>
        <label>Jurusan</label><br>
        <input
            type="text"
            name="major"
            value="<?= e($student['major'] ?? '') ?>"
            required
        >
    </p>

    <p>
        <label>Semester</label><br>
        <input
            type="number"
            name="semester"
            min="1"
            max="14"
            value="<?= e($student['semester'] ?? 1) ?>"
            required
        >
    </p>

    <p>
        <label>IPK</label><br>
        <input
            type="number"
            name="gpa"
            min="0"
            max="4"
            step="0.01"
            value="<?= e($student['gpa'] ?? '0.00') ?>"
            required
        >
    </p>

    <button type="submit">Simpan Mahasiswa</button>

    <a href="<?= $baseUrl ?>/index.php?route=students">
        Kembali
    </a>

</form>
