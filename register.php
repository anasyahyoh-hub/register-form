<?php
session_start();

$errors = [];
$fullname = '';
$birthDate = '';
$phone = '';
$email = '';
$minBirthDate = (new DateTime('today'))->modify('-70 years')->format('Y-m-d');
$maxBirthDate = (new DateTime('today'))->modify('-11 years')->format('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $birthDate = trim($_POST['birth_date'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // 1. ตรวจสอบชื่อ - นามสกุล (ตัวอักษรไทย/อังกฤษ และเว้นวรรคเท่านั้น)
    if ($fullname === '' || !preg_match('/^[\p{L}\p{M} ]+$/u', $fullname)) {
        $errors[] = 'ชื่อ - นามสกุล ต้องประกอบด้วยตัวอักษรเท่านั้น';
    }

    // 2. ตรวจสอบวันเดือนปีเกิด (อายุมากกว่า 10 ปี แต่ไม่เกิน 70 ปี)
    $birth = DateTime::createFromFormat('Y-m-d', $birthDate);
    $today = new DateTime('today');
    if (!$birth || $birth->format('Y-m-d') !== $birthDate || $birth > $today) {
        $errors[] = 'วันเดือนปีเกิดไม่ถูกต้อง';
    } else {
        $age = $birth->diff($today)->y;
        if ($age <= 10 || $age > 70) {
            $errors[] = 'อายุต้องมากกว่า 10 ปี แต่ไม่เกิน 70 ปี';
        }
    }

    // 3. ตรวจสอบ Password
    if (
        strlen($password) < 8 ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[*#%_\-]/', $password)
    ) {
        $errors[] = 'Password ต้องยาวอย่างน้อย 8 ตัว และมีตัวพิมพ์เล็ก พิมพ์ใหญ่ ตัวเลข และอักขระพิเศษ (*, -, #, %) อย่างน้อย 1 ตัว';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Password ทั้ง 2 ครั้งจะต้องเหมือนกัน';
    }

    // 4. ตรวจสอบเบอร์โทรศัพท์ไทย (10 หลัก ขึ้นต้นด้วย 0)
    if (!preg_match('/^0[0-9]{9}$/', $phone)) {
        $errors[] = 'เบอร์โทรศัพท์ต้องเป็นตัวเลข 10 หลัก และขึ้นต้นด้วย 0';
    }

    // 5. ตรวจสอบ Email สถานศึกษาในประเทศไทย (.ac.th)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with(strtolower($email), '.ac.th')) {
        $errors[] = 'Email ต้องเป็นอีเมลของสถานศึกษาในประเทศไทย (.ac.th)';
    }

    // 6. ตรวจสอบรูปภาพ (เป็นไฟล์รูป และขนาดไม่เกิน 5 MB)
    $file = $_FILES['picture'] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'กรุณาอัปโหลดไฟล์รูปภาพ';
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $errors[] = 'ขนาดไฟล์รูปต้องไม่เกิน 5 MB';
    } elseif (@getimagesize($file['tmp_name']) === false) {
        $errors[] = 'ไฟล์ที่อัปโหลดต้องเป็นไฟล์รูปภาพเท่านั้น';
    }

    // หากข้อมูลถูกต้องทั้งหมด ให้บันทึกรูปและเปลี่ยนหน้าไป welcome.php
    if (empty($errors)) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileName = uniqid('img_', true) . '.' . $ext;
        $targetPath = $uploadDir . '/' . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $_SESSION['registration'] = [
                'fullname' => $fullname,
                'birth_date' => $birthDate,
                'phone' => $phone,
                'email' => $email,
                'picture' => 'uploads/' . $fileName,
            ];

            header('Location: welcome.php');
            exit;
        } else {
            $errors[] = 'ไม่สามารถบันทึกไฟล์รูปภาพได้ กรุณาตรวจสอบสิทธิ์ของโฟลเดอร์ uploads';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <title>Register | ลงทะเบียนผู้สมัครระบบ</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
    <script src="script.js"></script>
</head>

<body>
    <main class="page">
        <section class="form-card">
            <div class="form-heading">
                <p class="eyebrow">MEMBER REGISTRATION</p>
                <h1>ลงทะเบียนผู้สมัครระบบ</h1>
                <p>กรุณากรอกข้อมูลให้ครบถ้วนตามเงื่อนไขที่กำหนด</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>พบข้อผิดพลาดในการกรอกข้อมูล:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <p class="section-title">1. ข้อมูลส่วนตัว</p>

                    <div class="field">
                        <label for="fullname">ชื่อ - นามสกุล <span>*</span></label>
                        <input type="text" id="fullname" name="fullname"
                            value="<?= htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="เช่น สมชาย ใจดี" required>
                        <small class="hint">ตัวอักษรภาษาไทยหรืออังกฤษเท่านั้น</small>
                    </div>

                    <div class="field">
                        <label for="birth_date">วันเดือนปีเกิด <span>*</span></label>
                        <input type="date" id="birth_date" name="birth_date"
                            min="<?= $minBirthDate ?>" max="<?= $maxBirthDate ?>"
                            value="<?= htmlspecialchars($birthDate, ENT_QUOTES, 'UTF-8') ?>" required>
                        <small class="hint">อายุมากกว่า 10 ปี แต่ไม่เกิน 70 ปี</small>
                    </div>

                    <div class="field full">
                        <label for="picture">รูปภาพโปรไฟล์ <span>*</span></label>
                        <div class="upload-box">
                            <img id="preview" class="upload-preview" alt="ตัวอย่างรูปภาพ">
                            <div>
                                <input type="file" id="picture" name="picture" accept="image/*" required>
                                <div class="hint">รองรับไฟล์รูปภาพเท่านั้น ขนาดไม่เกิน 5 MB</div>
                            </div>
                        </div>
                    </div>

                    <p class="section-title">2. ข้อมูลติดต่อ</p>

                    <div class="field">
                        <label for="phone">เบอร์โทรศัพท์ <span>*</span></label>
                        <input type="text" id="phone" name="phone"
                            value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>" placeholder="0812345678"
                            maxlength="10" required>
                        <small class="hint">เบอร์โทรศัพท์ไทย 10 หลัก ขึ้นต้นด้วย 0</small>
                    </div>

                    <div class="field">
                        <label for="email">Email สถานศึกษา <span>*</span></label>
                        <input type="email" id="email" name="email"
                            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="name@university.ac.th" required>
                        <small class="hint">อีเมลสถานศึกษาในประเทศไทย (.ac.th)</small>
                    </div>

                    <p class="section-title">3. ตั้งรหัสผ่าน</p>

                    <div class="field">
                        <label for="password">Password <span>*</span></label>
                        <input type="password" id="password" name="password" placeholder="อย่างน้อย 8 ตัวอักษร"
                            required>
                        <small class="hint">ต้องมีตัวเล็ก ตัวใหญ่ ตัวเลข และ (*, -, #, %)</small>
                    </div>

                    <div class="field">
                        <label for="confirm_password">Confirm Password <span>*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                        <small class="hint">กรอกรหัสผ่านให้ตรงกับช่องด้านซ้าย</small>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Register</button>
                    <button type="reset" class="btn btn-secondary" id="resetBtn">ล้างข้อมูล</button>
                </div>
            </form>
        </section>
    </main>
</body>

</html>