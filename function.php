
<?php

// ======================================================
// SHOP-YETI FUNCTION.PHP
// PHP 8.2 / 8.3 / 8.4 + MySQLi
// ======================================================

// เริ่มต้น Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================================
// ตรวจสอบ Login
// ======================================================

function Chk_Login($session, $link)
{
    if (!isset($_SESSION[$session]) || empty($_SESSION[$session])) {
        Alert('กรุณาเข้าสู่ระบบ!', $link);
        exit;
    }
}

// ======================================================
// Login
// ======================================================

function Login($table_login, $field_user, $field_pass, $user, $pass, $link)
{
    include "conn.php";

    // ตรวจสอบชื่อตารางและฟิลด์
    foreach ([$table_login, $field_user, $field_pass] as $name) {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $name)) {
            die('Invalid database identifier');
        }
    }

    $sql = "SELECT * FROM `$table_login` WHERE `$field_user` = ? LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die($conn->error);
    }

    $stmt->bind_param("s", $user);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        Alert('กรุณากรอกข้อมูลให้ถูกต้อง!', 'index.php');
        exit;
    }

    $show = $result->fetch_assoc();

    // หมายเหตุ: รองรับรหัสผ่านแบบเดิมที่เก็บเป็นข้อความธรรมดา
    // หากฐานข้อมูลเก็บ Password แบบ Hash ให้เปลี่ยนเป็น password_verify()

    if ($show[$field_pass] !== $pass) {
        Alert('กรุณากรอกข้อมูลให้ถูกต้อง!', 'index.php');
        exit;
    }

    if ((int)$show['Mem_Permission'] !== 1) {
        Alert('Username นี้ ไม่สามารถใช้งานได้ชั่วคราว!', 'index.php');
        exit;
    }

    session_regenerate_id(true);

    if ((int)$show['Mem_Status'] === 1) {

        $_SESSION['ses_admin_id'] = $show['Mem_ID'];
        $_SESSION['ses_admin_user'] = $show[$field_user];

        Alert('ยินดีต้อนรับเข้าสู่ระบบ', $link);

    } elseif ((int)$show['Mem_Status'] === 2) {

        $_SESSION['ses_user_id'] = $show['Mem_ID'];
        $_SESSION['ses_user_user'] = $show[$field_user];
        $_SESSION['ses_user_name'] = $show['Mem_Name'] ?? '';
        $_SESSION['ses_user_email'] = $show['Mem_Email'] ?? '';
        $_SESSION['ses_user_tel'] = $show['Mem_Tel'] ?? '';
        $_SESSION['ses_user_address'] = $show['Mem_Address'] ?? '';

        Alert('ยินดีต้อนรับเข้าสู่ระบบ', $link);

    } else {

        Alert('บัญชีผู้ใช้งานไม่ถูกต้อง!', 'index.php');
    }

    $stmt->close();
    exit;
}

// ======================================================
// Logout
// ======================================================

function Logout($session, $link)
{
    if (isset($_SESSION[$session])) {
        unset($_SESSION[$session]);
    }

    // ล้าง Session ทั้งหมด
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    echo '<script>window.location=' . json_encode($link) . ';</script>';
    exit;
}

// ======================================================
// Alert
// ======================================================

function Alert($text, $link)
{
    echo '<script>';
    echo 'alert(' . json_encode($text, JSON_UNESCAPED_UNICODE) . ');';
    echo 'window.location.href = ' . json_encode($link) . ';';
    echo '</script>';
}

function Alert_Return($text)
{
    echo '<script>';
    echo 'alert(' . json_encode($text, JSON_UNESCAPED_UNICODE) . ');';
    echo 'history.back();';
    echo '</script>';
}

// ======================================================
// Bootstrap Alert
// ======================================================

function Alert_Bootstarp($text)
{
    echo '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <strong>' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}

function Alert_Bootstarp_Error($text)
{
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}

// ======================================================
// ตรวจสอบจำนวนแถว
// ======================================================

function Chk_Row($sql)
{
    if ($sql->num_rows == 0) {
        echo '<center>Data not found...</center>';
    }
}

function Chk_Correct($sql, $text)
{
    if ($sql->num_rows == 0) {
        Alert_Return($text);
        exit;
    }
}

function Chk_Duplicate($sql)
{
    if ($sql->num_rows > 0) {
        Alert_Return('Data Duplicate!');
        exit;
    }
}

// ======================================================
// ตรวจสอบ Insert
// ======================================================

function Chk_Insert($sql, $text, $link)
{
    if ($sql > 0) {
        Alert($text, $link);
    } else {
        Alert_Return('Not Complete!');
    }
}

// ======================================================
// ตรวจสอบ Update
// ======================================================

function Chk_Update($sql, $text)
{
    if ($sql > 0) {
        Alert_Return($text);
    } else {
        Alert_Return('Not Complete!');
    }
}

// ======================================================
// ตรวจสอบ Delete
// ======================================================

function Chk_Delete($sql, $text)
{
    if ($sql > 0) {
        Alert_Return($text);
    } else {
        Alert_Return('Not Complete!');
    }
}

