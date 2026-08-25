<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION['role'] != "instructor") {
    echo "אין לך הרשאה לצפות בדף זה";
    exit();
}
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>אזור מדריך</title>

    <link rel="stylesheet" href="instructor_nav.css?v=1">
    <link rel="stylesheet" href="instructor_home.css?v=1">
</head>

<body>

<div class="instructor-navbar">
    <div class="instructor-logo">🌟 KidsActivityMatch</div>

    <div class="instructor-menu">
        <a href="instructor_home.php" class="active">🏠 דף הבית</a>
        <a href="add_activity.php">➕ הוסף חוג</a>
        <a href="my_activities.php">📜 החוגים שלי</a>
        <a href="instructor_students.php">👨‍🎓 התלמידים שלי</a>
        <a href="instructor_requests.php">📩 פניות מהורים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="instructor-container">

    <div class="instructor-title">
        <h1>👨‍🏫 אזור המדריך</h1>
        <p>ברוך הבא <?php echo $_SESSION['name']; ?> — כאן תוכל לנהל חוגים, תלמידים ופניות מהורים</p>
    </div>

    <div class="instructor-grid">

        <a href="add_activity.php" class="instructor-card">
            <div class="card-icon">➕</div>
            <h2>הוסף חוג</h2>
            <p>הוספת חוג חדש למערכת והצגתו להורים.</p>
        </a>

        <a href="my_activities.php" class="instructor-card">
            <div class="card-icon">📜</div>
            <h2>החוגים שלי</h2>
            <p>צפייה, עריכה וניהול כל החוגים שיצרת.</p>
        </a>

        <a href="instructor_students.php" class="instructor-card">
            <div class="card-icon">👨‍🎓</div>
            <h2>התלמידים שלי</h2>
            <p>צפייה בילדים שנשלחו אליך דרך התאמות החוגים.</p>
        </a>

        <a href="instructor_requests.php" class="instructor-card">
            <div class="card-icon">📩</div>
            <h2>פניות מהורים</h2>
            <p>צפייה בבקשות הרשמה שנשלחו לחוגים שלך.</p>
        </a>

    </div>

</div>

</body>
</html>