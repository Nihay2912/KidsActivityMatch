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
            matching.id,
            matching.created_at,
            activities.name AS activity_name,
            children.name AS child_name,
            children.age AS child_age,
            users.name AS parent_name,
            users.email AS parent_email
        FROM matching
        JOIN activities ON matching.activity_id = activities.id
        JOIN children ON matching.child_id = children.id
        JOIN users ON children.user_id = users.id
        WHERE activities.instructor_id = '$instructor_id'
        ORDER BY matching.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>פניות מהורים</title>

    <link rel="stylesheet" href="instructor_nav.css?v=4">
    <link rel="stylesheet" href="instructor_requests.css?v=4">
</head>

<body>

<div class="instructor-navbar">
    <div class="instructor-logo">🌟 KidsActivityMatch</div>

    <div class="instructor-menu">
        <a href="instructor_home.php">🏠 דף הבית</a>
        <a href="add_activity.php">➕ הוסף חוג</a>
        <a href="my_activities.php">📜 החוגים שלי</a>
        <a href="instructor_students.php">👨‍🎓 התלמידים שלי</a>
        <a href="instructor_requests.php" class="active">📩 פניות מהורים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="page-wrapper">

    <div class="header-box">
        <div class="icon">📩</div>
        <h1>פניות שהתקבלו מהורים</h1>
        <p>כאן מוצגות בקשות הרשמה לחוגים שלך</p>
    </div>

    <?php if ($result && $result->num_rows > 0) { ?>

        <div class="cards">

            <?php while ($row = $result->fetch_assoc()) { ?>

                <div class="request-card">

                    <div class="card-top">
                        <span class="badge">בקשת הרשמה</span>
                        <span class="date"><?php echo $row['created_at']; ?></span>
                    </div>

                    <h2><?php echo $row['activity_name']; ?></h2>

                    <div class="info-grid">
                        <p><strong>שם הילד:</strong> <?php echo $row['child_name']; ?></p>
                        <p><strong>גיל:</strong> <?php echo $row['child_age']; ?></p>
                        <p><strong>שם ההורה:</strong> <?php echo $row['parent_name']; ?></p>
                        <p><strong>אימייל:</strong> <?php echo $row['parent_email']; ?></p>
                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty-box">
            <div class="empty-icon">📭</div>
            <h2>אין פניות כרגע</h2>
            <p>כאשר הורה ישלח בקשת הרשמה, היא תופיע כאן.</p>
        </div>

    <?php } ?>

    <div class="actions">
        <a href="instructor_home.php" class="back-btn">🏠 חזרה לדף מדריך</a>
    </div>

</div>

</body>
</html>