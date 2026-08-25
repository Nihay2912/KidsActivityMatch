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

$parents = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='parent'")->fetch_assoc()['total'];
$instructors = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='instructor'")->fetch_assoc()['total'];
$admins = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='admin'")->fetch_assoc()['total'];
$children = $conn->query("SELECT COUNT(*) AS total FROM children")->fetch_assoc()['total'];
$activities = $conn->query("SELECT COUNT(*) AS total FROM activities")->fetch_assoc()['total'];
$matches = $conn->query("SELECT COUNT(*) AS total FROM matching")->fetch_assoc()['total'];

$top_categories = $conn->query("
    SELECT category, COUNT(*) AS total
    FROM activities
    GROUP BY category
    ORDER BY total DESC
    LIMIT 5
");

$top_cities = $conn->query("
    SELECT city, COUNT(*) AS total
    FROM activities
    WHERE city IS NOT NULL AND city != ''
    GROUP BY city
    ORDER BY total DESC
    LIMIT 5
");

$top_instructors = $conn->query("
    SELECT users.name, COUNT(activities.id) AS total
    FROM users
    LEFT JOIN activities ON users.id = activities.instructor_id
    WHERE users.role='instructor'
    GROUP BY users.id
    ORDER BY total DESC
    LIMIT 5
");

$traits = $conn->query("
    SELECT interest_type, COUNT(*) AS total
    FROM activities
    GROUP BY interest_type
    ORDER BY total DESC
");
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>אזור מנהל</title>

    <link rel="stylesheet" href="admin_home.css?v=10">
</head>

<body>

<div class="admin-navbar">
    <div class="admin-logo">🛡️ KidsActivityMatch</div>

    <div class="admin-menu">
        <a href="admin_home.php" class="active">🏠 דף הבית</a>
        <a href="manage_users.php">👥 ניהול משתמשים</a>
        <a href="add_instructor.php">➕ הוספת משתמש</a>
        <a href="manage_activities.php">🏃 ניהול חוגים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="admin-hero">
    <h1>🛡️ לוח בקרה מנהל</h1>
    <p>ברוך הבא <?php echo $_SESSION['name']; ?> — כאן תוכל לצפות בנתוני המערכת ולנהל משתמשים וחוגים</p>
</div>

<div class="container">

    <div class="stats-grid">

        <div class="stat-card">
            <div class="icon">👨‍👩‍👧</div>
            <h3>הורים</h3>
            <p><?php echo $parents; ?></p>
        </div>

        <div class="stat-card">
            <div class="icon">🎓</div>
            <h3>מדריכים</h3>
            <p><?php echo $instructors; ?></p>
        </div>

        <div class="stat-card">
            <div class="icon">🛡️</div>
            <h3>מנהלים</h3>
            <p><?php echo $admins; ?></p>
        </div>

        <div class="stat-card">
            <div class="icon">👦</div>
            <h3>ילדים</h3>
            <p><?php echo $children; ?></p>
        </div>

        <div class="stat-card">
            <div class="icon">🏃</div>
            <h3>חוגים</h3>
            <p><?php echo $activities; ?></p>
        </div>

        <div class="stat-card">
            <div class="icon">🎯</div>
            <h3>התאמות</h3>
            <p><?php echo $matches; ?></p>
        </div>

    </div>

    <div class="dashboard-grid">

        <div class="data-box">
            <h2>📚 חוגים לפי קטגוריה</h2>
            <?php while ($row = $top_categories->fetch_assoc()) { ?>
                <div class="data-row">
                    <span><?php echo $row['category']; ?></span>
                    <strong><?php echo $row['total']; ?></strong>
                </div>
            <?php } ?>
        </div>

        <div class="data-box">
            <h2>📍 חוגים לפי עיר</h2>
            <?php while ($row = $top_cities->fetch_assoc()) { ?>
                <div class="data-row">
                    <span><?php echo $row['city']; ?></span>
                    <strong><?php echo $row['total']; ?></strong>
                </div>
            <?php } ?>
        </div>

        <div class="data-box">
            <h2>👨‍🏫 מדריכים לפי כמות חוגים</h2>
            <?php while ($row = $top_instructors->fetch_assoc()) { ?>
                <div class="data-row">
                    <span><?php echo $row['name']; ?></span>
                    <strong><?php echo $row['total']; ?></strong>
                </div>
            <?php } ?>
        </div>

        <div class="data-box">
            <h2>🎯 תכונות/תחומי עניין מבוקשים</h2>
            <?php while ($row = $traits->fetch_assoc()) { ?>
                <div class="data-row">
                    <span><?php echo $row['interest_type']; ?></span>
                    <strong><?php echo $row['total']; ?></strong>
                </div>
            <?php } ?>
        </div>

    </div>

    <div class="actions">
        <a href="manage_users.php" class="btn">👥 ניהול משתמשים</a>
        <a href="add_instructor.php" class="btn">➕ הוספת משתמש מערכת</a>
        <a href="manage_activities.php" class="btn">🏃 ניהול חוגים</a>
        <a href="logout.php" class="btn logout">🚪 התנתקות</a>
    </div>

</div>

</body>
</html>