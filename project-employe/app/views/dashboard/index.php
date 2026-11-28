
<?php

function dashboardEscape($value) {
    if (is_array($value)) {
        $value = $value['institution_name'] ?? '';
    }

    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// DATA INSTITUSI
$institutionData = $institution ?? [];

$institutionName = is_array($institutionData)
    ? ($institutionData['institution_name'] ?? 'Institusi Pendidikan')
    : ($institutionData ?: 'Institusi Pendidikan');

$institutionType = is_array($institutionData)
    ? strtoupper($institutionData['institution_type'] ?? 'SD')
    : 'SD';

// FOTO PROFIL SEKOLAH
$profilePhoto = is_array($institutionData)
    ? ($institutionData['profile_photo'] ?? '')
    : '';

$baseUrl = rtrim(
    dirname($_SERVER['SCRIPT_NAME'] ?? ''),
    '/\\'
);

if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

$profilePhotoUrl = '';

if ($profilePhoto !== '') {
    $profilePhotoUrl = $baseUrl . '/' .
        ltrim($profilePhoto, '/\\');
}

$isUniversity = $institutionType === 'UNIVERSITAS';

$studentLabel = $isUniversity ? 'Mahasiswa' : 'Siswa';
$teacherLabel = $isUniversity ? 'Dosen' : 'Guru';

$totalStudents = (int)($totalStudents ?? 0);
$totalTeachers = (int)($totalTeachers ?? 0);
$totalClasses = (int)($totalClasses ?? 0);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="theme-color" content="#17365d">

<title>Dashboard EDUMANAGE</title>

<style>

/* =====================================
   RESET DAN DASAR
===================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    width: 100%;
    overflow-x: hidden;
    -webkit-text-size-adjust: 100%;
}

body {
    width: 100%;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #17365d;
    overflow-x: hidden;
}

a, button {
    -webkit-tap-highlight-color: transparent;
}

a {
    touch-action: manipulation;
}

/* =====================================
   SIDEBAR DESKTOP
===================================== */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100vh;
    background: #17365d;
    padding: 25px 18px;
    color: white;
    overflow-y: auto;
    z-index: 100;
}

.brand {
    font-size: 27px;
    font-weight: bold;
    margin: 10px 5px 40px;
    letter-spacing: .5px;
}

.brand span {
    color: #60a5fa;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 15px 16px;
    margin-bottom: 8px;
    border-radius: 8px;
    font-size: 14px;
    transition: .2s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
}

/* =====================================
   MAIN CONTENT
===================================== */

.main {
    margin-left: 280px;
    padding: 30px;
    min-height: 100vh;
    width: calc(100% - 280px);
    max-width: 100%;
}

/* =====================================
   HEADER
===================================== */

.header {
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 25px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;

    box-shadow: 0 3px 12px rgba(0,0,0,.03);
}

.header h2 {
    margin-bottom: 10px;
    font-size: 25px;
}

.header p {
    color: #64748b;
    line-height: 1.6;
    font-size: 14px;
}

/* =====================================
   PROFIL INSTITUSI
===================================== */

.profile {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.school-icon {
    width: 105px;
    height: 105px;
    background: #eff6ff;
    border-radius: 15px;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;
    font-size: 48px;
    flex-shrink: 0;
}

.school-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.badge {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 12px 18px;
    border-radius: 9px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 10px;
    font-size: 13px;
}

.profile a {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    background: #17365d;
    color: white;
    text-decoration: none;

    padding: 10px 12px;
    border-radius: 7px;
    font-size: 12px;
    margin: 2px;
    min-height: 40px;

    transition: .2s;
}

.profile a:hover {
    background: #2563eb;
}

/* =====================================
   STATISTIK
===================================== */

.cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 27px;
    border-radius: 15px;
    min-width: 0;
    box-shadow: 0 3px 12px rgba(0,0,0,.03);
    border: 1px solid #e8eef5;
    transition: .2s;
}

.card:hover {
    transform: translateY(-3px);
}

.card-icon {
    font-size: 35px;
    margin-bottom: 15px;
}

.card h3 {
    color: #64748b;
    font-size: 15px;
    margin-bottom: 15px;
}

.number {
    font-size: 36px;
    font-weight: bold;
    color: #17365d;
}

/* =====================================
   WELCOME
===================================== */

