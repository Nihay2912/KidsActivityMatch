<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['child_id'])) {
    header("Location: my_children.php");
    exit();
}

$child_id = $_GET['child_id'];

$sql = "SELECT * FROM children WHERE id='$child_id' AND user_id='$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "הילד לא נמצא או שאין לך הרשאה";
    exit();
}

$child = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $interest_type = $_POST['interest_type'];
    $social_type = $_POST['social_type'];
    $energy_type = $_POST['energy_type'];
    $learning_type = $_POST['learning_type'];
    $goal_type = $_POST['goal_type'];

    $update_sql = "UPDATE children
                   SET interest_type='$interest_type',
                       social_type='$social_type',
                       energy_type='$energy_type',
                       learning_type='$learning_type',
                       goal_type='$goal_type',
                       questionnaire_done=1
                   WHERE id='$child_id' AND user_id='$user_id'";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: match_activities.php?child_id=$child_id&msg=questionnaire_saved");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>שאלון התאמה</title>

    <link rel="stylesheet" href="parent_nav.css?v=21">
    <link rel="stylesheet" href="questionnaire.css?v=30">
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

<div class="page-hero">
    <h1>📝 שאלון התאמה</h1>
    <p>שאלון עבור <?php echo $child['name']; ?> — כדי למצוא את החוג המתאים ביותר</p>
</div>

<div class="page-content">

    <div class="question-card">

        <form method="POST">

            <label>1. אילו פעילויות הילד אוהב?</label>
            <select name="interest_type" required>
                <option value="">בחר</option>
                <option value="ספורט">ספורט</option>
                <option value="אמנות">אמנות</option>
                <option value="מוזיקה">מוזיקה</option>
                <option value="טכנולוגיה">טכנולוגיה</option>
                <option value="טבע">טבע</option>
                <option value="למידה">למידה</option>
            </select>

            <label>2. איך היית מתאר את האישיות של הילד?</label>
            <select name="social_type" required>
                <option value="">בחר</option>
                <option value="חברותי">חברותי מאוד</option>
                <option value="קבוצתי">נוח בקבוצות</option>
                <option value="קטן">מעדיף קבוצה קטנה</option>
                <option value="עצמאי">עצמאי</option>
            </select>

            <label>3. מה רמת האנרגיה של הילד?</label>
            <select name="energy_type" required>
                <option value="">בחר</option>
                <option value="גבוהה">גבוהה - תמיד בתנועה</option>
                <option value="בינונית">בינונית - מאוזנת</option>
                <option value="רגועה">רגועה - מעדיף פעילות שקטה</option>
            </select>

            <label>4. איך הילד לומד הכי טוב?</label>
            <select name="learning_type" required>
                <option value="">בחר</option>
                <option value="ויזואלי">ויזואלי - צפייה וראייה</option>
                <option value="מעשי">מעשי - עשייה וניסיון</option>
                <option value="שמיעתי">שמיעתי - הקשבה להסברים</option>
                <option value="משולב">שילוב של כל הסגנונות</option>
            </select>

            <label>5. מה המטרה שלך מהחוג?</label>
            <select name="goal_type" required>
                <option value="">בחר</option>
                <option value="כושר">כושר גופני</option>
                <option value="חברתי">כישורים חברתיים</option>
                <option value="יצירתי">ביטוי יצירתי</option>
                <option value="בטחון">בניית ביטחון עצמי</option>
                <option value="למידה">לימוד מיומנות חדשה</option>
                <option value="הנאה">פשוט ליהנות</option>
            </select>

            <button type="submit">🎯 שמור וצפה בהתאמות</button>

        </form>

        <a href="my_children.php" class="back">חזרה לילדים שלי</a>

    </div>

</div>

</body>
</html>