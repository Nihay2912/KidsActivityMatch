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

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ניהול משתמשים</title>

    <link rel="stylesheet" href="admin_manage.css?v=20">
</head>

<body>

<div class="admin-navbar">
    <div class="admin-logo">🛡️ KidsActivityMatch</div>

    <div class="admin-menu">
        <a href="admin_home.php">🏠 דף הבית</a>
        <a href="manage_users.php" class="active">👥 ניהול משתמשים</a>
        <a href="add_instructor.php">➕ הוספת משתמש</a>
        <a href="manage_activities.php">🏃 ניהול חוגים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="admin-hero">
    <h1>👥 ניהול משתמשים</h1>
    <p>כאן המנהל יכול לצפות בכל המשתמשים במערכת</p>
</div>

<div class="container">

    <div class="table-box">

        <table>
            <tr>
                <th>מספר</th>
                <th>שם</th>
                <th>אימייל</th>
                <th>תפקיד</th>
                <th>תאריך יצירה</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <span class="role-badge <?php echo $row['role']; ?>">
                            <?php echo $row['role']; ?>
                        </span>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php } ?>
        </table>

    </div>

    <div class="actions">
        <a href="admin_home.php" class="btn">🏠 חזרה לדף מנהל</a>
    </div>

</div>

</body>
</html>