<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT activities.*, favorites.id AS favorite_id
        FROM favorites
        JOIN activities ON favorites.activity_id = activities.id
        WHERE favorites.user_id = '$user_id'
        ORDER BY favorites.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>המועדפים שלי</title>

    <link rel="stylesheet" href="parent_nav.css?v=30">
    <link rel="stylesheet" href="my_favorites.css?v=1">
</head>

<body>

<div class="parent-navbar">
    <div class="parent-logo">🌟 KidsActivityMatch</div>

    <div class="parent-menu">
        <a href="home.php">🏠 דף הבית</a>
        <a href="add_child.html">➕ הוספת ילד</a>
        <a href="my_children.php">👨‍👩‍👧 הילדים שלי</a>
        <a href="match_activities.php">🎯 התאמת חוגים</a>
        <a href="my_favorites.php" class="active">⭐ מועדפים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="favorites-hero">
    <h1>⭐ המועדפים שלי</h1>
    <p>כאן מופיעים כל החוגים ששמרת למועדפים</p>
</div>

<div class="favorites-container">

    <?php if ($result->num_rows > 0) { ?>

        <div class="favorites-grid">

            <?php while ($activity = $result->fetch_assoc()) { ?>

                <div class="favorite-card">

                    <div class="activity-icon">⭐</div>

                    <h2><?php echo $activity['name']; ?></h2>

                    <p class="category">קטגוריה: <?php echo $activity['category']; ?></p>
                    <p class="ages">מתאים לגילאי <?php echo $activity['min_age']; ?> - <?php echo $activity['max_age']; ?></p>

                    <div class="activity-details">
                        <strong>פרטי החוג:</strong><br>
                        עיר: <?php echo $activity['city']; ?><br>
                        כתובת: <?php echo $activity['address']; ?><br>
                        מחיר חודשי: <?php echo $activity['price']; ?> ₪<br>
                        דמי הרשמה: <?php echo $activity['registration_fee']; ?> ₪<br>
                        ימים: <?php echo $activity['days']; ?><br>
                        שעות: <?php echo $activity['hours']; ?><br>
                        מדריך: <?php echo $activity['instructor_name']; ?><br>
                        טלפון: <?php echo $activity['instructor_phone']; ?><br>
                        מקומות פנויים: <?php echo $activity['available_spots']; ?> מתוך <?php echo $activity['max_students']; ?><br>
                        סטטוס: <?php echo $activity['status']; ?><br>
                        רמת קושי: <?php echo $activity['difficulty_level']; ?><br>
                        שפת הדרכה: <?php echo $activity['teaching_language']; ?><br>
                        מתאים ל: <?php echo $activity['suitable_for']; ?><br>
                        פעילות מסכמת: <?php echo $activity['final_activity']; ?><br>
                        דרישות: <?php echo $activity['requirements']; ?><br>
                    </div>

                    <form method="POST" action="remove_favorite.php">
                        <input type="hidden" name="favorite_id" value="<?php echo $activity['favorite_id']; ?>">
                        <button type="submit" class="remove-btn">🗑 הסר מהמועדפים</button>
                    </form>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty-box">
            <h2>אין עדיין חוגים מועדפים</h2>
            <p>אפשר להוסיף חוגים למועדפים מתוך דף ההתאמות.</p>
            <a href="match_activities.php">🎯 עבור להתאמת חוגים</a>
        </div>

    <?php } ?>

    <div class="actions">
        <a href="home.php" class="back-btn">🏠 חזרה לדף הבית</a>
    </div>

</div>

</body>
</html>