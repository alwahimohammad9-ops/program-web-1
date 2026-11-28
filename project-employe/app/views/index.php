
<?php

// ==========================================
// DATA DASHBOARD EDUMANAGE
// ==========================================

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

// Data institusi
$institutionData = $institution ?? [];

if (is_array($institutionData)) {
    $institutionName = $institutionData['institution_name'] ?? 'Institusi Pendidikan';
    $institutionType = strtoupper($institutionData['institution_type'] ?? 'SD');
} else {
    $institutionName = $institutionData ?: 'Institusi Pendidikan';
    $institutionType = 'SD';
}

// Menentukan jenis pendidikan
$isUniversity = $institutionType === 'UNIVERSITAS';

$studentLabel = $isUniversity ? 'Mahasiswa' : 'Siswa';
$teacherLabel = $isUniversity ? 'Dosen' : 'Guru';

// Statistik
$totalStudents = (int)($totalStudents ?? 0);
$totalTeachers = (int)($totalTeachers ?? 0);
$totalClasses = (int)($totalClasses ?? 0);

// URL dasar
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

function dashboardUrl($route) {
    global $baseUrl;

    return $baseUrl . '/index.php?route=' . urlencode($route);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard - EDUMANAGE</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #17365d;
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 280px;
    height: 100vh;
    background: #17365d;
    padding: 25px 18px;
    color: white;
    overflow-y: auto;
}

.brand {
    font-size: 27px;
    font-weight: bold;
    padding: 10px;
    margin-bottom: 40px;
}

.brand span {
    color: #60a5fa;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 17px;
    margin-bottom: 9px;
    border-radius: 8px;
    transition: .2s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2563eb;
}

/* MAIN */

.main {
    margin-left: 280px;
    padding: 30px;
}

/* HEADER */

.header {
    background: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 25px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.header h2 {
    font-size: 27px;
    margin-bottom: 10px;
}

.header p {
    color: #64748b;
    line-height: 1.5;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.school-icon {
    font-size: 42px;
    background: #eff6ff;
    padding: 15px;
    border-radius: 15px;
}

.institution-badge {
    background: #dbeafe;
    color: #1d4ed8;
    padding: 12px 18px;
    border-radius: 9px;
    font-weight: bold;
}

.header-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.header-actions a {
    background: #17365d;
    color: white;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
}

/* STATISTIK */

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
}

.card-icon {
    font-size: 35px;
    margin-bottom: 18px;
}

.card h3 {
    font-size: 16px;
    color: #64748b;
    margin-bottom: 15px;
}

.number {
    font-size: 38px;
    font-weight: bold;
    color: #17365d;
}

/* WELCOME */

.welcome {
    margin-top: 28px;
    padding: 40px;
    background: #17365d;
    color: white;
    border-radius: 15px;
}

.welcome h2 {
    font-size: 27px;
    margin-bottom: 15px;
}

.welcome p {
    color: #dbeafe;
    line-height: 1.8;
}

/* MENU */

.section {
    margin-top: 30px;
}

.section h3 {
    margin-bottom: 18px;
    font-size: 21px;
}

.quick-menu {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.quick-menu a {
    display: block;
    background: white;
    padding: 25px;
    border-radius: 12px;
    color: #17365d;
    text-decoration: none;
    font-weight: bold;
    border: 1px solid #e2e8f0;
    transition: .2s;
}

.quick-menu a:hover {
    border-color: #2563eb;
    transform: translateY(-3px);
}

.quick-menu span {
    display: block;
    font-size: 28px;
    margin-bottom: 15px;
}

/* RESPONSIVE */

@media(max-width: 1000px) {

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .cards,
    .quick-menu {
        grid-template-columns: 1fr;
    }

}

@media(max-width: 600px) {

    .header {
        padding: 20px;
    }

    .header-right {
        width: 100%;
    }

    .welcome {
        padding: 25px;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="brand">
        EDU<span>MANAGE</span>
    </div>

    <a href="<?= dashboardUrl('dashboard') ?>" class="active">
        🏠 Dashboard
    </a>

    <a href="<?= dashboardUrl('students') ?>">
        🎓 Data <?= dashboardEscape($studentLabel) ?>
    </a>

    <a href="<?= dashboardUrl('teachers') ?>">
        👨‍🏫 Data <?= dashboardEscape($teacherLabel) ?>
    </a>

    <a href="<?= dashboardUrl('classes') ?>">
        🏫 Data Kelas
    </a>

    <a href="<?= dashboardUrl('academics') ?>">
        📚 Akademik
    </a>

    <a href="<?= dashboardUrl('finance') ?>">
        💰 Keuangan
    </a>

    <a href="<?= dashboardUrl('reports') ?>">
        📊 Laporan
    </a>

    <a href="<?= dashboardUrl('logout') ?>">
        🚪 Logout
    </a>

</aside>

<!-- MAIN CONTENT -->

<main class="main">

    <!-- HEADER -->

    <div class="header">

        <div>

            <h2>Dashboard</h2>

            <p>
                Selamat datang di sistem EDUMANAGE
            </p>

            <p>
                <?= dashboardEscape($institutionName) ?>
            </p>

        </div>

        <div class="header-right">

            <div class="school-icon">
                🏫
            </div>

            <div>

                <div class="institution-badge">
                    <?= dashboardEscape($institutionType) ?>
                </div>

                <div class="header-actions">

                    <a href="<?= dashboardUrl('institution/edit') ?>">
                        ✏️ Edit Sekolah
                    </a>

                    <a href="<?= dashboardUrl('institution/photo') ?>">
                        📷 Edit Foto
                    </a>

                    <a href="<?= dashboardUrl('account') ?>">
                        ⚙️ Akun
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- STATISTIK -->

    <div class="cards">

        <div class="card">

            <div class="card-icon">🎓</div>

            <h3>
                Total <?= dashboardEscape($studentLabel) ?>
            </h3>

            <div class="number">
                <?= $totalStudents ?>
            </div>

        </div>

        <div class="card">

            <div class="card-icon">👨‍🏫</div>

            <h3>
                Total <?= dashboardEscape($teacherLabel) ?>
            </h3>

            <div class="number">
                <?= $totalTeachers ?>
            </div>

        </div>

        <div class="card">

            <div class="card-icon">🏫</div>

            <h3>Total Kelas</h3>

            <div class="number">
                <?= $totalClasses ?>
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

            <a href="<?= dashboardUrl('students') ?>">
                <span>🎓</span>
                Data <?= dashboardEscape($studentLabel) ?>
            </a>

            <a href="<?= dashboardUrl('teachers') ?>">
                <span>👨‍🏫</span>
                Data <?= dashboardEscape($teacherLabel) ?>
            </a>

            <a href="<?= dashboardUrl('classes') ?>">
                <span>🏫</span>
                Manajemen Kelas
            </a>

            <a href="<?= dashboardUrl('academics') ?>">
                <span>📚</span>
                Akademik
            </a>

            <a href="<?= dashboardUrl('finance') ?>">
                <span>💰</span>
                Keuangan
            </a>

            <a href="<?= dashboardUrl('reports') ?>">
                <span>📊</span>
                Laporan
            </a>

        </div>

    </div>

</main>

</body>
</html>
