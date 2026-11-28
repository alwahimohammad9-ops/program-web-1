
<?php
function classViewEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manajemen Kelas - EDUMANAGE</title>

<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 30px;
    background: #f1f5f9;
    font-family: Arial, sans-serif;
    color: #17365d;
}
.header, .table-box {
    background: white;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 20px;
}
.header h1 { margin-top: 0; }
.muted { color: #64748b; }
.toolbar {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.btn {
    display: inline-block;
    padding: 11px 17px;
    border: 0;
    border-radius: 7px;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}
.blue { background: #2563eb; }
.orange { background: #f59e0b; }
.red { background: #dc2626; }
.gray { background: #64748b; }
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}
th, td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}
th { background: #eff6ff; }
.table-scroll { overflow-x: auto; }
.alert {
    padding: 14px;
    background: #dcfce7;
    color: #166534;
    border-radius: 8px;
    margin-bottom: 20px;
}
.empty { text-align: center; padding: 30px; color: #64748b; }
.inline-form { display: inline; }
@media(max-width:600px) {
    body { padding: 12px; }
}
</style>
</head>

<body>

<div class="header">
    <h1>🏫 Manajemen Kelas</h1>
    <p class="muted">
        Pengelolaan kelas dan rombongan belajar EDUMANAGE
    </p>
    <strong><?= classViewEscape($institution) ?></strong>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert">
        <?= classViewEscape($flash['message'] ?? '') ?>
    </div>
<?php endif; ?>

<div class="toolbar">
    <a class="btn blue" href="index.php?route=classes/create">
        + Tambah Kelas
    </a>
    <a class="btn gray" href="index.php?route=dashboard">
        ← Kembali ke Dashboard
    </a>
</div>

<div class="table-box">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Tahun Ajaran</th>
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
                    <td><?= classViewEscape($class['class_name']) ?></td>
                    <td><?= classViewEscape($class['level']) ?></td>
                    <td><?= classViewEscape($class['academic_year']) ?></td>
                    <td>
                        <?= classViewEscape($class['teacher_name'] ?? 'Belum ditentukan') ?>
                    </td>
                    <td><?= (int)$class['capacity'] ?> siswa</td>
                    <td>
                        <a class="btn orange"
                           href="index.php?route=classes/edit&id=<?= (int)$class['id'] ?>">
                            Edit
                        </a>

                        <form class="inline-form"
                              method="POST"
                              action="index.php?route=classes/delete"
                              onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                            <input type="hidden" name="id"
                                   value="<?= (int)$class['id'] ?>">

                            <button class="btn red" type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada data kelas. Silakan tambahkan kelas baru.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>