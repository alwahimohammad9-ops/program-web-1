
<?php
function teacherCreateEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$teacher = $teacher ?? [];
$errors = $errors ?? [];
$isUniversity = strtoupper($_SESSION['admin']['institution_type'] ?? '') === 'UNIVERSITAS';
$label = $isUniversity ? 'Dosen' : 'Guru';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah <?= $label ?> - EDUMANAGE</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f1f5fb;color:#17365d}
.container{max-width:900px;margin:30px auto;padding:20px}
.hero{padding:30px;border-radius:20px;color:white;background:linear-gradient(120deg,#142d50,#2563eb);margin-bottom:22px}
.hero h2{margin:0 0 9px;font-size:27px}
.hero p{margin:0;color:#dbeafe;line-height:1.6}
.card{background:white;padding:28px;border-radius:18px;box-shadow:0 8px 25px #0f172a0d}
.section{font-size:17px;font-weight:bold;margin:8px 0 20px;padding-bottom:13px;border-bottom:1px solid #e5edf7}
.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.group{margin-bottom:17px}
label{display:block;font-size:14px;font-weight:bold;margin-bottom:8px}
input{width:100%;padding:14px;border:1px solid #d5dfed;border-radius:10px;font-size:14px;outline:none}
input:focus{border-color:#3478f6;box-shadow:0 0 0 3px #3478f61c}
.hint{font-size:12px;color:#64748b;margin-top:7px;line-height:1.5}
.account{margin-top:25px;padding:23px;background:#f3f7ff;border:1px solid #dce8ff;border-radius:15px}
.account .section{color:#2456a4}
.error{padding:14px;background:#fee2e2;color:#991b1b;border-radius:10px;margin-bottom:20px}
.actions{display:flex;gap:12px;margin-top:25px;flex-wrap:wrap}
.btn{padding:13px 22px;border:0;border-radius:10px;font-weight:bold;text-decoration:none;cursor:pointer;font-size:14px}
.primary{background:#2563eb;color:white}
.secondary{background:#e8eef7;color:#17365d}
@media(max-width:650px){.container{padding:12px;margin:12px auto}.card{padding:19px}.grid{grid-template-columns:1fr;gap:0}.hero{padding:23px}.actions .btn{width:100%;text-align:center}}
</style>
</head>
<body>
<div class="container">

    <div class="hero">
        <h2>👨‍🏫 Tambah <?= $label ?> Baru</h2>
        <p>Lengkapi profil tenaga pendidik dan buat akun EDUMANAGE untuk mengakses portal pribadi.</p>
    </div>

    <div class="card">

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <?= teacherCreateEscape($error) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=teachers">

            <h3 class="section">📋 Informasi Tenaga Pendidik</h3>

            <div class="grid">
                <div class="group">
                    <label>Nomor Pegawai / NIP / NIDN *</label>
                    <input type="text" name="employee_number" required
                    value="<?= teacherCreateEscape($teacher['employee_number'] ?? '') ?>">
                </div>

                <div class="group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name" required
                    value="<?= teacherCreateEscape($teacher['name'] ?? '') ?>">
                </div>

                <div class="group">
                    <label>Jenis Kelamin *</label>
                    <select name="gender" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" <?= ($teacher['gender'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= ($teacher['gender'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div class="group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone"
                    value="<?= teacherCreateEscape($teacher['phone'] ?? '') ?>">
                </div>

                <div class="group">
                    <label>Email</label>
                    <input type="email" name="email"
                    value="<?= teacherCreateEscape($teacher['email'] ?? '') ?>">
                </div>

                <div class="group">
                    <label>Jabatan *</label>
                    <input type="text" name="position" required
                    placeholder="Guru Matematika / Dosen"
                    value="<?= teacherCreateEscape($teacher['position'] ?? '') ?>">
                </div>
            </div>

            <div class="account">
                <h3 class="section">🔐 Pembuatan Akun Login</h3>

                <div class="group">
                    <label>Username *</label>
                    <input type="text" name="username" required
                    autocomplete="off"
                    placeholder="Buat username untuk login"
                    value="<?= teacherCreateEscape($teacher['username'] ?? '') ?>">
                    <div class="hint">Username harus unik dalam sistem EDUMANAGE.</div>
                </div>

                <div class="grid">
                    <div class="group">
                        <label>Password *</label>
                        <input type="password" name="password" required minlength="8"
                        autocomplete="new-password" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="group">
                        <label>Ulangi Password *</label>
                        <input type="password" name="password_confirmation" required minlength="8"
                        autocomplete="new-password" placeholder="Ulangi password">
                    </div>
                </div>
                <div class="hint">Password akan disimpan dalam bentuk hash untuk keamanan akun.</div>
            </div>

            <div class="actions">
                <button type="submit" class="btn primary">Simpan dan Buat Akun</button>
                <a href="index.php?route=teachers" class="btn secondary">Kembali</a>
            </div>

        </form>
    </div>
</div>
</body>
</html>
