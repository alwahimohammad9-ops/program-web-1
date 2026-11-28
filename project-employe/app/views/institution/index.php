
<?php

function institutionEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$institution = is_array($institution ?? null)
    ? $institution
    : [];

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$csrfToken = $csrfToken ?? '';

$name = $institution['institution_name'] ?? '';
$type = strtoupper($institution['institution_type'] ?? 'SD');
$code = $institution['institution_code'] ?? '';
$address = $institution['address'] ?? '';
$email = $institution['email'] ?? '';
$phone = $institution['phone'] ?? '';
$photo = $institution['profile_photo'] ?? '';

$baseUrl = rtrim(
    dirname($_SERVER['SCRIPT_NAME'] ?? ''),
    '/\\'
);

if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

$photoUrl = $photo !== ''
    ? $baseUrl . '/' . ltrim($photo, '/')
    : '';

$types = [
    'RA' => 'Raudhatul Athfal (RA)',
    'MD' => 'Madrasah Diniyah (MD)',
    'PAUD' => 'Pendidikan Anak Usia Dini (PAUD)',
    'SDI' => 'Sekolah Dasar Islam (SDI)',
    'SDN' => 'Sekolah Dasar Negeri (SDN)',
    'MTS' => 'Madrasah Tsanawiyah (MTs)',
    'SMP' => 'Sekolah Menengah Pertama (SMP)',
    'SMA' => 'Sekolah Menengah Atas (SMA)',
    'SMK' => 'Sekolah Menengah Kejuruan (SMK)',
    'SD' => 'Sekolah Dasar (SD)',
    'UNIVERSITAS' => 'Universitas'
];

