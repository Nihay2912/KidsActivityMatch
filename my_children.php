<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM children WHERE user_id='$user_id' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>הילדים שלי</title>

    <link rel="stylesheet" href="parent_nav.css?v=20">
    <link rel="stylesheet" href="my_children.css?v=20">
</head>

<body>

<div class="parent-navbar">
    <div class="parent-logo">🌟 KidsActivityMatch</div>

    <div class="parent-menu">
        <a href="home.php">🏠 דף הבית</a>
        <a href="add_child.html">➕ הוספת ילד</a>
        <a href="my_children.php" class="active">👨‍👩‍👧 הילדים שלי</a>
        <a href="match_activities.php">🎯 התאמת חוגים</a>
        <a href="my_favorites.php">⭐ מועדפים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="page-title">
    <h1>👨‍👩‍👧 הילדים שלי</h1>
    <p>כאן מופיעים כל הילדים שהוספת למערכת</p>
</div>

<?php if ($result->num_rows > 0) { ?>

<div class="children-list">

    <?php while ($row = $result->fetch_assoc()) { ?>

        <div class="child-card">

            <div class="child-icon">👦</div>

            <h3><?php echo $row['name']; ?></h3>

            <p>גיל: <?php echo $row['age']; ?></p>
            <p>מגדר: <?php echo $row['gender']; ?></p>
            <p>תחומי עניין: <?php echo $row['interests']; ?></p>
            <p>עיר: <?php echo $row['city']; ?></p>
            <p>הערות: <?php echo $row['notes']; ?></p>

            <?php if ($row['questionnaire_done'] == 1) { ?>
                <p class="done">✅ השאלון מולא</p>
            <?php } else { ?>
                <p class="not-done">⚠️ השאלון עדיין לא מולא</p>
            <?php } ?>

            <a href="child_questionnaire.php?child_id=<?php echo $row['id']; ?>" class="questionnaire-btn">
                עדכן שאלון
            </a>

            <a href="match_activities.php?child_id=<?php echo $row['id']; ?>" class="match-btn">
                צפה בהתאמות
            </a>

            <a href="edit_child.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                עריכה
            </a>

            <a href="delete_child.php?id=<?php echo $row['id']; ?>" class="delete-btn"
               onclick="return confirm('האם למחוק את הילד?');">
                מחיקה
            </a>

        </div>

    <?php } ?>

</div>

<?php } else { ?>

<div class="empty-box">
    <h2>אין ילדים במערכת</h2>
    <p>עדיין לא הוספת ילדים. אפשר להתחיל עכשיו.</p>
    <br>
    <a href="add_child.html" class="btn">➕ הוסף ילד ראשון</a>
</div>

<?php } ?>

<div class="actions">
    <a href="add_child.html" class="btn">➕ הוסף ילד חדש</a>
</div>

</body>
</html>