.welcome {
    background: linear-gradient(120deg, #17365d, #2563eb);
    color: white;
    margin-top: 28px;
    padding: 38px;
    border-radius: 15px;
    position: relative;
    overflow: hidden;
}

.welcome h2 {
    margin-bottom: 15px;
    font-size: 24px;
}

.welcome p {
    color: #dbeafe;
    line-height: 1.8;
    font-size: 14px;
    max-width: 750px;
}

/* =====================================
   AKSES CEPAT
===================================== */

.section {
    margin-top: 30px;
}

.section h3 {
    margin-bottom: 18px;
    font-size: 20px;
}

.quick-menu {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.quick-menu a {
    background: white;
    padding: 23px;
    border-radius: 12px;

    color: #17365d;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;

    border: 1px solid #e2e8f0;
    transition: .2s;

    min-width: 0;
}

.quick-menu a:hover {
    border-color: #2563eb;
    color: #2563eb;
    transform: translateY(-3px);
}

.quick-menu span {
    display: block;
    font-size: 28px;
    margin-bottom: 13px;
}

/* =====================================
   TABLET
===================================== */

@media (max-width: 1100px) {

    .sidebar {
        width: 230px;
    }

    .main {
        margin-left: 230px;
        width: calc(100% - 230px);
        padding: 22px;
    }

    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .quick-menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

/* =====================================
   MOBILE
===================================== */

@media (max-width: 768px) {

    body {
        padding: 0;
    }

    /* Navigasi horizontal untuk HP */

    .sidebar {
        position: sticky;
        top: 0;
        left: auto;

        width: 100%;
        height: auto;
        min-height: 0;

        padding: 10px 12px;
        margin: 0;

        display: flex;
        flex-direction: column;
        align-items: stretch;

        overflow: visible;

        box-shadow: 0 3px 12px rgba(0,0,0,.12);
    }

    .brand {
        display: block;
        font-size: 22px;
        margin: 3px 5px 10px;
        flex-shrink: 0;
    }

    .sidebar a {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        flex: 0 0 auto;

        padding: 10px 13px;
        min-height: 42px;

        margin: 0;
        font-size: 12px;
        border-radius: 8px;
        white-space: nowrap;
    }

    /* Baris menu bisa digeser */

    .sidebar {
        overflow-x: hidden;
    }

    .sidebar a:first-of-type {
        margin-left: 0;
    }

    /* Menu navigation wrapper tidak tersedia,
       gunakan baris link sebagai alur horizontal */

    .sidebar {
        display: flex;
    }

    .sidebar a {
        width: max-content;
    }

    .main {
        width: 100%;
        margin-left: 0;
        padding: 17px 14px 30px;
        min-height: auto;
    }

    .header {
        padding: 19px;
        margin-bottom: 18px;
        gap: 17px;
        border-radius: 13px;
    }

    .header h2 {
        font-size: 22px;
    }

    .header p {
        font-size: 13px;
    }

    .profile {
        width: 100%;
        align-items: center;
    }

    .school-icon {
        width: 78px;
        height: 78px;
        font-size: 35px;
    }

    .badge {
        display: inline-block;
        padding: 9px 13px;
    }

    .profile a {
        min-height: 42px;
        font-size: 12px;
    }

    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .card {
        padding: 18px 15px;
        border-radius: 12px;
    }

    .card-icon {
        font-size: 29px;
        margin-bottom: 12px;
    }

    .card h3 {
        font-size: 13px;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    .number {
        font-size: 29px;
    }

    .welcome {
        margin-top: 20px;
        padding: 23px 19px;
        border-radius: 13px;
    }

    .welcome h2 {
        font-size: 20px;
    }

    .welcome p {
        font-size: 13px;
        line-height: 1.7;
    }

    .section {
        margin-top: 25px;
    }

    .section h3 {
        font-size: 18px;
        margin-bottom: 14px;
    }

    .quick-menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .quick-menu a {
        padding: 17px 14px;
        font-size: 12px;
        border-radius: 11px;
        line-height: 1.5;
    }

    .quick-menu span {
        font-size: 25px;
        margin-bottom: 9px;
    }

}

/* =====================================
   HP KECIL
===================================== */

@media (max-width: 380px) {

    .main {
        padding: 13px 10px 25px;
    }

    .header {
        padding: 15px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px;
    }

    .card-icon {
        margin: 0;
        font-size: 29px;
    }

    .card h3 {
        margin: 0 0 5px;
    }

    .number {
        font-size: 25px;
    }

    .quick-menu a {
        padding: 14px 11px;
    }

}

/* =====================================
   TOUCH DAN AKSESIBILITAS
===================================== */

@media (hover: none) {

    .card:hover,
    .quick-menu a:hover {
        transform: none;
    }

}

</style>

</head>

<body>

<aside class="sidebar">

    <div class="brand">
        EDU<span>MANAGE</span>
    </div>

    <a href="index.php?route=dashboard" class="active">
        🏠 Dashboard
    </a>

    <a href="index.php?route=students">
        🎓 Data <?= dashboardEscape($studentLabel) ?>
    </a>

    <a href="index.php?route=teachers">
        👨‍🏫 Data <?= dashboardEscape($teacherLabel) ?>
    </a>

    <a href="index.php?route=classes">
        🏫 Data Kelas
    </a>

    <a href="index.php?route=academics">
        📚 Akademik
    </a>

    <a href="index.php?route=finance">
        💰 Keuangan
    </a>

    <a href="index.php?route=reports">
        📊 Laporan
    </a>

    <a href="index.php?route=logout">
        🚪 Logout
    </a>

</aside>

<main class="main">

    <div class="header">

        <div>
            <h2>Dashboard</h2>
            <p>Selamat datang di sistem EDUMANAGE</p>
            <p><?= dashboardEscape($institutionName) ?></p>
        </div>

        <div class="profile">

            <div class="school-icon">

                <?php if ($profilePhotoUrl !== ''): ?>

                    <img
                        src="<?= dashboardEscape($profilePhotoUrl) ?>"
                        alt="Foto Profil Sekolah"
                    >

                <?php else: ?>

                    🏫

                <?php endif; ?>

            </div>

            <div>

                <div class="badge">
                    <?= dashboardEscape($institutionType) ?>
                </div>

                <a href="index.php?route=institution/edit">
                    ✏️ Edit Sekolah
                </a>

                <a href="index.php?route=institution/edit">
                    📷 Edit Foto
                </a>

                <a href="index.php?route=account">
                    ⚙️ Akun
                </a>

            </div>

        </div>

    </div>

    <!-- STATISTIK -->

    <div class="cards">

        <div class="card">

            <div class="card-icon">🎓</div>

            <div>
                <h3>Total <?= dashboardEscape($studentLabel) ?></h3>
                <div class="number"><?= $totalStudents ?></div>
            </div>

        </div>

        <div class="card">

            <div class="card-icon">👨‍🏫</div>

            <div>
                <h3>Total <?= dashboardEscape($teacherLabel) ?></h3>
                <div class="number"><?= $totalTeachers ?></div>
            </div>

        </div>

        <div class="card">

            <div class="card-icon">🏫</div>

            <div>
                <h3>Total Kelas</h3>
                <div class="number"><?= $totalClasses ?></div>
            </div>

        </div>

    </div>

    <!-- WELCOME -->

    <div class="welcome">

        <h2>Selamat Datang di EDUMANAGE!</h2>

        <p>
            EDUMANAGE merupakan sistem manajemen pendidikan
            terintegrasi untuk membantu pengelolaan data,
            administrasi, dan aktivitas akademik
            <?= $isUniversity ? 'perguruan tinggi' : 'sekolah' ?>.
        </p>

    </div>

    <!-- AKSES CEPAT -->

    <div class="section">

        <h3>Akses Cepat</h3>

        <div class="quick-menu">

            <a href="index.php?route=students">
                <span>🎓</span>
                Data <?= dashboardEscape($studentLabel) ?>
            </a>

            <a href="index.php?route=teachers">
                <span>👨‍🏫</span>
                Data <?= dashboardEscape($teacherLabel) ?>
            </a>

            <a href="index.php?route=classes">
                <span>🏫</span>
                Manajemen Kelas
            </a>

            <a href="index.php?route=academics">
                <span>📚</span>
                Akademik
            </a>

            <a href="index.php?route=finance">
                <span>💰</span>
                Keuangan
            </a>

            <a href="index.php?route=reports">
                <span>📊</span>
                Laporan
            </a>

        </div>

    </div>

</main>

</body>
</html>
