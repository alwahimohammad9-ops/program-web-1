
<?php

function teacherEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$isUniversity = strtoupper($_SESSION['admin']['institution_type'] ?? '') === 'UNIVERSITAS';
$label = $isUniversity ? 'Dosen' : 'Guru';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data <?= $label ?> - EDUMANAGE</title>

<style>
* { box-sizing:border-box; }
body { margin:0; font-family:Arial,sans-serif; background:#f1f5f9; color:#17365d; }
.container { padding:30px; }
.header { background:white; padding:25px; border-radius:12px; margin-bottom:20px; }
.header h2 { margin:0 0 10px; }
.header p { color:#64748b; }
.toolbar { display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:20px; }
.btn { padding:12px 18px; border:0; border-radius:7px; text-decoration:none; cursor:pointer; font-weight:bold; }
.primary { background:#2563eb; color:white; }
.secondary { background:#64748b; color:white; }
.edit { background:#f59e0b; color:white; }
.delete { background:#dc2626; color:white; }
.search { padding:12px; border:1px solid #cbd5e1; border-radius:7px; width:260px; }
.table-box { background:white; padding:20px; border-radius:12px; overflow-x:auto; }
table { width:100%; border-collapse:collapse; min-width:750px; }
th,td { padding:14px; border-bottom:1px solid #e2e8f0; text-align:left; }
th { background:#eff6ff; }
.actions { display:flex; gap:7px; }
.actions form { margin:0; }
.alert { padding:14px; background:#dcfce7; color:#166534; border-radius:8px; margin-bottom:15px; }
.empty { text-align:center; padding:30px; color:#64748b; }
@media(max-width:600px) { .container {padding:15px;} .search {width:100%;} }
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>👨‍🏫 Data <?= $label ?></h2>
        <p>Pengelolaan data tenaga pendidik <?= teacherEscape($_SESSION['admin']['institution_name'] ?? '') ?></p>
    </div>

    <?php if ($flash): ?>
        <div class="alert">
            <?= teacherEscape($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="toolbar">

        <a href="index.php?route=teachers/create" class="btn primary">
            + Tambah <?= $label ?>
        </a>

        <input
            type="text"
            id="search"
            class="search"
            placeholder="Cari nama atau nomor pegawai..."
        >

    </div>

    <div class="table-box">

        <table id="teacherTable">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Pegawai</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($teachers)): ?>

                <?php foreach ($teachers as $i => $teacher): ?>

                <tr>
                    <td><?= $i + 1 ?></td>

                    <td><?= teacherEscape($teacher['employee_number']) ?></td>

                    <td><?= teacherEscape($teacher['name']) ?></td>

                    <td>
                        <?= ($teacher['gender'] ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' ?>
                    </td>

                    <td><?= teacherEscape($teacher['phone']) ?></td>

                    <td><?= teacherEscape($teacher['email']) ?></td>

                    <td><?= teacherEscape($teacher['position']) ?></td>

                    <td>
                        <div class="actions">

                            <a class="btn edit"
                               href="index.php?route=teachers/edit&id=<?= (int)$teacher['id'] ?>">
                                Edit
                            </a>

                            <form method="POST"
                                  action="index.php?route=teachers/delete"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                <input type="hidden" name="id"
                                       value="<?= (int)$teacher['id'] ?>">

                                <button type="submit" class="btn delete">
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
                        Belum ada data <?= strtolower($label) ?>.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <br>

    <a href="index.php?route=dashboard" class="btn secondary">
        ← Kembali ke Dashboard
    </a>

</div>

<script>
document.getElementById('search').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();

    document.querySelectorAll('#teacherTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
});
</script>

</body>
</html>
