<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION['role'] != "instructor") {
    echo "אין לך הרשאה לצפות בדף זה";
    exit();
}

$instructor_id = $_SESSION['user_id'];

$sql = "SELECT * FROM activities WHERE instructor_id='$instructor_id' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>החוגים שלי</title>

    <link rel="stylesheet" href="instructor_nav.css?v=3">
    <link rel="stylesheet" href="my_activities.css?v=3">
</head>

<body>

<div class="instructor-navbar">
    <div class="instructor-logo">🌟 KidsActivityMatch</div>

    <div class="instructor-menu">
        <a href="instructor_home.php">🏠 דף הבית</a>
        <a href="add_activity.php">➕ הוסף חוג</a>
        <a href="my_activities.php" class="active">📜 החוגים שלי</a>
        <a href="instructor_students.php">👨‍🎓 התלמידים שלי</a>
        <a href="instructor_requests.php">📩 פניות מהורים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="container">

    <div class="header">
        <h1>📌 החוגים שלי</h1>
        <p>כאן מופיעים כל החוגים שהוספת למערכת</p>
    </div>

    <?php if ($result->num_rows > 0) { ?>

        <div class="activities-list">

            <?php while ($row = $result->fetch_assoc()) { ?>

                <div class="activity-card">
                    <div class="activity-icon">📚</div>

                    <h3><?php echo $row['name']; ?></h3>

                    <p>קטגוריה: <?php echo $row['category']; ?></p>
                    <p>גילאים: <?php echo $row['min_age']; ?> - <?php echo $row['max_age']; ?></p>
                    <p>עיר: <?php echo $row['city']; ?></p>
                    <p>סטטוס: <?php echo $row['status']; ?></p>

                    <div class="card-actions">
                        <a class="edit-btn" href="edit_activity.php?id=<?php echo $row['id']; ?>">עריכה</a>

                        <a class="delete-btn"
                           href="delete_activity.php?id=<?php echo $row['id']; ?>"
                           onclick="return confirm('האם אתה בטוח שברצונך למחוק את החוג?')">
                           מחיקה
                        </a>
                    </div>
                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty">
            <h3>אין עדיין חוגים</h3>
            <p>אפשר להוסיף חוג חדש מדף המדריך.</p>
            <a href="add_activity.php" class="btn">➕ הוסף חוג ראשון</a>
        </div>

    <?php } ?>

    <div class="actions">
        <a href="add_activity.php" class="btn">➕ הוסף חוג</a>
        <a href="instructor_home.php" class="btn secondary">🏠 חזרה לדף מדריך</a>
    </div>

</div>

</body>
</html>