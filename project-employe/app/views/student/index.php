
<?php

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$isSchool = ($pageTitle ?? '') === 'Data Siswa';

$title = $isSchool ? 'Data Siswa' : 'Data Mahasiswa';
$identityLabel = $isSchool ? 'NIS/NISN' : 'NIM';
$programLabel = $isSchool ? 'Kelas/Jurusan' : 'Program Studi';
$addLabel = $isSchool ? 'Tambah Siswa' : 'Tambah Mahasiswa';

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?> - EDUMANAGE</title>

<style>
* { box-sizing: border-box; }

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background: #f4f6fa;
    color: #243047;
}

.container {
    max-width: 1400px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.06);
}

h2 { color: #17365d; }

.subtitle {
    color: #718096;
    margin-bottom: 25px;
}

.add-button {
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
    margin-bottom: 20px;
}

.table-wrapper { overflow-x: auto; }

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}

th {
    background: #17365d;
    color: white;
}

tr:hover { background: #f8fafc; }

.edit {
    color: #2563eb;
    text-decoration: none;
    margin-right: 10px;
}

.delete {
    background: #dc2626;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 5px;
    cursor: pointer;
}

.empty {
    text-align: center;
    color: #718096;
    padding: 25px;
}

@media(max-width: 600px) {
    body { padding: 10px; }
    .container { padding: 15px; }
    h2 { font-size: 21px; }
}
</style>
</head>

<body>

<div class="container">

    <h2><?= e($title) ?></h2>

    <p class="subtitle">
        Sistem Manajemen Pendidikan EDUMANAGE
    </p>

    <a class="add-button" href="/students/create">
        + <?= e($addLabel) ?>
    </a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th><?= e($identityLabel) ?></th>
                    <th>Nama</th>
                    <th><?= e($programLabel) ?></th>
                    <th>Semester</th>
                    <th>IPK/Nilai</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php if (!empty($students)): ?>

                <?php $no = 1; ?>

                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($student['nim']) ?></td>
                    <td><?= e($student['name']) ?></td>
                    <td><?= e($student['major']) ?></td>
                    <td><?= e($student['semester']) ?></td>
                    <td><?= e($student['gpa']) ?></td>

                    <td>
                        <a class="edit"
                           href="/students/edit?id=<?= e($student['id']) ?>">
                            Edit
                        </a>

                        <form
                            action="/students/delete"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= e($student['id']) ?>"
                            >

                            <button class="delete" type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data peserta didik.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
