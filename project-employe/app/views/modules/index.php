
<?php

function moduleEscape($value) {
    if (is_array($value)) {
        $value = '';
    }

    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$pageTitle = $title ?? 'Modul EDUMANAGE';
$pageIcon = $icon ?? '📚';
$pageDescription = $description ?? 'Manajemen Pendidikan';

// Mendukung data institusi berbentuk array maupun teks
if (is_array($institution ?? null)) {
    $institutionName = $institution['institution_name']
        ?? 'Institusi Pendidikan';
} else {
    $institutionName = $institution ?? 'Institusi Pendidikan';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= moduleEscape($pageTitle) ?> - EDUMANAGE</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #17365d;
}

.container {
    margin: 35px;
    background: white;
    padding: 35px;
    border-radius: 15px;
    min-height: 400px;
    box-shadow: 0 3px 15px rgba(0,0,0,.04);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 25px;
}

.icon {
    font-size: 50px;
    background: #eff6ff;
    padding: 18px;
    border-radius: 15px;
}

h1 {
    margin-bottom: 12px;
}

p {
    color: #64748b;
    line-height: 1.7;
}

.info {
    background: #eff6ff;
    padding: 25px;
    border-radius: 10px;
    margin-top: 25px;
}

.back {
    display: inline-block;
    padding: 13px 22px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    margin-top: 25px;
}

.back:hover {
    background: #17365d;
}

</style>

</head>

<body>

<div class="container">

    <div class="header">

        <div>

            <h1><?= moduleEscape($pageTitle) ?></h1>

            <p>Sistem Manajemen Pendidikan EDUMANAGE</p>

            <p><?= moduleEscape($institutionName) ?></p>

        </div>

        <div class="icon">
            <?= moduleEscape($pageIcon) ?>
        </div>

    </div>

    <div class="info">

        <h2><?= moduleEscape($pageTitle) ?></h2>

        <p>
            <?= moduleEscape($pageDescription) ?>
        </p>

        <p>
            <strong>Institusi:</strong>
            <?= moduleEscape($institutionName) ?>
        </p>

        <p>
            Modul berhasil dibuka. Fitur pengelolaan data
            akan dikembangkan pada tahap berikutnya.
        </p>

    </div>

    <a class="back" href="index.php?route=dashboard">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
