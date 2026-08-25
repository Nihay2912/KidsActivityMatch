<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>דף הבית - הורה</title>
    <link rel="stylesheet" href="parent_nav.css?v=31">
    <link rel="stylesheet" href="home.css?v=31">
</head>

<body>

<div class="parent-navbar">
    <div class="parent-logo">🌟 KidsActivityMatch</div>

    <div class="parent-menu">
        <a href="home.php" class="active">🏠 דף הבית</a>
        <a href="add_child.html">➕ הוספת ילד</a>
        <a href="my_children.php">👨‍👩‍👧 הילדים שלי</a>
        <a href="match_activities.php">🎯 התאמת חוגים</a>
        <a href="my_favorites.php">⭐ מועדפים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="parent-container">

    <div class="parent-title">
        <h1>✨ KidsActivityMatch</h1>
        <p>ברוך הבא <?php echo $_SESSION['name']; ?> — כאן תוכל לנהל ילדים, התאמות ומועדפים</p>
    </div>

    <div class="parent-grid">

        <a href="add_child.html" class="parent-card">
            <div class="card-icon">👦</div>
            <h2>הוסף ילד</h2>
            <p>הוספת ילד חדש למערכת לצורך התאמת חוגים.</p>
        </a>

        <a href="my_children.php" class="parent-card">
            <div class="card-icon">👨‍👩‍👧</div>
            <h2>הילדים שלי</h2>
            <p>צפייה בכל הילדים הרשומים בחשבון שלך.</p>
        </a>

        <a href="match_activities.php" class="parent-card">
            <div class="card-icon">🎯</div>
            <h2>התאמת חוגים</h2>
            <p>מציאת חוגים מתאימים לפי גיל, תחומי עניין ושאלון.</p>
        </a>

        <a href="my_favorites.php" class="parent-card">
            <div class="card-icon">⭐</div>
            <h2>המועדפים שלי</h2>
            <p>צפייה וניהול החוגים ששמרת במועדפים.</p>
        </a>

    </div>

</div>

</body>
</html>