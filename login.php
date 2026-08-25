<?php
session_start();
include "db.php";

// מאפשר עיבוד רק של טופס שנשלח בשיטת POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

// קבלת נתוני ההתחברות
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// בדיקה שכל השדות התקבלו
if ($email === '' || $password === '') {
    header("Location: login.html?msg=missing_fields");
    exit();
}

// חיפוש המשתמש לפי כתובת אימייל
$select_stmt = $conn->prepare(
    "SELECT id, name, email, password, role, failed_attempts, is_locked
     FROM users
     WHERE email = ?"
);

if (!$select_stmt) {
    header("Location: login.html?msg=error");
    exit();
}

$select_stmt->bind_param("s", $email);
$select_stmt->execute();

$result = $select_stmt->get_result();

if ($result->num_rows === 0) {
    $select_stmt->close();
    header("Location: login.html?msg=email_not_found");
    exit();
}

$user = $result->fetch_assoc();
$select_stmt->close();

// מניעת כניסה לחשבון נעול
if ((int)$user['is_locked'] === 1) {
    header("Location: login.html?msg=account_locked");
    exit();
}

// אימות הסיסמה מול הסיסמה המוצפנת במסד
if (!password_verify($password, $user['password'])) {

    $failed_attempts = (int)$user['failed_attempts'] + 1;
    $is_locked = 0;

    if ($failed_attempts >= 3) {
        $failed_attempts = 3;
        $is_locked = 1;
    }

    // עדכון מספר הניסיונות ומצב הנעילה
    $update_failed_stmt = $conn->prepare(
        "UPDATE users
         SET failed_attempts = ?, is_locked = ?
         WHERE id = ?"
    );

    if ($update_failed_stmt) {
        $update_failed_stmt->bind_param(
            "iii",
            $failed_attempts,
            $is_locked,
            $user['id']
        );

        $update_failed_stmt->execute();
        $update_failed_stmt->close();
    }

    if ($is_locked === 1) {
        header("Location: login.html?msg=account_locked");
        exit();
    }

    header("Location: login.html?msg=wrong_password");
    exit();
}

// איפוס ניסיונות ההתחברות לאחר התחברות מוצלחת
$reset_stmt = $conn->prepare(
    "UPDATE users
     SET failed_attempts = 0, is_locked = 0
     WHERE id = ?"
);

if ($reset_stmt) {
    $reset_stmt->bind_param("i", $user['id']);
    $reset_stmt->execute();
    $reset_stmt->close();
}

// שמירת פרטי המשתמש ב-Session
$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['role'] = $user['role'];

// רישום פעולת הכניסה ביומן המערכת
include "log_action.php";
logAction($conn, $_SESSION['user_id'], "כניסה למערכת");

// הפניית המשתמש לאזור המתאים לפי התפקיד
switch ($user['role']) {

    case "parent":
        header("Location: home.php");
        exit();

    case "instructor":
        header("Location: instructor_home.php");
        exit();

    case "admin":
        header("Location: admin_home.php");
        exit();

    default:
        session_unset();
        session_destroy();

        header("Location: login.html?msg=unknown_role");
        exit();
}
?>