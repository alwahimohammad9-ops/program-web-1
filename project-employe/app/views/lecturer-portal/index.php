
<?php
function portalLecturerEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$user = $user ?? [];
$subjects = $subjects ?? [];
$classes = $classes ?? [];
$classStudents = $classStudents ?? [];
$attendanceSummary = $attendanceSummary ?? [];
$recentAttendance = $recentAttendance ?? [];

$name = $user['name'] ?? 'Dosen';
$initial = strtoupper(substr($name, 0, 1));
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$totalAttendance = array_sum(array_map(
    fn($item) => (int)$item['total'],
    $attendanceSummary
));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portal Dosen | EDUMANAGE</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f4f5fb;font-family:Arial,sans-serif;color:#242746}
.layout{display:flex;min-height:100vh}
.sidebar{width:255px;background:#171c3b;color:white;padding:25px 17px;flex-shrink:0}
.brand{font-size:24px;font-weight:900;padding:8px 12px 30px;letter-spacing:.5px}
.brand span{color:#a5b4fc}
.menu-label{font-size:11px;color:#9ca9c9;margin:18px 12px 10px;text-transform:uppercase;letter-spacing:1px}
.nav{display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:10px;color:#dce2fa;text-decoration:none;margin-bottom:6px;font-size:14px}
.nav:hover,.nav.active{background:#343b70;color:white}
.nav-icon{width:25px;font-size:19px;text-align:center}
.sidebar-bottom{margin-top:35px;border-top:1px solid #3b4164;padding-top:18px}
.logout{color:#fecaca}
.main{flex:1;min-width:0;padding:28px 32px}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px}
.topbar h2{font-size:21px;margin:0}
.profile{display:flex;align-items:center;gap:12px}
.avatar{width:45px;height:45px;background:#e8e9ff;color:#5145ad;border-radius:50%;display:grid;place-items:center;font-weight:bold;font-size:19px}
.profile small{display:block;color:#8790a8;margin-top:4px}
.hero{background:linear-gradient(115deg,#252b61,#6657c9);padding:32px;border-radius:20px;color:white;display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:23px;box-shadow:0 12px 30px #343b7026}
.hero h1{font-size:27px;margin:0 0 10px}
.hero p{margin:0;color:#e2e3ff;line-height:1.7}
.hero-art{font-size:75px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:22px}
.stat,.panel{background:white;border-radius:16px;padding:21px;box-shadow:0 5px 20px #1e2a500a}
.stat-top{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:#777b96}
.stat-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:12px;font-size:20px;background:#f0efff}
.stat strong{display:block;font-size:28px;margin:14px 0 5px;color:#292c58}
.stat small{color:#8790a8;font-size:12px}
.content-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:18px;margin-bottom:20px}
.panel h3{font-size:17px;margin:0 0 17px}
.item{padding:13px 0;border-bottom:1px solid #edf0f7;display:flex;justify-content:space-between;align-items:center;gap:12px}
.item:last-child{border-bottom:0}
.item strong{font-size:13px}
.item small{display:block;color:#8790a8;margin-top:5px;font-size:12px}
.tag{background:#eeedff;color:#5548b5;padding:6px 10px;border-radius:20px;font-size:11px;white-space:nowrap}
.empty{padding:23px 12px;text-align:center;color:#8790a8;background:#f8f8fc;border-radius:12px;font-size:13px;line-height:1.7}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:550px}
th,td{text-align:left;padding:13px 12px;border-bottom:1px solid #edf0f7;font-size:13px}
th{background:#f4f3ff;color:#5b5d80}
.status{display:inline-block;background:#eeedff;color:#5548b5;border-radius:20px;padding:5px 9px;font-size:11px}
.attendance-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.attendance-card{background:#f7f6ff;padding:15px;border-radius:12px;text-align:center}
.attendance-card strong{font-size:23px;display:block;color:#292c58}
.attendance-card small{color:#777b96;font-size:12px}
.note{margin-top:18px;background:#f0efff;border:1px solid #dfddff;color:#5046a1;padding:15px;border-radius:12px;font-size:13px;line-height:1.6}
@media(max-width:1050px){.stats{grid-template-columns:repeat(2,1fr)}}
@media(max-width:850px){.sidebar{width:215px}.main{padding:22px}.content-grid{grid-template-columns:1fr}}
@media(max-width:650px){
.layout{display:block}.sidebar{width:100%;padding:13px}
.brand{padding:7px 10px 13px}.menu-label,.sidebar-bottom{display:none}
.sidebar nav{display:flex;overflow-x:auto}.nav{white-space:nowrap;margin:0 3px;padding:10px}
.main{padding:16px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}
.hero{padding:22px}.hero h1{font-size:21px}.hero-art{font-size:42px}
.topbar h2{font-size:17px}.profile{font-size:12px}
.attendance-grid{grid-template-columns:repeat(2,1fr)}
}
</style>
</head>
<body>

<div class="layout">

<aside class="sidebar">
    <div class="brand">EDU<span>MANAGE</span></div>
    <div class="menu-label">Academic Workspace</div>

    <nav>
        <a class="nav active" href="#dashboard"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav" href="#subjects"><span class="nav-icon">📚</span>Mata Kuliah</a>
        <a class="nav" href="#classes"><span class="nav-icon">🏛️</span>Kelas Wali</a>
        <a class="nav" href="#students"><span class="nav-icon">🎓</span>Data Mahasiswa</a>
        <a class="nav" href="#attendance"><span class="nav-icon">📋</span>Presensi</a>
        <a class="nav" href="#schedule"><span class="nav-icon">📅</span>Jadwal Kuliah</a>
        <a class="nav" href="#profile"><span class="nav-icon">👤</span>Profil Saya</a>
    </nav>

    <div class="sidebar-bottom">
        <a class="nav logout" href="<?= $baseUrl ?>/index.php?route=logout">
            <span class="nav-icon">↪</span>Keluar
        </a>
    </div>
</aside>

<main class="main" id="dashboard">

    <div class="topbar">
        <h2>Academic Workspace</h2>
        <div class="profile">
            <div class="avatar"><?= portalLecturerEscape($initial) ?></div>
            <div>
                <strong><?= portalLecturerEscape($name) ?></strong>
                <small><?= portalLecturerEscape($user['position'] ?? 'Dosen') ?></small>
            </div>
        </div>
    </div>

    <section class="hero">
        <div>
            <h1>Selamat Datang, <?= portalLecturerEscape($name) ?>! 👋</h1>
            <p><?= portalLecturerEscape($user['institution_name'] ?? 'Perguruan Tinggi') ?><br>
            Selamat beraktivitas di ruang akademik digital EDUMANAGE.</p>
        </div>
        <div class="hero-art">🎓 📖</div>
    </section>

    <section class="stats">
        <div class="stat">
            <div class="stat-top">Mata Kuliah <span class="stat-icon">📚</span></div>
            <strong><?= (int)($totalSubjects ?? 0) ?></strong>
            <small>Mata kuliah yang diampu</small>
        </div>
        <div class="stat">
            <div class="stat-top">Kelas Wali <span class="stat-icon">🏛️</span></div>
            <strong><?= (int)($totalClasses ?? 0) ?></strong>
            <small>Kelas tanggung jawab</small>
        </div>
        <div class="stat">
            <div class="stat-top">Mahasiswa <span class="stat-icon">🎓</span></div>
            <strong><?= (int)($totalStudents ?? 0) ?></strong>
            <small>Mahasiswa dalam kelas wali</small>
        </div>
        <div class="stat">
            <div class="stat-top">Catatan Presensi <span class="stat-icon">📋</span></div>
            <strong><?= $totalAttendance ?></strong>
            <small>Catatan bulan ini</small>
        </div>
    </section>

    <section class="content-grid">
        <div class="panel" id="subjects">
            <h3>📚 Mata Kuliah yang Diampu</h3>
            <?php if ($subjects): ?>
                <?php foreach ($subjects as $subject): ?>
                    <div class="item">
                        <div>
                            <strong><?= portalLecturerEscape($subject['subject_name']) ?></strong>
                            <small>Kode: <?= portalLecturerEscape($subject['subject_code']) ?></small>
                        </div>
                        <span class="tag">Pengampu</span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty">Belum ada mata kuliah yang ditugaskan kepada akun Anda.</div>
            <?php endif; ?>
        </div>

        <div class="panel" id="classes">
            <h3>🏛️ Kelas Wali</h3>
            <?php if ($classes): ?>
                <?php foreach ($classes as $class): ?>
                    <div class="item">
                        <div>
                            <strong><?= portalLecturerEscape($class['class_name']) ?></strong>
                            <small><?= portalLecturerEscape($class['level']) ?> · <?= portalLecturerEscape($class['academic_year']) ?></small>
                        </div>
                        <span class="tag"><?= (int)$class['capacity'] ?> Kapasitas</span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty">Belum ada kelas wali yang ditetapkan untuk akun ini.</div>
            <?php endif; ?>
        </div>
    </section>

    <section class="panel" id="students" style="margin-bottom:20px">
        <h3>🎓 Daftar Mahasiswa Kelas Wali</h3>
        <?php if ($classStudents): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>No.</th><th>Nama Mahasiswa</th><th>NIM</th><th>Kelas</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($classStudents as $i => $student): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= portalLecturerEscape($student['name']) ?></strong></td>
                            <td><?= portalLecturerEscape($student['nim']) ?></td>
                            <td><?= portalLecturerEscape($student['class_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">Belum ada mahasiswa pada kelas wali yang ditetapkan.</div>
        <?php endif; ?>
    </section>

    <section class="panel" id="attendance" style="margin-bottom:20px">
        <h3>📊 Rekap Presensi Bulan Ini</h3>
        <?php if ($attendanceSummary): ?>
            <div class="attendance-grid">
                <?php foreach ($attendanceSummary as $attendance): ?>
                    <div class="attendance-card">
                        <strong><?= (int)$attendance['total'] ?></strong>
                        <small><?= portalLecturerEscape(ucfirst($attendance['status'])) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">Belum ada catatan presensi pada bulan ini.</div>
        <?php endif; ?>
    </section>

    <section class="panel" style="margin-bottom:20px">
        <h3>📝 Riwayat Presensi Terbaru</h3>
        <?php if ($recentAttendance): ?>
            <?php foreach ($recentAttendance as $attendance): ?>
                <div class="item">
                    <div>
                        <strong><?= portalLecturerEscape($attendance['student_name']) ?></strong>
                        <small><?= portalLecturerEscape($attendance['class_name']) ?> · <?= portalLecturerEscape($attendance['attendance_date']) ?></small>
                    </div>
                    <span class="status"><?= portalLecturerEscape(ucfirst($attendance['status'])) ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty">Belum ada riwayat presensi.</div>
        <?php endif; ?>
    </section>

    <section class="panel" id="schedule" style="margin-bottom:20px">
        <h3>📅 Jadwal Perkuliahan</h3>
        <div class="empty">
            Jadwal kuliah belum tersedia karena modul jadwal perkuliahan belum dihubungkan.
        </div>
    </section>

    <section class="panel" id="profile">
        <h3>👤 Profil Dosen</h3>
        <div class="item"><strong>Nama</strong><span><?= portalLecturerEscape($name) ?></span></div>
        <div class="item"><strong>NIDN / Nomor Pegawai</strong><span><?= portalLecturerEscape($user['employee_number'] ?? '-') ?></span></div>
        <div class="item"><strong>Jabatan</strong><span><?= portalLecturerEscape($user['position'] ?? '-') ?></span></div>
        <div class="item"><strong>Email</strong><span><?= portalLecturerEscape($user['email'] ?? '-') ?></span></div>
        <div class="item"><strong>Perguruan Tinggi</strong><span><?= portalLecturerEscape($user['institution_name'] ?? '-') ?></span></div>
    </section>

    <div class="note">
        <strong>Informasi:</strong> Data mahasiswa pada halaman ini merupakan mahasiswa yang terdaftar pada kelas wali dosen. Daftar peserta setiap mata kuliah memerlukan relasi kelas dan mata kuliah tersendiri.
    </div>

</main>
</div>
</body>
</html>
