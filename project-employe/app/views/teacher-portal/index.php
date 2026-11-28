<?php
function portalTeacherEscape($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
$user=$user??[]; $subjects=$subjects??[]; $classes=$classes??[]; $classStudents=$classStudents??[];
$attendanceSummary=$attendanceSummary??[]; $recentAttendance=$recentAttendance??[];
$teacherAttendanceHistory=$teacherAttendanceHistory??[]; $todayTeacherAttendance=$todayTeacherAttendance??null;
$csrfToken=$csrfToken??''; $flash=$flash??null; $name=$user['name']??'Guru';
$initial=strtoupper(substr($name,0,1)); $baseUrl=rtrim(dirname($_SERVER['SCRIPT_NAME']),'/\\');
$today=date('Y-m-d'); $in=$todayTeacherAttendance && !empty($todayTeacherAttendance['check_in']);
$out=$todayTeacherAttendance && !empty($todayTeacherAttendance['check_out']);
$totalAttendance=array_sum(array_map(fn($x)=>(int)$x['total'],$attendanceSummary));
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Portal Guru | EDUMANAGE</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f6fc;font-family:Arial,sans-serif;color:#20324c}.layout{display:flex;min-height:100vh}
.sidebar{width:255px;background:#142d50;color:#fff;padding:25px 17px;flex-shrink:0}.brand{font-size:24px;font-weight:900;padding:8px 12px 30px;letter-spacing:.5px}.brand span{color:#45dbc2}
.menu-label{font-size:11px;color:#91a9c7;margin:18px 12px 10px;text-transform:uppercase;letter-spacing:1px}.nav{display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:10px;color:#dbeafe;text-decoration:none;margin-bottom:6px;font-size:14px}.nav:hover,.nav.active{background:#28558b;color:white}.nav-icon{width:25px;font-size:19px;text-align:center}
.sidebar-bottom{margin-top:35px;border-top:1px solid #34506e;padding-top:18px}.logout{color:#fecaca}.main{flex:1;min-width:0;padding:28px 32px}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px}.topbar h2{font-size:21px;margin:0}.profile{display:flex;align-items:center;gap:12px}.avatar{width:45px;height:45px;background:#d7f5ef;color:#087f70;border-radius:50%;display:grid;place-items:center;font-weight:bold;font-size:19px}.profile small{display:block;color:#8190a6;margin-top:4px}
.hero{background:linear-gradient(115deg,#1762a8,#12a99b);padding:30px;border-radius:20px;color:white;display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:23px;box-shadow:0 12px 28px #1762a826}.hero h1{font-size:27px;margin:0 0 10px}.hero p{margin:0;color:#e0f7fa;line-height:1.7}.hero-art{font-size:75px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:22px}.stat,.panel{background:#fff;border-radius:16px;padding:21px;box-shadow:0 5px 20px #1e3a5f0a}.stat-top{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:#64748b}.stat-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:12px;font-size:20px;background:#eaf2ff}.stat strong{display:block;font-size:28px;margin:14px 0 5px;color:#17365d}.stat small{color:#8190a6;font-size:12px}
.grid{display:grid;grid-template-columns:1.15fr .85fr;gap:18px;margin-bottom:20px}.panel{margin-bottom:20px}.panel h3{font-size:17px;margin:0 0 17px}.item{padding:13px 0;border-bottom:1px solid #edf1f6;display:flex;justify-content:space-between;align-items:center;gap:12px}.item:last-child{border-bottom:0}.item strong{font-size:13px}.item small{display:block;color:#8290a5;margin-top:5px;font-size:12px}
.tag,.status{background:#e8f7f4;color:#087f70;border-radius:20px;padding:6px 10px;font-size:11px;white-space:nowrap}.empty{padding:23px 12px;text-align:center;color:#8795a8;background:#f8fafc;border-radius:12px;font-size:13px;line-height:1.7}
table{width:100%;border-collapse:collapse;min-width:600px}th,td{text-align:left;padding:12px;border-bottom:1px solid #edf1f6;font-size:13px}th{background:#f3f7fc;color:#52647c}.table-wrap{overflow-x:auto}
.btn{border:0;border-radius:9px;padding:11px 15px;font-weight:700;cursor:pointer;display:inline-block;font-size:13px}.green{background:#0d9488;color:white}.blue{background:#1762a8;color:white}.disabled{background:#cbd5e1;color:#64748b;cursor:not-allowed}
.actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:15px}.flash{padding:13px 16px;border-radius:10px;margin-bottom:18px;font-size:14px}.success{background:#dcfce7;color:#166534}.error{background:#fee2e2;color:#991b1b}
.form-row{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:15px}.field{flex:1;min-width:180px}.field label{display:block;font-size:12px;font-weight:bold;margin-bottom:7px;color:#52647c}input,select{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;background:white;color:#20324c}
.note{background:#fff7e8;border:1px solid #fce5b9;color:#8a5a12;padding:15px;border-radius:12px;font-size:13px;line-height:1.6}
@media(max-width:1050px){.stats{grid-template-columns:repeat(2,1fr)}}@media(max-width:850px){.sidebar{width:215px}.main{padding:22px}.grid{grid-template-columns:1fr}}
@media(max-width:650px){.layout{display:block}.sidebar{width:100%;padding:13px}.brand{padding:7px 10px 13px}.menu-label,.sidebar-bottom{display:none}.sidebar nav{display:flex;overflow-x:auto}.nav{white-space:nowrap;margin:0 3px;padding:10px}.main{padding:16px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.hero{padding:22px}.hero h1{font-size:21px}.hero-art{font-size:42px}}
</style></head><body><div class="layout">
<aside class="sidebar"><div class="brand">EDU<span>MANAGE</span></div><div class="menu-label">Ruang Kerja Guru</div><nav>
<a class="nav active" href="#dashboard"><span class="nav-icon">⌂</span>Dashboard</a><a class="nav" href="#subjects"><span class="nav-icon">📚</span>Mata Pelajaran</a><a class="nav" href="#classes"><span class="nav-icon">🏫</span>Kelas Wali</a><a class="nav" href="#students"><span class="nav-icon">👨‍🎓</span>Data Siswa</a><a class="nav" href="#attendance"><span class="nav-icon">📋</span>Absensi</a><a class="nav" href="#history"><span class="nav-icon">🗓</span>Riwayat</a><a class="nav" href="#profile"><span class="nav-icon">👤</span>Profil Saya</a></nav>
<div class="sidebar-bottom"><a class="nav logout" href="<?= $baseUrl ?>/index.php?route=logout"><span class="nav-icon">↪</span>Keluar</a></div></aside>
<main class="main" id="dashboard">
<div class="topbar"><h2>Dashboard Guru</h2><div class="profile"><div class="avatar"><?= portalTeacherEscape($initial) ?></div><div><strong><?= portalTeacherEscape($name) ?></strong><small><?= portalTeacherEscape($user['position']??'Guru') ?></small></div></div></div>
<?php if($flash): ?><div class="flash <?= ($flash['type']??'')==='error'?'error':'success' ?>"><?= portalTeacherEscape($flash['message']??'') ?></div><?php endif; ?>
<section class="hero"><div><h1>Selamat Datang, <?= portalTeacherEscape($name) ?>! 👋</h1><p><?= portalTeacherEscape($user['institution_name']??'EDUMANAGE') ?><br>Mari kelola aktivitas pembelajaran dengan lebih mudah.</p></div><div class="hero-art">👩‍🏫 📚</div></section>
<section class="stats">
<div class="stat"><div class="stat-top">Mata Pelajaran <span class="stat-icon">📚</span></div><strong><?= count($subjects) ?></strong><small>Mata pelajaran diampu</small></div>
<div class="stat"><div class="stat-top">Kelas Wali <span class="stat-icon">🏫</span></div><strong><?= count($classes) ?></strong><small>Kelas tanggung jawab</small></div>
<div class="stat"><div class="stat-top">Jumlah Siswa <span class="stat-icon">👨‍🎓</span></div><strong><?= (int)($totalStudents??0) ?></strong><small>Siswa pada kelas wali</small></div>
<div class="stat"><div class="stat-top">Absensi Siswa <span class="stat-icon">📋</span></div><strong><?= (int)$totalAttendance ?></strong><small>Catatan bulan ini</small></div></section>

<section class="panel" id="attendance"><h3>🕘 Absensi Kehadiran Guru</h3><p style="font-size:13px;color:#718096">Tanggal <?= date('d-m-Y') ?> · Waktu dicatat otomatis.</p>
<div class="item"><div><strong>Check-in</strong><small><?= $in?portalTeacherEscape(date('H:i:s',strtotime($todayTeacherAttendance['check_in']))):'Belum tercatat' ?></small></div><span class="status"><?= $in?'Sudah masuk':'Belum masuk' ?></span></div>
<div class="item"><div><strong>Check-out</strong><small><?= $out?portalTeacherEscape(date('H:i:s',strtotime($todayTeacherAttendance['check_out']))):'Belum tercatat' ?></small></div><span class="status"><?= $out?'Sudah pulang':'Belum pulang' ?></span></div>
<div class="actions"><form method="post" action="index.php?route=teacher-portal/check-in"><input type="hidden" name="csrf_token" value="<?= portalTeacherEscape($csrfToken) ?>"><button class="btn <?= $in?'disabled':'green' ?>" <?= $in?'disabled':'' ?>>✓ Check-in</button></form>
<form method="post" action="index.php?route=teacher-portal/check-out"><input type="hidden" name="csrf_token" value="<?= portalTeacherEscape($csrfToken) ?>"><button class="btn <?= (!$in||$out)?'disabled':'blue' ?>" <?= (!$in||$out)?'disabled':'' ?>>↗ Check-out</button></form></div></section>

<div class="grid"><section class="panel" id="subjects"><h3>📚 Mata Pelajaran yang Diampu</h3><?php if($subjects):foreach($subjects as $s): ?><div class="item"><div><strong><?= portalTeacherEscape($s['subject_name']) ?></strong><small>Kode: <?= portalTeacherEscape($s['subject_code']) ?></small></div><span class="tag">Pengampu</span></div><?php endforeach;else: ?><div class="empty">Belum ada mata pelajaran yang ditugaskan.</div><?php endif; ?></section>
<section class="panel" id="classes"><h3>🏫 Kelas Wali Saya</h3><?php if($classes):foreach($classes as $c): ?><div class="item"><div><strong><?= portalTeacherEscape($c['class_name']) ?></strong><small><?= portalTeacherEscape($c['level']) ?> · <?= portalTeacherEscape($c['academic_year']) ?></small></div><span class="tag"><?= (int)$c['capacity'] ?> Kapasitas</span></div><?php endforeach;else: ?><div class="empty">Belum ada kelas wali yang ditetapkan.</div><?php endif; ?></section></div>

<section class="panel" id="students"><h3>📝 Isi Absensi Siswa</h3><?php if($classes && $classStudents): ?>
<form method="post" action="index.php?route=teacher-portal/attendance/store"><input type="hidden" name="csrf_token" value="<?= portalTeacherEscape($csrfToken) ?>">
<div class="form-row"><div class="field"><label>Kelas</label><select name="class_id" id="attendanceClass" required><?php foreach($classes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= portalTeacherEscape($c['class_name']) ?> — <?= portalTeacherEscape($c['level']) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Tanggal</label><input type="date" name="attendance_date" value="<?= $today ?>" max="<?= $today ?>" required></div></div>
<div class="table-wrap"><table><thead><tr><th>No.</th><th>Nama Siswa</th><th>NIS</th><th>Status</th><th>Keterangan</th></tr></thead><tbody>
<?php foreach($classStudents as $i=>$s): ?><tr data-class-id="<?= (int)$s['class_id'] ?>"><td><?= $i+1 ?></td><td><?= portalTeacherEscape($s['name']) ?><small><?= portalTeacherEscape($s['class_name']) ?></small></td><td><?= portalTeacherEscape($s['nim']) ?></td>
<td><select name="status[<?= (int)$s['id'] ?>]"><option value="HADIR">Hadir</option><option value="IZIN">Izin</option><option value="SAKIT">Sakit</option><option value="ALPA">Alpa</option></select></td><td><input name="note[<?= (int)$s['id'] ?>]" placeholder="Opsional"></td></tr><?php endforeach; ?>
</tbody></table></div><p style="font-size:12px;color:#718096">Daftar siswa ditampilkan berdasarkan kelas wali. Sistem hanya menyimpan siswa yang benar-benar terdaftar di kelas tersebut.</p><button class="btn blue" type="submit">Simpan Absensi Siswa</button></form>
<?php else: ?><div class="empty">Belum ada kelas wali atau siswa yang terhubung. Admin perlu menetapkan wali kelas dan memasukkan siswa ke kelas.</div><?php endif; ?></section>

<section class="panel" id="history"><h3>🗓 Riwayat Absensi Guru</h3><?php if($teacherAttendanceHistory): ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead><tbody><?php foreach($teacherAttendanceHistory as $r): ?><tr><td><?= portalTeacherEscape($r['attendance_date']) ?></td><td><?= $r['check_in']?portalTeacherEscape(date('H:i',strtotime($r['check_in']))):'-' ?></td><td><?= $r['check_out']?portalTeacherEscape(date('H:i',strtotime($r['check_out']))):'-' ?></td><td><?= portalTeacherEscape($r['status']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="empty">Belum ada riwayat absensi guru.</div><?php endif; ?></section>

<section class="panel"><h3>📊 Rekap Kehadiran Siswa Bulan Ini</h3><?php if($attendanceSummary): ?><div class="stats"><?php foreach($attendanceSummary as $a): ?><div class="stat"><strong><?= (int)$a['total'] ?></strong><small><?= portalTeacherEscape($a['status']) ?></small></div><?php endforeach; ?></div><?php else: ?><div class="empty">Belum ada catatan kehadiran bulan ini.</div><?php endif; ?></section>
<section class="panel"><h3>📝 Riwayat Absensi Siswa</h3><?php if($recentAttendance):foreach($recentAttendance as $a): ?><div class="item"><div><strong><?= portalTeacherEscape($a['student_name']) ?></strong><small><?= portalTeacherEscape($a['class_name']) ?> · <?= portalTeacherEscape($a['attendance_date']) ?></small></div><span class="status"><?= portalTeacherEscape($a['status']) ?></span></div><?php endforeach;else: ?><div class="empty">Belum ada riwayat absensi siswa.</div><?php endif; ?></section>
<section class="panel" id="profile"><h3>👤 Profil Guru</h3><div class="item"><strong>Nama</strong><span><?= portalTeacherEscape($name) ?></span></div><div class="item"><strong>Nomor Pegawai</strong><span><?= portalTeacherEscape($user['employee_number']??'-') ?></span></div><div class="item"><strong>Jabatan</strong><span><?= portalTeacherEscape($user['position']??'-') ?></span></div><div class="item"><strong>Email</strong><span><?= portalTeacherEscape($user['email']??'-') ?></span></div></section>
<div class="note"><strong>Catatan:</strong> Absensi guru tersimpan terpisah dari absensi siswa. Pengisian absensi siswa saat ini dibatasi pada kelas yang ditetapkan sebagai kelas wali guru.</div>
</main></div>
<script>
(function(){
 const picker=document.getElementById('attendanceClass');
 if(!picker) return;
 const rows=document.querySelectorAll('.table-wrap tbody tr[data-class-id]');
 function filterRows(){ rows.forEach(row=>{ row.style.display=(row.dataset.classId===picker.value)?'':'none'; }); }
 picker.addEventListener('change',filterRows); filterRows();
})();
</script>
</body></html>
