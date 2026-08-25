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

$sql = "SELECT 
            children.name AS child_name,
            children.age AS child_age,
            children.gender AS child_gender,
            activities.name AS activity_name,
            activities.category AS activity_category
        FROM matching
        INNER JOIN children ON matching.child_id = children.id
        INNER JOIN activities ON matching.activity_id = activities.id
        WHERE activities.instructor_id = '$instructor_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>התלמידים שלי</title>
<link rel="stylesheet" href="instructor_nav.css?v=3">
<link rel="stylesheet" href="instructor_students.css?v=3">
</head>
<body>
<div class="instructor-navbar">

    <div class="instructor-logo">
        🌟 KidsActivityMatch
    </div>

    <div class="instructor-menu">

        <a href="instructor_home.php">🏠 דף הבית</a>

        <a href="add_activity.php">➕ הוסף חוג</a>

        <a href="my_activities.php">📚 החוגים שלי</a>

        <a href="instructor_students.php" class="active">🎓 התלמידים שלי</a>

        <a href="instructor_requests.php">📩 פניות מהורים</a>

        <a href="logout.php" class="logout">🚪 התנתקות</a>

    </div>

</div>
<div class="container">

    <div class="header">
        <h1>🎓 התלמידים שלי</h1>
        <p>ילדים ששמרו התאמה לחוגים שלך</p>
    </div>

    <div class="students-list">

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='student-card'>";
                echo "<div class='student-icon'>👦</div>";
                echo "<h3>" . $row['child_name'] . "</h3>";
                echo "<p>גיל: " . $row['child_age'] . "</p>";
                echo "<p>מגדר: " . $row['child_gender'] . "</p>";
                echo "<p>חוג: " . $row['activity_name'] . "</p>";
                echo "<p>קטגוריה: " . $row['activity_category'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<div class='empty'>";
            echo "<h3>אין עדיין תלמידים</h3>";
            echo "<p>כאשר הורה ישמור התאמה לחוג שלך, התלמיד יופיע כאן</p>";
            echo "</div>";
        }
        ?>

    </div>

    <div class="actions">
        <a href="instructor_home.php" class="btn">חזרה לדף מדריך</a>
    </div>

</div>

</body>
</html>