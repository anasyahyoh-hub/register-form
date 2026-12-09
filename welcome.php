<?php
session_start();

if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$user = $_SESSION['registration'];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | ลงทะเบียนสำเร็จ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>

<body>
    <main class="page">
        <section class="form-card welcome-card">
            <div class="success-mark">✓</div>
            <p class="eyebrow">REGISTRATION COMPLETE</p>
            <h1>ยินดีต้อนรับ, <?= e($user['fullname']) ?>!</h1>
            <p class="intro">การลงทะเบียนเสร็จสมบูรณ์ นี่คือรายละเอียดข้อมูลของคุณ</p>

            <div class="profile">
                <img src="<?= e($user['picture']) ?>" alt="Profile picture">
            </div>

            <dl class="details">
                <div>
                    <dt>ชื่อ - นามสกุล</dt>
                    <dd><?= e($user['fullname']) ?></dd>
                </div>
                <div>
                    <dt>วันเดือนปีเกิด</dt>
                    <dd><?= e($user['birth_date']) ?></dd>
                </div>
                <div>
                    <dt>เบอร์โทรศัพท์</dt>
                    <dd><?= e($user['phone']) ?></dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd><?= e($user['email']) ?></dd>
                </div>
            </dl>

            <a class="btn btn-primary back-link" href="register.php">กลับไปหน้าลงทะเบียน</a>
        </section>
    </main>
</body>

</html>