if (!isset($types[$type])) {
    $types[$type] = $type;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Profil Institusi | EDUMANAGE</title>

<style>

:root {
    --navy: #17365d;
    --blue: #2563eb;
    --cyan: #38bdf8;
    --background: #f1f5f9;
    --white: #ffffff;
    --text: #172b4d;
    --muted: #64748b;
    --border: #e2e8f0;
    --success: #15803d;
    --danger: #dc2626;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--background);
    color: var(--text);
    font-family: Inter, Arial, sans-serif;
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 255px;
    height: 100vh;
    padding: 25px 18px;
    background: var(--navy);
    color: white;
    z-index: 10;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 5px 8px 30px;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: .5px;
}

.brand span {
    color: var(--cyan);
}

.brand-icon {
    width: 42px;
    height: 42px;
    background: rgba(255,255,255,.12);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.menu-label {
    color: #94a3b8;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1.5px;
    padding: 12px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #dbeafe;
    text-decoration: none;
    padding: 13px 14px;
    margin-bottom: 6px;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
}

.sidebar a:hover,
.sidebar a.active {
    color: white;
    background: #2563eb;
}

.sidebar a.active {
    box-shadow: 0 4px 12px rgba(0,0,0,.15);
}

.menu-icon {
    width: 22px;
    text-align: center;
    font-size: 17px;
}

/* MAIN */

.main {
    margin-left: 255px;
    padding: 28px 35px;
    min-height: 100vh;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 28px;
}

.breadcrumb {
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 8px;
}

.topbar h1 {
    font-size: 26px;
    margin: 0;
    color: var(--navy);
}

.topbar p {
    margin: 7px 0 0;
    font-size: 13px;
    color: var(--muted);
}

.back-button {
    padding: 11px 16px;
    color: var(--navy);
    background: white;
    border: 1px solid var(--border);
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

/* FLASH */

.flash {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
}

.flash.success {
    background: #dcfce7;
    color: #166534;
}

.flash.error {
    background: #fee2e2;
    color: #991b1b;
}

/* PROFILE BANNER */

.profile-banner {
    background: linear-gradient(120deg, #17365d, #2563eb);
    border-radius: 17px;
    padding: 27px;
    color: white;
    display: flex;
    align-items: center;
    gap: 23px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}

.profile-banner:after {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    border: 35px solid rgba(255,255,255,.06);
    right: -65px;
    top: -110px;
}

.banner-logo {
    width: 85px;
    height: 85px;
    border-radius: 16px;
    background: white;
    padding: 7px;
    object-fit: contain;
    flex-shrink: 0;
}

.banner-placeholder {
    width: 85px;
    height: 85px;
    border-radius: 16px;
    background: rgba(255,255,255,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 35px;
    flex-shrink: 0;
}

.banner-info {
    position: relative;
    z-index: 1;
}

.banner-info small {
    color: #bfdbfe;
    font-size: 11px;
    letter-spacing: 1px;
    font-weight: bold;
}

.banner-info h2 {
    margin: 8px 0;
    font-size: 22px;
}

.banner-info p {
    color: #dbeafe;
    font-size: 13px;
    margin: 0;
}

/* CARD */

.card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 26px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(15,23,42,.025);
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}

.card-heading-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #eff6ff;
    color: var(--blue);
    font-size: 20px;
}

.card-heading h2 {
    font-size: 17px;
    margin: 0;
}

.card-description {
    font-size: 12px;
    line-height: 1.7;
    color: var(--muted);
    margin: 0 0 23px;
}

/* PHOTO */

.photo-section {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
    padding: 20px;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 13px;
}

.photo-preview {
    width: 135px;
    height: 135px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.photo-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.photo-placeholder {
    font-size: 48px;
    color: #94a3b8;
}

.photo-info {
    flex: 1;
    min-width: 220px;
}

.photo-info h3 {
    font-size: 15px;
    margin: 0 0 8px;
}

.photo-info p {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.7;
}

.upload-btn {
    display: inline-flex;
    padding: 11px 16px;
    background: var(--blue);
    color: white;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 5px;
}

.upload-btn:hover {
    background: #1d4ed8;
}

#profilePhoto {
    display: none;
}

/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.form-group {
    min-width: 0;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
    color: #334155;
}

.required {
    color: var(--danger);
}

input,
select,
textarea {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    font-size: 13px;
    font-family: inherit;
    color: var(--text);
    background: white;
    outline: none;
    transition: .2s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

textarea {
    min-height: 100px;
    resize: vertical;
}

input::placeholder,
textarea::placeholder {
    color: #94a3b8;
}

/* BUTTONS */

.actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid var(--border);
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 13px 20px;
    border-radius: 9px;
    border: 0;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    font-family: inherit;
}

.btn-primary {
    background: var(--blue);
    color: white;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #e2e8f0;
    color: #334155;
}

.footer {
    text-align: center;
    padding: 20px;
    color: #94a3b8;
    font-size: 11px;
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .sidebar {
        width: 210px;
    }

    .main {
        margin-left: 210px;
        padding: 22px;
    }
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 15px;
    }

    .brand {
        padding-bottom: 15px;
    }

    .sidebar a {
        display: inline-flex;
        padding: 10px;
        margin: 2px;
        font-size: 11px;
    }

    .menu-label {
        display: none;
    }

    .main {
        margin-left: 0;
        padding: 17px;
    }

    .topbar h1 {
        font-size: 22px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .form-group.full {
        grid-column: auto;
    }

    .card {
        padding: 19px;
    }

    .profile-banner {
        padding: 20px;
    }

    .banner-logo,
    .banner-placeholder {
        width: 65px;
        height: 65px;
    }

    .banner-info h2 {
        font-size: 17px;
    }

    .actions {
        flex-direction: column-reverse;
    }

    .actions .btn {
        width: 100%;
    }
}

</style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">🏫</div>
        EDU<span>MANAGE</span>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="<?= $baseUrl ?>/index.php?route=dashboard">
        <span class="menu-icon">▦</span> Dashboard
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=students">
        <span class="menu-icon">🎓</span> Data Siswa
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=teachers">
        <span class="menu-icon">👨‍🏫</span> Data Guru
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=classes">
        <span class="menu-icon">🏫</span> Data Kelas
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=academics">
        <span class="menu-icon">📚</span> Akademik
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=finance">
        <span class="menu-icon">💰</span> Keuangan
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=reports">
        <span class="menu-icon">📊</span> Laporan
    </a>

    <div class="menu-label">PENGATURAN</div>

    <a href="<?= $baseUrl ?>/index.php?route=institution/edit"
       class="active">
        <span class="menu-icon">⚙</span> Data Sekolah
    </a>

    <a href="<?= $baseUrl ?>/index.php?route=logout">
        <span class="menu-icon">↪</span> Logout
    </a>

</aside>

<main class="main">

    <div class="topbar">

        <div>
            <div class="breadcrumb">
                EDUMANAGE / Pengaturan / Data Sekolah
            </div>

            <h1>Profil Institusi</h1>

            <p>
                Kelola identitas dan informasi lembaga pendidikan.
            </p>
        </div>

        <a href="<?= $baseUrl ?>/index.php?route=dashboard"
           class="back-button">
            ← Dashboard
        </a>

    </div>

    <?php if ($flash): ?>

        <div class="flash <?= institutionEscape($flash['type'] ?? '') ?>">
            <?= institutionEscape($flash['message'] ?? '') ?>
        </div>

    <?php endif; ?>

    <div class="profile-banner">

        <?php if ($photoUrl): ?>

            <img
                src="<?= institutionEscape($photoUrl) ?>"
                class="banner-logo"
                alt="Logo institusi"
            >

        <?php else: ?>

            <div class="banner-placeholder">🏫</div>

        <?php endif; ?>

        <div class="banner-info">

            <small>IDENTITAS LEMBAGA PENDIDIKAN</small>

            <h2>
                <?= institutionEscape($name ?: 'Nama Institusi Anda') ?>
            </h2>

            <p>
                <?= institutionEscape($types[$type] ?? $type) ?>
                &nbsp; | &nbsp;
                <?= institutionEscape($code ?: 'Kode belum diisi') ?>
            </p>

        </div>

    </div>

    <form
        method="POST"
        action="<?= $baseUrl ?>/index.php?route=institution/update"
        enctype="multipart/form-data"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= institutionEscape($csrfToken) ?>"
        >

        <!-- FOTO PROFIL -->

        <section class="card">

            <div class="card-heading">

                <div class="card-heading-icon">🖼</div>

                <h2>Logo dan Foto Profil Sekolah</h2>

            </div>

            <p class="card-description">
                Logo ini digunakan sebagai identitas visual institusi
                pada halaman aplikasi dan dokumen laporan.
            </p>

            <div class="photo-section">

                <div class="photo-preview" id="photoPreview">

                    <?php if ($photoUrl): ?>

                        <img
                            src="<?= institutionEscape($photoUrl) ?>"
                            alt="Logo sekolah"
                        >

                    <?php else: ?>

                        <div class="photo-placeholder">🏫</div>

                    <?php endif; ?>

                </div>

                <div class="photo-info">

                    <h3>Logo Institusi</h3>

                    <p>
                        Gunakan logo resmi sekolah atau madrasah.
                        Format JPG, JPEG, atau PNG.
                        Ukuran maksimal 2 MB.
                    </p>

                    <label
                        class="upload-btn"
                        for="profilePhoto"
                    >
                        📷 Pilih Logo Sekolah
                    </label>

                    <input
                        type="file"
                        id="profilePhoto"
                        name="profile_photo"
                        accept="image/jpeg,image/png"
                    >

                    <p id="photoFileName">
                        <?= $photo
                            ? 'Logo saat ini tersimpan.'
                            : 'Belum ada logo yang diunggah.' ?>
                    </p>

                </div>

            </div>

        </section>

        <!-- IDENTITAS -->

        <section class="card">

            <div class="card-heading">

                <div class="card-heading-icon">🏫</div>

                <h2>Informasi Identitas Institusi</h2>

            </div>

            <p class="card-description">
                Informasi ini menjadi identitas utama lembaga
                dalam penggunaan sistem EDUMANAGE.
            </p>

            <div class="form-grid">

                <div class="form-group full">

                    <label>
                        Nama Sekolah / Institusi
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="institution_name"
                        maxlength="150"
                        value="<?= institutionEscape($name) ?>"
                        placeholder="Masukkan nama resmi sekolah"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>
                        Jenjang Pendidikan
                        <span class="required">*</span>
                    </label>

                    <select name="institution_type" required>

                        <?php foreach ($types as $value => $label): ?>

                            <option
                                value="<?= institutionEscape($value) ?>"
                                <?= $type === $value ? 'selected' : '' ?>
                            >
                                <?= institutionEscape($label) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>
                        Kode Institusi
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="institution_code"
                        maxlength="30"
                        value="<?= institutionEscape($code) ?>"
                        placeholder="Masukkan kode institusi"
                        required
                    >

                </div>

                <div class="form-group full">

                    <label>Alamat Lengkap Sekolah</label>

                    <textarea
                        name="address"
                        placeholder="Masukkan alamat lengkap sekolah"
                    ><?= institutionEscape($address) ?></textarea>

                </div>

            </div>

        </section>

        <!-- KONTAK -->

        <section class="card">

            <div class="card-heading">

                <div class="card-heading-icon">📞</div>

                <h2>Informasi Kontak</h2>

            </div>

            <p class="card-description">
                Lengkapi informasi kontak resmi lembaga pendidikan.
            </p>

            <div class="form-grid">

                <div class="form-group">

                    <label>Email Sekolah</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= institutionEscape($email) ?>"
                        placeholder="contoh@sekolah.sch.id"
                    >

                </div>

                <div class="form-group">

                    <label>Nomor Telepon</label>

                    <input
                        type="text"
                        name="phone"
                        maxlength="30"
                        value="<?= institutionEscape($phone) ?>"
                        placeholder="Masukkan nomor telepon"
                    >

                </div>

            </div>

            <div class="actions">

                <a
                    href="<?= $baseUrl ?>/index.php?route=dashboard"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    💾 Simpan Perubahan
                </button>

            </div>

        </section>

    </form>

    <footer class="footer">
        EDUMANAGE © <?= date('Y') ?> · Education Management System
    </footer>

</main>

<script>

const photoInput = document.getElementById('profilePhoto');
const photoPreview = document.getElementById('photoPreview');
const photoFileName = document.getElementById('photoFileName');

photoInput.addEventListener('change', function() {

    const file = this.files[0];

    if (!file) return;

    const allowedTypes = [
        'image/jpeg',
        'image/png'
    ];

    if (!allowedTypes.includes(file.type)) {
        alert('Format foto harus JPG, JPEG, atau PNG.');
        this.value = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function(event) {

        photoPreview.innerHTML = '';

        const image = document.createElement('img');

        image.src = event.target.result;
        image.alt = 'Preview logo sekolah';

        photoPreview.appendChild(image);

    };

    reader.readAsDataURL(file);

    photoFileName.textContent = file.name;

});

</script>

</body>
</html>