// ======================================================
// Upload File
// ======================================================

function Upload_File($filename, $folder)
{
    if (
        !isset($_FILES['file']) ||
        $_FILES['file']['error'] !== UPLOAD_ERR_OK
    ) {
        return false;
    }

    $folder = rtrim($folder, '/') . '/';

    if (!is_dir($folder)) {
        return false;
    }

    $filename = basename($filename);

    return move_uploaded_file(
        $_FILES['file']['tmp_name'],
        $folder . $filename
    );
}

// ======================================================
// เพิ่มสินค้าลงตะกร้า
// ======================================================

function Add_Cart($pro_id)
{
    include "conn.php";

    if (
        !isset($_SESSION['ses_user_id']) ||
        empty($_SESSION['ses_user_id'])
    ) {
        Alert('กรุณาเข้าสู่ระบบก่อนเพิ่มสินค้า', 'index.php');
        exit;
    }

    $mem_id = $_SESSION['ses_user_id'];

    // ตรวจสอบสินค้าซ้ำ
    $stmt = $conn->prepare(
        "SELECT Pro_ID FROM cart
         WHERE Pro_ID = ? AND Mem_ID = ?"
    );

    if (!$stmt) {
        die($conn->error);
    }

    $stmt->bind_param("ss", $pro_id, $mem_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $stmt->close();

        Alert_Return('สินค้านี้มีอยู่ในตะกร้าสินค้าแล้ว!');
        exit;

    }

    $stmt->close();

    // เพิ่มสินค้า
    $insert = $conn->prepare(
        "INSERT INTO cart (Mem_ID, Pro_ID, Car_Amount)
         VALUES (?, ?, 1)"
    );

    if (!$insert) {
        die($conn->error);
    }

    $insert->bind_param("ss", $mem_id, $pro_id);

    if ($insert->execute()) {

        $insert->close();

        Alert_Return('เพิ่มสินค้าลงตะกร้าเรียบร้อย');
        exit;

    } else {

        $insert->close();

        Alert_Return('ไม่สามารถเพิ่มสินค้าลงตะกร้าได้!');
        exit;
    }
}

// ======================================================
// ตรวจสอบจำนวนสินค้าในตะกร้า
// ======================================================

function Total_Cart()
{
    include "conn.php";

    // ยังไม่ได้ Login
    if (
        !isset($_SESSION['ses_user_id']) ||
        empty($_SESSION['ses_user_id'])
    ) {
        echo 0;
        return;
    }

    $mem_id = $_SESSION['ses_user_id'];

    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM cart
         WHERE Mem_ID = ?"
    );

    if (!$stmt) {
        echo 0;
        return;
    }

    $stmt->bind_param("s", $mem_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo (int)$row['total'];

    $stmt->close();
}

// ======================================================
// แปลงวันที่ d-m-Y เป็น Y-m-d
// ======================================================

function cover_date($date)
{
    if (empty($date)) {
        return '';
    }

    $dateObj = DateTime::createFromFormat('!d-m-Y', $date);

    if (!$dateObj || $dateObj->format('d-m-Y') !== $date) {
        return '';
    }

    return $dateObj->format('Y-m-d');
}

// ======================================================
// Forgot Password
// ======================================================

function Forgot_Password($user, $pass, $email)
{
    include "conn.php";

    require_once 'plugins/PHPMailer_v5_0_2/class.phpmailer.php';

    $mail = new PHPMailer();

    $mail->IsHTML(true);
    $mail->CharSet = "utf-8";
    $mail->IsSMTP();

    $mail->SMTPAuth = true;
    $mail->Host = $host_smtp;
    $mail->Port = $port_smtp;
    $mail->Username = $email_connect;
    $mail->Password = $pass_connect;

    $mail->From = $email_connect;
    $mail->FromName = $title_web;

    $mail->Subject = "แจ้งลืมรหัสผ่าน ($title_web)";

    $mail->Body = "
        ระบบได้ทำการส่งข้อมูลให้ท่านเรียบร้อย
        <br><br>
        Username: " . htmlspecialchars($user, ENT_QUOTES, 'UTF-8') . "
        <br>
        Password: " . htmlspecialchars($pass, ENT_QUOTES, 'UTF-8') . "
        <br><br>
        ไปที่เว็บไซต์ >>
        <a href='" . htmlspecialchars($url_web . '/index.php', ENT_QUOTES, 'UTF-8') . "'>
            " . htmlspecialchars($url_web . '/index.php', ENT_QUOTES, 'UTF-8') . "
        </a>
        <br><hr>By Admin
    ";

    $mail->AddAddress($email, $email);

    if ($mail->Send()) {

        Alert_Return('ระบบได้ทำการส่ง Email เรียบร้อยแล้ว');
        
    } else {

        Alert_Return('ไม่สามารถส่ง Email ได้! ' . $mail->ErrorInfo);

    }
}

// ======================================================
// END FUNCTION.PHP
// ======================================================

?>
