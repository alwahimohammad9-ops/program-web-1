
<?php
function financeEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function financeRupiah($value) {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

function financeStatus($status) {
    if ($status === 'LUNAS') return 'paid';
    if ($status === 'CICILAN') return 'partial';
    return 'unpaid';
}

$summary = $summary ?? ['income'=>0,'expense'=>0,'balance'=>0];
$transactions = $transactions ?? [];
$feeTypes = $feeTypes ?? [];
$students = $students ?? [];
$invoices = $invoices ?? [];
$payments = $payments ?? [];
$csrfToken = $csrfToken ?? ($_SESSION['csrf_finance'] ?? '');
$today = date('Y-m-d');

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Keuangan - EDUMANAGE</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #17365d;
}

.container {
    max-width: 1500px;
    margin: auto;
}

.header, .panel, .card {
    background: white;
    padding: 24px;
    border-radius: 14px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.subtitle {
    color: #64748b;
}

.icon {
    font-size: 45px;
}

.summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.card small {
    color: #64748b;
    font-weight: bold;
}

.card h2 {
    margin-bottom: 0;
}

.income { color: #16a34a; }
.expense { color: #dc2626; }
.balance { color: #2563eb; }

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: 14px;
}

.form-group {
    margin-bottom: 12px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: bold;
}

input, select, textarea {
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 14px;
}

textarea {
    min-height: 70px;
}

button, .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 14px;
    border: 0;
    border-radius: 7px;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    font-family: inherit;
}

button:hover {
    filter: brightness(.94);
}

.blue { background: #2563eb; }
.green { background: #16a34a; }
.red { background: #dc2626; }
.orange { background: #d97706; }
.gray { background: #64748b; }

.tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.tabs a {
    padding: 10px 14px;
    background: #eff6ff;
    color: #1d4ed8;
    border-radius: 7px;
    text-decoration: none;
}

.tabs a:hover {
    background: #dbeafe;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    min-width: 850px;
    table-layout: auto;
}

th, td {
    padding: 13px 12px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
    vertical-align: middle !important;
    line-height: 1.5;
}

th {
    background: #eff6ff;
    color: #17365d;
    font-size: 14px;
    white-space: nowrap;
}

td {
    font-size: 14px;
}

tbody tr:hover {
    background: #f8fafc;
}

th:last-child,
td:last-child {
    width: 150px;
    min-width: 150px;
}

.actions {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start;
    gap: 7px;
    flex-wrap: nowrap !important;
    min-height: 40px;
}

/* TOMBOL EDIT */

.actions .edit-box {
    position: relative;
    display: inline-block;
    flex: 0 0 auto;
    width: auto;
    padding: 0;
    margin: 0;
    background: transparent;
    border: none;
    border-radius: 0;
}

.actions .edit-box summary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: auto;
    min-width: 72px;
    height: 40px;
    padding: 0 13px;
    margin: 0;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    white-space: nowrap;
    list-style: none;
}

.actions .edit-box summary::-webkit-details-marker {
    display: none;
}

.actions .edit-box summary::before {
    content: "✎";
    margin-right: 6px;
    font-size: 15px;
}

.actions .edit-box summary:hover {
    background: #dbeafe;
}

/* POPUP FORM EDIT */

.actions .edit-box[open] {
    position: relative;
}

.actions .edit-box[open] > form {
    position: absolute;
    top: 45px;
    right: 0;
    z-index: 999;
    width: 290px;
    max-height: 450px;
    overflow-y: auto;
    padding: 17px;
    margin: 0;
    background: white;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,.16);
}

.actions .edit-box[open] > form label {
    margin-top: 10px;
}

.actions .edit-box[open] > form input,
.actions .edit-box[open] > form select,
.actions .edit-box[open] > form textarea {
    width: 100%;
    margin-bottom: 5px;
}

.actions .edit-box[open] > form button {
    width: 100%;
    margin-top: 12px;
}

/* TOMBOL HAPUS */

.actions > form {
    display: inline-flex;
    align-items: center;
    margin: 0;
    padding: 0;
    flex: 0 0 auto;
}

.actions > form button {
    height: 40px;
    min-width: 75px;
    padding: 0 13px;
    white-space: nowrap;
}

/* STATUS */

.status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.paid {
    background: #dcfce7;
    color: #166534;
}

.partial {
    background: #fef3c7;
    color: #92400e;
}

.unpaid {
    background: #fee2e2;
    color: #991b1b;
}

/* NOTIFIKASI */

.message {
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 18px;
    background: #dcfce7;
    color: #166534;
}

.message.error {
    background: #fee2e2;
    color: #991b1b;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #94a3b8;
}

.section-title {
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 12px;
    margin-bottom: 20px;
}

/* FORM EDIT DI LUAR TABEL */

.edit-box:not(.actions .edit-box) {
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 18px;
    margin: 12px 0;
}

@media(max-width: 750px) {
    body {
        padding: 12px;
    }

    .summary {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .header {
        gap: 10px;
    }

    .panel, .header {
        padding: 17px;
    }

    table {
        min-width: 850px;
    }
}
</style>
</head>

<body>

<div class="container">

<!-- HEADER -->

<div class="header">
    <div>
        <h1>💰 Keuangan EDUMANAGE</h1>
        <p class="subtitle">Sistem Manajemen Pendidikan</p>
        <strong><?= financeEscape($institution ?? 'Institusi Pendidikan') ?></strong>
    </div>
    <div class="icon">💰</div>
</div>

<?php if ($flash): ?>
<div class="message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>">
    <?= financeEscape($flash['message'] ?? '') ?>
</div>
<?php endif; ?>

<!-- RINGKASAN -->

<div class="summary">
    <div class="card">
        <small>TOTAL PEMASUKAN</small>
        <h2 class="income"><?= financeRupiah($summary['income']) ?></h2>
    </div>

    <div class="card">
        <small>TOTAL PENGELUARAN</small>
        <h2 class="expense"><?= financeRupiah($summary['expense']) ?></h2>
    </div>

    <div class="card">
        <small>SALDO KAS</small>
        <h2 class="balance"><?= financeRupiah($summary['balance']) ?></h2>
    </div>
</div>

<!-- NAVIGASI -->

<div class="panel">
    <h2>Menu Keuangan</h2>
    <div class="tabs">
        <a href="#transaksi">Transaksi</a>
        <a href="#biaya">Jenis Biaya</a>
        <a href="#tagihan">Tagihan</a>
        <a href="#pembayaran">Pembayaran</a>
        <a href="#riwayat">Riwayat</a>
    </div>
</div>

<!-- TRANSAKSI -->

<div class="panel" id="transaksi">

<h2 class="section-title">📝 Transaksi Keuangan</h2>
<h3>Tambah Transaksi</h3>

<form method="POST" action="index.php?route=finance/transaction/store">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">

<div class="form-grid">

<div class="form-group">
<label>Jenis Transaksi</label>
<select name="transaction_type" required>
<option value="">Pilih jenis</option>
<option value="PEMASUKAN">Pemasukan</option>
<option value="PENGELUARAN">Pengeluaran</option>
</select>
</div>

<div class="form-group">
<label>Kategori</label>
<input name="category" required placeholder="Contoh: SPP, Gaji, Operasional">
</div>

<div class="form-group">
<label>Tanggal</label>
<input type="date" name="transaction_date" value="<?= $today ?>" required>
</div>

<div class="form-group">
<label>Nominal</label>
<input type="number" name="amount" min="1" step="0.01" required>
</div>

<div class="form-group">
<label>Metode Pembayaran</label>
<select name="payment_method">
<option value="">Pilih metode</option>
<option value="TUNAI">Tunai</option>
<option value="TRANSFER">Transfer</option>
<option value="QRIS">QRIS</option>
<option value="LAINNYA">Lainnya</option>
</select>
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="description"></textarea>
</div>

</div>

<button class="green" type="submit">+ Simpan Transaksi</button>
</form>

<hr>

<h3>Daftar Transaksi</h3>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>No.</th>
<th>Tanggal</th>
<th>Jenis</th>
<th>Kategori</th>
<th>Keterangan</th>
<th>Nominal</th>
<th>Metode</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if (!$transactions): ?>
<tr><td colspan="8" class="empty">Belum ada transaksi.</td></tr>
<?php endif; ?>

<?php foreach ($transactions as $i => $t): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= financeEscape($t['transaction_date']) ?></td>
<td><?= financeEscape($t['transaction_type']) ?></td>
<td><?= financeEscape($t['category']) ?></td>
<td><?= financeEscape($t['description'] ?? '-') ?></td>
<td><?= financeRupiah($t['amount']) ?></td>
<td><?= financeEscape($t['payment_method'] ?? '-') ?></td>
<td>
<div class="actions">

<details class="edit-box">
<summary>Edit</summary>
<form method="POST" action="index.php?route=finance/transaction/update">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$t['id'] ?>">

<label>Jenis</label>
<select name="transaction_type" required>
<option value="PEMASUKAN" <?= $t['transaction_type']==='PEMASUKAN'?'selected':'' ?>>Pemasukan</option>
<option value="PENGELUARAN" <?= $t['transaction_type']==='PENGELUARAN'?'selected':'' ?>>Pengeluaran</option>
</select>

<label>Tanggal</label>
<input type="date" name="transaction_date" value="<?= financeEscape($t['transaction_date']) ?>" required>

<label>Kategori</label>
<input name="category" value="<?= financeEscape($t['category']) ?>" required>

<label>Keterangan</label>
<textarea name="description"><?= financeEscape($t['description'] ?? '') ?></textarea>

<label>Nominal</label>
<input type="number" name="amount" min="1" step="0.01" value="<?= financeEscape($t['amount']) ?>" required>

<label>Metode</label>
<select name="payment_method">
<?php foreach (['TUNAI','TRANSFER','QRIS','LAINNYA'] as $m): ?>
<option value="<?= $m ?>" <?= ($t['payment_method'] ?? '')===$m?'selected':'' ?>><?= $m ?></option>
<?php endforeach; ?>
</select>

<button class="orange" type="submit">Simpan Perubahan</button>
</form>
</details>

<form method="POST" action="index.php?route=finance/transaction/delete" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
<button class="red" type="submit">Hapus</button>
</form>

</div>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

<!-- JENIS BIAYA -->

<div class="panel" id="biaya">

<h2 class="section-title">📋 Jenis Biaya Pendidikan</h2>
<h3>Tambah Jenis Biaya</h3>

<form method="POST" action="index.php?route=finance/fee/store">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">

<div class="form-grid">

<div class="form-group">
<label>Nama Biaya</label>
<input name="fee_name" required>
</div>

<div class="form-group">
<label>Nominal Default</label>
<input type="number" name="default_amount" min="0" step="0.01" required>
</div>

<div class="form-group">
<label>Periode</label>
<select name="billing_period" required>
<option value="BULANAN">Bulanan</option>
<option value="TAHUNAN">Tahunan</option>
<option value="SEKALI">Sekali Bayar</option>
<option value="LAINNYA">Lainnya</option>
</select>
</div>

<div class="form-group">
<label>Keterangan</label>
<textarea name="description"></textarea>
</div>

</div>

<button class="green" type="submit">+ Tambah Biaya</button>
</form>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>No.</th>
<th>Nama Biaya</th>
<th>Periode</th>
<th>Nominal</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if (!$feeTypes): ?>
<tr><td colspan="5" class="empty">Belum ada jenis biaya.</td></tr>
<?php endif; ?>

<?php foreach ($feeTypes as $i => $f): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= financeEscape($f['fee_name']) ?></td>
<td><?= financeEscape($f['billing_period']) ?></td>
<td><?= financeRupiah($f['default_amount']) ?></td>
<td>
<div class="actions">

<details class="edit-box">
<summary>Edit</summary>
<form method="POST" action="index.php?route=finance/fee/update">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$f['id'] ?>">

<label>Nama Biaya</label>
<input name="fee_name" value="<?= financeEscape($f['fee_name']) ?>" required>

<label>Nominal</label>
<input type="number" name="default_amount" min="0" step="0.01" value="<?= financeEscape($f['default_amount']) ?>" required>

<label>Periode</label>
<select name="billing_period">
<?php foreach (['BULANAN','TAHUNAN','SEKALI','LAINNYA'] as $p): ?>
<option value="<?= $p ?>" <?= $f['billing_period']===$p?'selected':'' ?>><?= $p ?></option>
<?php endforeach; ?>
</select>

<label>Keterangan</label>
<textarea name="description"><?= financeEscape($f['description'] ?? '') ?></textarea>

<button class="orange" type="submit">Simpan Perubahan</button>
</form>
</details>

<form method="POST" action="index.php?route=finance/fee/delete" onsubmit="return confirm('Hapus atau nonaktifkan jenis biaya ini?')">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
<button class="red" type="submit">Hapus</button>
</form>

</div>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

<!-- TAGIHAN -->

<div class="panel" id="tagihan">

<h2 class="section-title">📄 Tagihan Siswa / Mahasiswa</h2>
<h3>Buat Tagihan Baru</h3>

<form method="POST" action="index.php?route=finance/invoice/store">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">

<div class="form-grid">

<div class="form-group">
<label>Jenis Penerima</label>
<select name="recipient_type" required>
<option value="SISWA">Siswa</option>
<option value="MAHASISWA">Mahasiswa</option>
</select>
</div>

<div class="form-group">
<label>Nama Siswa / Mahasiswa</label>
<input type="text" name="recipient_name" maxlength="150" placeholder="Ketik nama penerima tagihan" required>
</div>

<div class="form-group">
<label>NIS / NIM / Nomor Identitas</label>
<input type="text" name="recipient_number" maxlength="30" placeholder="Opsional">
</div>

<div class="form-group">
<label>Jenis Biaya</label>
<select name="fee_type_id" required>
<option value="">Pilih biaya</option>
<?php foreach ($feeTypes as $f): ?>
<?php if ((int)($f['is_active'] ?? 1) === 1): ?>
<option value="<?= (int)$f['id'] ?>">
<?= financeEscape($f['fee_name']) ?> - <?= financeRupiah($f['default_amount']) ?>
</option>
<?php endif; ?>
<?php endforeach; ?>
</select>
</div>

<div class="form-group">
<label>Periode Tagihan</label>
<input name="period_label" placeholder="Contoh: Januari 2027">
</div>

<div class="form-group">
<label>Nominal (kosongkan untuk default)</label>
<input type="number" name="total_amount" min="0.01" step="0.01">
</div>

<div class="form-group">
<label>Tanggal Terbit</label>
<input type="date" name="issue_date" value="<?= $today ?>" required>
</div>

<div class="form-group">
<label>Jatuh Tempo</label>
<input type="date" name="due_date">
</div>

</div>

<button class="green" type="submit">+ Buat Tagihan</button>
</form>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>No.</th>
<th>Nomor Tagihan</th>
<th>Penerima</th>
<th>Jenis Biaya</th>
<th>Total</th>
<th>Dibayar</th>
<th>Sisa</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if (!$invoices): ?>
<tr><td colspan="9" class="empty">Belum ada tagihan.</td></tr>
<?php endif; ?>

<?php foreach ($invoices as $i => $v): ?>
<?php
$paid = (float)$v['paid_amount'];
$total = (float)$v['total_amount'];
$remaining = max(0, $total-$paid);
?>
<tr>
<td><?= $i+1 ?></td>
<td><?= financeEscape($v['invoice_number']) ?></td>
<td><?= financeEscape($v['student_name']) ?><br><small><?= financeEscape($v['recipient_type'] ?? 'SISWA') ?><?= !empty($v['nim']) && $v['nim'] !== '-' ? ' · ' . financeEscape($v['nim']) : '' ?></small></td>
<td><?= financeEscape($v['fee_name']) ?></td>
<td><?= financeRupiah($total) ?></td>
<td><?= financeRupiah($paid) ?></td>
<td><?= financeRupiah($remaining) ?></td>
<td><span class="status <?= financeStatus($v['status']) ?>"><?= financeEscape($v['status']) ?></span></td>
<td>
<div class="actions">

<details class="edit-box">
<summary>Edit</summary>
<form method="POST" action="index.php?route=finance/invoice/update">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$v['id'] ?>">

<label>Jenis Penerima</label>
<select name="recipient_type" required>
<option value="SISWA" <?= ($v['recipient_type'] ?? 'SISWA')==='SISWA'?'selected':'' ?>>Siswa</option>
<option value="MAHASISWA" <?= ($v['recipient_type'] ?? '')==='MAHASISWA'?'selected':'' ?>>Mahasiswa</option>
</select>

<label>Nama Siswa / Mahasiswa</label>
<input type="text" name="recipient_name" maxlength="150" value="<?= financeEscape($v['recipient_name'] ?? $v['student_name'] ?? '') ?>" required>

<label>NIS / NIM / Nomor Identitas</label>
<input type="text" name="recipient_number" maxlength="30" value="<?= financeEscape($v['recipient_number'] ?? $v['nim'] ?? '') ?>">

<label>Jenis Biaya</label>
<select name="fee_type_id" required>
<?php foreach ($feeTypes as $f): ?>
<option value="<?= (int)$f['id'] ?>" <?= (int)$v['fee_type_id']===(int)$f['id']?'selected':'' ?>>
<?= financeEscape($f['fee_name']) ?>
</option>
<?php endforeach; ?>
</select>

<label>Periode</label>
<input name="period_label" value="<?= financeEscape($v['period_label'] ?? '') ?>">

<label>Nominal</label>
<input type="number" name="total_amount" min="0.01" step="0.01" value="<?= financeEscape($v['total_amount']) ?>" required>

<label>Tanggal Terbit</label>
<input type="date" name="issue_date" value="<?= financeEscape($v['issue_date']) ?>" required>

<label>Jatuh Tempo</label>
<input type="date" name="due_date" value="<?= financeEscape($v['due_date'] ?? '') ?>">

<button class="orange" type="submit">Simpan Perubahan</button>
</form>
</details>

<form method="POST" action="index.php?route=finance/invoice/delete" onsubmit="return confirm('Yakin menghapus tagihan ini? Tagihan dengan pembayaran tidak dapat dihapus.')">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
<button class="red" type="submit">Hapus</button>
</form>

</div>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

<!-- PEMBAYARAN -->

<div class="panel" id="pembayaran">

<h2 class="section-title">💳 Catat Pembayaran</h2>

<form method="POST" action="index.php?route=finance/payment/store">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">

<div class="form-grid">

<div class="form-group">
<label>Tagihan</label>
<select name="invoice_id" required>
<option value="">Pilih tagihan</option>
<?php foreach ($invoices as $v): ?>
<?php $remaining = (float)$v['total_amount']-(float)$v['paid_amount']; ?>
<?php if ($remaining > 0 && $v['status'] !== 'DIBATALKAN'): ?>
<option value="<?= (int)$v['id'] ?>">
<?= financeEscape($v['invoice_number']) ?> -
<?= financeEscape($v['student_name']) ?> -
Sisa <?= financeRupiah($remaining) ?>
</option>
<?php endif; ?>
<?php endforeach; ?>
</select>
</div>

<div class="form-group">
<label>Nominal Pembayaran</label>
<input type="number" name="amount" min="0.01" step="0.01" required>
</div>

<div class="form-group">
<label>Tanggal Pembayaran</label>
<input type="date" name="payment_date" value="<?= $today ?>" required>
</div>

<div class="form-group">
<label>Metode Pembayaran</label>
<select name="payment_method">
<option value="">Pilih metode</option>
<option value="TUNAI">Tunai</option>
<option value="TRANSFER">Transfer</option>
<option value="QRIS">QRIS</option>
<option value="LAINNYA">Lainnya</option>
</select>
</div>

<div class="form-group">
<label>Catatan</label>
<textarea name="notes"></textarea>
</div>

</div>

<button class="green" type="submit">✓ Simpan Pembayaran</button>
</form>

</div>

<!-- RIWAYAT PEMBAYARAN -->

<div class="panel" id="riwayat">

<h2 class="section-title">📊 Riwayat Pembayaran</h2>

<div class="table-wrap">
<table>
<thead>
<tr>
<th>No.</th>
<th>Tanggal</th>
<th>Nomor Kuitansi</th>
<th>Penerima</th>
<th>Jenis Biaya</th>
<th>Nominal</th>
<th>Metode</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if (!$payments): ?>
<tr><td colspan="8" class="empty">Belum ada pembayaran.</td></tr>
<?php endif; ?>

<?php foreach ($payments as $i => $p): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= financeEscape($p['payment_date']) ?></td>
<td><?= financeEscape($p['receipt_number']) ?></td>
<td><?= financeEscape($p['student_name']) ?><br><small><?= financeEscape($p['recipient_type'] ?? 'SISWA') ?><?= !empty($p['nim']) && $p['nim'] !== '-' ? ' · ' . financeEscape($p['nim']) : '' ?></small></td>
<td><?= financeEscape($p['fee_name']) ?></td>
<td><?= financeRupiah($p['amount']) ?></td>
<td><?= financeEscape($p['payment_method'] ?? '-') ?></td>
<td>
<div class="actions">

<details class="edit-box">
<summary>Edit</summary>
<form method="POST" action="index.php?route=finance/payment/update">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$p['id'] ?>">

<label>Tanggal Pembayaran</label>
<input type="date" name="payment_date" value="<?= financeEscape($p['payment_date']) ?>" required>

<label>Nominal</label>
<input type="number" name="amount" min="0.01" step="0.01" value="<?= financeEscape($p['amount']) ?>" required>

<label>Metode</label>
<select name="payment_method">
<?php foreach (['TUNAI','TRANSFER','QRIS','LAINNYA'] as $m): ?>
<option value="<?= $m ?>" <?= ($p['payment_method'] ?? '')===$m?'selected':'' ?>><?= $m ?></option>
<?php endforeach; ?>
</select>

<label>Catatan</label>
<textarea name="notes"><?= financeEscape($p['notes'] ?? '') ?></textarea>

<button class="orange" type="submit">Simpan Perubahan</button>
</form>
</details>

<form method="POST" action="index.php?route=finance/payment/delete" onsubmit="return confirm('Yakin menghapus pembayaran ini? Saldo dan status tagihan akan diperbarui.')">
<input type="hidden" name="csrf_token" value="<?= financeEscape($csrfToken) ?>">
<input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
<button class="red" type="submit">Hapus</button>
</form>

</div>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>

<a href="index.php?route=dashboard" class="btn gray">← Kembali ke Dashboard</a>

</div>

</div>

</body>
</html>
