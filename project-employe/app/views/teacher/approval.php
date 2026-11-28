
<?php

function approvalEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$totalTeachers = count($teachers ?? []);

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Persetujuan Guru | EDUMANAGE</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f4f7fc;
    color: #172b4d;
}

.container {
    max-width: 1500px;
    margin: auto;
    padding: 32px;
}

.back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 24px;
    padding: 11px 17px;
    background: #fff;
    color: #334e75;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    font-weight: 600;
    transition: .2s;
}

.back:hover {
    background: #edf4ff;
}

.header {
    background: linear-gradient(120deg, #102d55, #174d83);
    color: white;
    padding: 32px;
    border-radius: 18px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(16,45,85,.12);
}

.header h1 {
    margin: 0 0 10px;
    font-size: 27px;
}

.header p {
    margin: 0;
    color: #d5e5f7;
    font-size: 14px;
    line-height: 1.6;
}

.summary {
    display: flex;
    align-items: center;
    gap: 18px;
    background: white;
    padding: 23px;
    border-radius: 15px;
    border: 1px solid #e8edf5;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(20,50,90,.04);
}

.summary-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    background: #fff4d8;
    color: #b7791f;
    font-size: 25px;
    border-radius: 13px;
}

.summary h2 {
    margin: 0;
    font-size: 27px;
    color: #17365d;
}

.summary p {
    margin: 4px 0 0;
    color: #718096;
    font-size: 13px;
}

.alert {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    background: #dcfce7;
    color: #166534;
    font-size: 14px;
    font-weight: 600;
}

.alert.error {
    background: #fee2e2;
    color: #991b1b;
}

.table-box {
    background: white;
    padding: 25px;
    border-radius: 16px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 15px rgba(20,50,90,.04);
}

.table-heading {
    margin-bottom: 22px;
}

.table-heading h2 {
    margin: 0 0 7px;
    font-size: 19px;
}

.table-heading p {
    margin: 0;
    color: #718096;
    font-size: 13px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
}

th {
    padding: 15px 13px;
    background: #f1f6fd;
    color: #365579;
    font-size: 12px;
    text-align: left;
    white-space: nowrap;
    font-weight: 700;
}

td {
    padding: 15px 13px;
    border-bottom: 1px solid #edf1f6;
    font-size: 13px;
    color: #475569;
    vertical-align: middle;
}

tbody tr:hover {
    background: #f8fbff;
}

.teacher-name {
    color: #17365d;
    font-weight: 700;
}

.badge {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 20px;
    background: #fff4d8;
    color: #986515;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.actions {
    display: flex;
    gap: 7px;
}

.actions form {
    margin: 0;
}

.btn {
    border: 0;
    padding: 9px 12px;
    border-radius: 7px;
    color: white;
    font-weight: 600;
    font-size: 12px;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.approve {
    background: #16a34a;
}

.approve:hover {
    background: #15803d;
}

.reject {
    background: #dc3545;
}

.reject:hover {
    background: #b91c1c;
}

.empty {
    text-align: center;
    padding: 65px 20px;
    color: #64748b;
}

.empty-icon {
    font-size: 45px;
    margin-bottom: 15px;
}

.empty h3 {
    color: #17365d;
    margin-bottom: 8px;
}

.empty p {
    font-size: 13px;
}

.footer {
    text-align: center;
    padding: 25px 10px 5px;
    color: #94a3b8;
    font-size: 12px;
}

@media(max-width:768px) {
    .container {
        padding: 16px;
    }

    .header {
        padding: 24px 20px;
    }

    .header h1 {
        font-size: 22px;
    }

    .table-box {
        padding: 17px;
    }

    .summary {
        padding: 18px;
    }
}
</style>
</head>

<body>

<div class="container">

    <a href="index.php?route=dashboard" class="back">
        ← Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Persetujuan Pendaftaran Guru</h1>
        <p>
            Kelola permohonan pendaftaran Guru di sekolah Anda.
            Periksa informasi pendaftar sebelum memberikan persetujuan akun.
        </p>
    </div>

    <?php if ($flash): ?>
        <div class="alert <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>">
            <?= approvalEscape($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="summary">
        <div class="summary-icon">♙</div>
        <div>
            <h2><?= $totalTeachers ?></h2>
            <p>Guru menunggu persetujuan</p>
        </div>
    </div>

    <div class="table-box">

        <div class="table-heading">
            <h2>Daftar Permohonan Akun</h2>
            <p>Daftar Guru yang telah melakukan pendaftaran mandiri.</p>
        </div>

        <?php if (!empty($teachers)): ?>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIP/NUPTK</th>
                        <th>Nama Guru</th>
                        <th>Jenis Kelamin</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Jabatan</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($teachers as $i => $teacher): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>

                        <td>
                            <?= approvalEscape($teacher['employee_number']) ?>
                        </td>

                        <td class="teacher-name">
                            <?= approvalEscape($teacher['name']) ?>
                        </td>

                        <td>
                            <?= ($teacher['gender'] ?? '') === 'L'
                                ? 'Laki-laki'
                                : (($teacher['gender'] ?? '') === 'P' ? 'Perempuan' : '-') ?>
                        </td>

                        <td><?= approvalEscape($teacher['phone'] ?: '-') ?></td>

                        <td><?= approvalEscape($teacher['email'] ?: '-') ?></td>

                        <td><?= approvalEscape($teacher['position'] ?: '-') ?></td>

                        <td><?= approvalEscape($teacher['username']) ?></td>

                        <td>
                            <span class="badge">Menunggu</span>
                        </td>

                        <td>
                            <div class="actions">

                                <form method="POST"
                                      action="index.php?route=teacher-approvals/approve"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menyetujui akun Guru ini?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= approvalEscape($csrfToken) ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$teacher['id'] ?>">

                                    <button type="submit" class="btn approve">
                                        ✓ Setujui
                                    </button>
                                </form>

                                <form method="POST"
                                      action="index.php?route=teacher-approvals/reject"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menolak pendaftaran Guru ini?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= approvalEscape($csrfToken) ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$teacher['id'] ?>">

                                    <button type="submit" class="btn reject">
                                        ✕ Tolak
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>

        </div>

        <?php else: ?>

            <div class="empty">
                <div class="empty-icon">✓</div>
                <h3>Semua Pendaftaran Sudah Diproses</h3>
                <p>Belum ada Guru yang menunggu persetujuan Admin sekolah.</p>
            </div>

        <?php endif; ?>

    </div>

    <div class="footer">
        EDUMANAGE &copy; <?= date('Y') ?> — Sistem Manajemen Pendidikan
    </div>

</div>

</body>
</html>
