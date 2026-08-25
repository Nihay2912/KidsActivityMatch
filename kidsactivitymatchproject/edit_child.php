<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: my_children.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM children 
        WHERE id='$id' AND user_id='$user_id'";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "הילד לא נמצא או שאין לך הרשאה לערוך אותו";
    exit();
}

$child = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $interests = $_POST['interests'];
    $city = $_POST['city'];
    $notes = $_POST['notes'];

    $update_sql = "UPDATE children
                   SET name='$name',
                       age='$age',
                       gender='$gender',
                       interests='$interests',
                       city='$city',
                       notes='$notes'
                   WHERE id='$id' AND user_id='$user_id'";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: my_children.php?msg=child_updated");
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
    <title>עריכת ילד</title>
    <link rel="stylesheet" href="add_child.css">
    <link rel="stylesheet" href="parent_nav.css?v=50">
<link rel="stylesheet" href="edit_child.css?v=50">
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
<div class="container">

    <div class="card">

        <h1>✏️ עריכת ילד</h1>

        <p class="subtitle">עדכון פרטי הילד</p>

        <form method="POST">

            <label>שם הילד</label>
            <input type="text" name="name" value="<?php echo $child['name']; ?>" required>

            <label>גיל</label>
            <input type="number" name="age" min="1" max="18" value="<?php echo $child['age']; ?>" required>

            <label>מגדר</label>
            <select name="gender" required>
                <option value="זכר" <?php if ($child['gender'] == "זכר") echo "selected"; ?>>זכר</option>
                <option value="נקבה" <?php if ($child['gender'] == "נקבה") echo "selected"; ?>>נקבה</option>
            </select>

            <label>תחומי עניין</label>
            <input type="text" name="interests" value="<?php echo $child['interests']; ?>">

            <label>עיר</label>
            <input type="text" name="city" value="<?php echo $child['city']; ?>">

            <label>הערות</label>
            <textarea name="notes" rows="4"><?php echo $child['notes']; ?></textarea>

            <button type="submit">שמור שינויים</button>

        </form>

<a href="my_children.php" class="back-link">
    ← חזרה לילדים שלי
</a>
    </div>

</div>

</body>
</html>