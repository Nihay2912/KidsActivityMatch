<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit();
}

/* קבלת הנתונים מהטופס */
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

/*
  הרשמה עצמאית היא להורה בלבד.
  לא מסתמכים על role שמגיע מהדפדפן,
  כדי שמשתמש לא יוכל לשנות אותו ל-admin.
*/
$role = "parent";

/* בדיקת שדות חובה */
if ($name === '' || $email === '' || $password === '') {
    header("Location: register.html?msg=missing_fields");
    exit();
}

/* בדיקת תקינות אימייל */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.html?msg=invalid_email");
    exit();
}

/* בדיקת אורך הסיסמה */
if (strlen($password) < 6) {
    header("Location: register.html?msg=short_password");
    exit();
}

/* בדיקה האם האימייל כבר קיים */
$check_sql = "SELECT id FROM users WHERE email = ?";
$check_stmt = $conn->prepare($check_sql);

if (!$check_stmt) {
    header("Location: register.html?msg=error");
    exit();
}

$check_stmt->bind_param("s", $email);
$check_stmt->execute();

$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $check_stmt->close();

    header("Location: register.html?msg=email_exists");
    exit();
}

$check_stmt->close();

/* הצפנת הסיסמה */
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

/* הכנסת ההורה למסד הנתונים */
$insert_sql = "INSERT INTO users
               (name, email, password, role, failed_attempts, is_locked)
               VALUES (?, ?, ?, ?, 0, 0)";

$insert_stmt = $conn->prepare($insert_sql);

if (!$insert_stmt) {
    header("Location: register.html?msg=error");
    exit();
}

$insert_stmt->bind_param(
    "ssss",
    $name,
    $email,
    $hashed_password,
    $role
);

if ($insert_stmt->execute()) {

    /*
      לאחר הרשמה מוצלחת עוברים להתחברות.
      login.html כבר מציג הודעות Popup.
    */
    header("Location: login.html?msg=registration_success");
    exit();

} else {
    header("Location: register.html?msg=error");
    exit();
}
?>