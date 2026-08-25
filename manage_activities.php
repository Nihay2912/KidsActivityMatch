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

if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    $conn->query("UPDATE activities SET admin_approved='מאושר' WHERE id='$id'");
    header("Location: manage_activities.php");
    exit();
}

if (isset($_GET['reject_id'])) {
    $id = $_GET['reject_id'];
    $conn->query("UPDATE activities SET admin_approved='נדחה' WHERE id='$id'");
    header("Location: manage_activities.php");
    exit();
}

$sql = "SELECT 
            activities.id,
            activities.name,
            activities.category,
            activities.city,
            activities.price,
            activities.min_age,
            activities.max_age,
            activities.status,
            activities.admin_approved,
            users.name AS instructor_name,
            users.email AS instructor_email
        FROM activities
        JOIN users ON activities.instructor_id = users.id
        ORDER BY activities.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ניהול חוגים</title>
    <link rel="stylesheet" href="admin_manage.css?v=40">
</head>

<body>

<div class="admin-navbar">
    <div class="admin-logo">🛡️ KidsActivityMatch</div>

    <div class="admin-menu">
        <a href="admin_home.php">🏠 דף הבית</a>
        <a href="manage_users.php">👥 ניהול משתמשים</a>
        <a href="add_instructor.php">➕ הוספת משתמש</a>
        <a href="manage_activities.php" class="active">🏃 ניהול חוגים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="admin-hero">
    <h1>🏃 ניהול חוגים</h1>
    <p>המנהל מאשר חוגים לפני שהם מוצגים להורים</p>
</div>

<div class="container">

    <div class="table-box">
        <table>
            <tr>
                <th>מספר</th>
                <th>שם חוג</th>
                <th>קטגוריה</th>
                <th>עיר</th>
                <th>מחיר</th>
                <th>גילאים</th>
                <th>סטטוס</th>
                <th>אישור מנהל</th>
                <th>מדריך</th>
                <th>אימייל</th>
                <th>פעולה</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['city']; ?></td>
                    <td><?php echo $row['price']; ?>₪</td>
                    <td><?php echo $row['min_age'] . " - " . $row['max_age']; ?></td>
                    <td><?php echo $row['status']; ?></td>

                    <td>
                        <span class="approval <?php echo $row['admin_approved']; ?>">
                            <?php echo $row['admin_approved']; ?>
                        </span>
                    </td>

                    <td><?php echo $row['instructor_name']; ?></td>
                    <td><?php echo $row['instructor_email']; ?></td>

                    <td>
                        <a class="approve-btn" href="manage_activities.php?approve_id=<?php echo $row['id']; ?>">אשר</a>
                        <a class="reject-btn" href="manage_activities.php?reject_id=<?php echo $row['id']; ?>">דחה</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="actions">
        <a href="admin_home.php" class="btn">⬅ חזרה לדף מנהל</a>
    </div>

</div>

</body>
</html>