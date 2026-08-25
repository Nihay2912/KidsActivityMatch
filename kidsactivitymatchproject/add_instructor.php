<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION['role'] != "admin") {
    echo "אין לך הרשאה לצפות בדף זה";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        header("Location: add_instructor.php?msg=missing");
        exit();
    }

    $check_sql = "SELECT * FROM users WHERE email='$email'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        header("Location: add_instructor.php?msg=email_exists");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$hashed_password', '$role')";

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_users.php?msg=user_added");
        exit();
    } else {
        echo "שגיאה: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>הוספת משתמש מערכת</title>

    <link rel="stylesheet" href="admin_manage.css?v=21">
    <link rel="stylesheet" href="add_instructor.css?v=1">
</head>

<body>

<div class="admin-navbar">
    <div class="admin-logo">🛡️ KidsActivityMatch</div>

    <div class="admin-menu">
        <a href="admin_home.php">🏠 דף הבית</a>
        <a href="manage_users.php">👥 ניהול משתמשים</a>
        <a href="add_instructor.php" class="active">➕ הוספת משתמש</a>
        <a href="manage_activities.php">🏃 ניהול חוגים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="admin-hero">
    <h1>➕ הוספת משתמש מערכת</h1>
    <p>מנהל המערכת יכול ליצור מדריך או מנהל חדש</p>
</div>

<div class="container">

    <?php if (isset($_GET['msg']) && $_GET['msg'] == "missing") { ?>
        <div class="message error">יש למלא את כל השדות.</div>
    <?php } ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == "email_exists") { ?>
        <div class="message error">האימייל כבר קיים במערכת.</div>
    <?php } ?>

    <form method="POST" class="admin-form">

        <label>שם מלא</label>
        <input type="text" name="name" required>

        <label>אימייל</label>
        <input type="email" name="email" required>

        <label>סיסמה</label>
        <input type="password" name="password" required>

        <label>סוג משתמש</label>
        <select name="role" required>
            <option value="">בחר סוג משתמש</option>
            <option value="instructor">מדריך</option>
            <option value="admin">מנהל מערכת</option>
        </select>

        <button type="submit" class="save-btn">
            💾 שמור משתמש
        </button>

    </form>

    <div class="actions">
        <a href="admin_home.php" class="btn">⬅ חזרה לדף מנהל</a>
    </div>

</div>

</body>
</html>