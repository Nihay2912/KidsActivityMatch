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

if (!isset($_GET['id'])) {
    header("Location: my_activities.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM activities 
        WHERE id='$id' AND instructor_id='$instructor_id'";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "החוג לא נמצא או שאין לך הרשאה לערוך אותו";
    exit();
}

$activity = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category = $_POST['category'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $days = $_POST['days'];
    $hours = $_POST['hours'];
    $price = $_POST['price'];
    $min_age = $_POST['min_age'];
    $max_age = $_POST['max_age'];

    $requirements = $_POST['requirements'];

    $interest_type = $_POST['interest_type'];
    $social_type = $_POST['social_type'];
    $energy_type = $_POST['energy_type'];
    $learning_type = $_POST['learning_type'];
    $goal_type = $_POST['goal_type'];

    $instructor_name = $_POST['instructor_name'];
    $instructor_phone = $_POST['instructor_phone'];

    $status = $_POST['status'];
    $available_spots = $_POST['available_spots'];
    $registration_fee = $_POST['registration_fee'];
    $max_students = $_POST['max_students'];

    $difficulty_level = $_POST['difficulty_level'];
    $teaching_language = $_POST['teaching_language'];
    $suitable_for = $_POST['suitable_for'];
    $final_activity = $_POST['final_activity'];

    $update_sql = "UPDATE activities
                   SET category='$category',
                       name='$name',
                       description='$description',
                       city='$city',
                       address='$address',
                       days='$days',
                       hours='$hours',
                       price='$price',
                       min_age='$min_age',
                       max_age='$max_age',
                       requirements='$requirements',
                       interest_type='$interest_type',
                       social_type='$social_type',
                       energy_type='$energy_type',
                       learning_type='$learning_type',
                       goal_type='$goal_type',
                       instructor_name='$instructor_name',
                       instructor_phone='$instructor_phone',
                       status='$status',
                       available_spots='$available_spots',
                       registration_fee='$registration_fee',
                       max_students='$max_students',
                       difficulty_level='$difficulty_level',
                       teaching_language='$teaching_language',
                       suitable_for='$suitable_for',
                       final_activity='$final_activity'
                   WHERE id='$id' AND instructor_id='$instructor_id'";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: my_activities.php?msg=activity_updated");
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
    <title>עריכת חוג</title>
    <link rel="stylesheet" href="add_activity.css">
</head>
<body>

<div class="container">

    <div class="top-bar">
        <a href="my_activities.php" class="back-top">חזרה</a>
    </div>

    <div class="page-title">
        <h1>עריכת חוג</h1>
        <p>עדכן את פרטי החוג בצורה מסודרת</p>
    </div>

    <form method="POST">

        <div class="section">
            <h2>פרטי החוג</h2>

            <label>קטגוריית החוג *</label>
            <input type="text" name="category" value="<?php echo $activity['category']; ?>" required>

            <label>שם החוג *</label>
            <input type="text" name="name" value="<?php echo $activity['name']; ?>" required>

            <label>תיאור החוג *</label>
            <textarea name="description" required><?php echo $activity['description']; ?></textarea>

            <div class="row2">
                <div>
                    <label>עיר *</label>
                    <input type="text" name="city" value="<?php echo $activity['city']; ?>" required>
                </div>

                <div>
                    <label>כתובת מלאה *</label>
                    <input type="text" name="address" value="<?php echo $activity['address']; ?>" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>ימי פעילות *</label>
                    <input type="text" name="days" value="<?php echo $activity['days']; ?>" required>
                </div>

                <div>
                    <label>שעות פעילות *</label>
                    <input type="text" name="hours" value="<?php echo $activity['hours']; ?>" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>מחיר חודשי *</label>
                    <input type="text" name="price" value="<?php echo $activity['price']; ?>" required>
                </div>

                <div>
                    <label>גילאים מתאימים *</label>
                    <div class="row2">
                        <input type="number" name="min_age" min="1" max="18" value="<?php echo $activity['min_age']; ?>" required>
                        <input type="number" name="max_age" min="1" max="18" value="<?php echo $activity['max_age']; ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>דרישות החוג</h2>

            <label>דרישות מהמשתתפים</label>
            <textarea name="requirements"><?php echo $activity['requirements']; ?></textarea>
        </div>

        <div class="section">
            <h2>מאפייני החוג</h2>

            <div class="row3">
                <div>
                    <label>תחום עניין *</label>
                    <select name="interest_type" required>
                        <option value="ספורט" <?php if ($activity['interest_type']=="ספורט") echo "selected"; ?>>ספורט</option>
                        <option value="אמנות" <?php if ($activity['interest_type']=="אמנות") echo "selected"; ?>>אמנות</option>
                        <option value="מוזיקה" <?php if ($activity['interest_type']=="מוזיקה") echo "selected"; ?>>מוזיקה</option>
                        <option value="טכנולוגיה" <?php if ($activity['interest_type']=="טכנולוגיה") echo "selected"; ?>>טכנולוגיה</option>
                        <option value="טבע" <?php if ($activity['interest_type']=="טבע") echo "selected"; ?>>טבע</option>
                        <option value="למידה" <?php if ($activity['interest_type']=="למידה") echo "selected"; ?>>למידה</option>
                    </select>
                </div>

                <div>
                    <label>אופי חברתי *</label>
                    <select name="social_type" required>
                        <option value="חברותי" <?php if ($activity['social_type']=="חברותי") echo "selected"; ?>>חברותי</option>
                        <option value="קבוצתי" <?php if ($activity['social_type']=="קבוצתי") echo "selected"; ?>>קבוצתי</option>
                        <option value="קטן" <?php if ($activity['social_type']=="קטן") echo "selected"; ?>>קבוצה קטנה</option>
                        <option value="עצמאי" <?php if ($activity['social_type']=="עצמאי") echo "selected"; ?>>עצמאי</option>
                        <option value="משולב" <?php if ($activity['social_type']=="משולב") echo "selected"; ?>>משולב</option>
                    </select>
                </div>

                <div>
                    <label>רמת אנרגיה *</label>
                    <select name="energy_type" required>
                        <option value="גבוהה" <?php if ($activity['energy_type']=="גבוהה") echo "selected"; ?>>גבוהה</option>
                        <option value="בינונית" <?php if ($activity['energy_type']=="בינונית") echo "selected"; ?>>בינונית</option>
                        <option value="רגועה" <?php if ($activity['energy_type']=="רגועה") echo "selected"; ?>>רגועה</option>
                    </select>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>סגנון למידה *</label>
                    <select name="learning_type" required>
                        <option value="ויזואלי" <?php if ($activity['learning_type']=="ויזואלי") echo "selected"; ?>>ויזואלי</option>
                        <option value="מעשי" <?php if ($activity['learning_type']=="מעשי") echo "selected"; ?>>מעשי</option>
                        <option value="שמיעתי" <?php if ($activity['learning_type']=="שמיעתי") echo "selected"; ?>>שמיעתי</option>
                        <option value="משולב" <?php if ($activity['learning_type']=="משולב") echo "selected"; ?>>משולב</option>
                    </select>
                </div>

                <div>
                    <label>מטרת החוג *</label>
                    <input type="text" name="goal_type" value="<?php echo $activity['goal_type']; ?>" required>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>פרטי מדריך</h2>

            <div class="row2">
                <div>
                    <label>שם המדריך *</label>
                    <input type="text" name="instructor_name" value="<?php echo $activity['instructor_name']; ?>" required>
                </div>

                <div>
                    <label>מספר טלפון *</label>
                    <input type="text" name="instructor_phone" value="<?php echo $activity['instructor_phone']; ?>" required>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>ניהול הרשמה</h2>

            <div class="row2">
                <div>
                    <label>סטטוס הרשמה *</label>
                    <select name="status" required>
                        <option value="פתוח להרשמה" <?php if ($activity['status']=="פתוח להרשמה") echo "selected"; ?>>פתוח להרשמה</option>
                        <option value="סגור להרשמה" <?php if ($activity['status']=="סגור להרשמה") echo "selected"; ?>>סגור להרשמה</option>
                    </select>
                </div>

                <div>
                    <label>מספר מקומות פנויים *</label>
                    <input type="number" name="available_spots" min="0" value="<?php echo $activity['available_spots']; ?>" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>דמי הרשמה</label>
                    <input type="text" name="registration_fee" value="<?php echo $activity['registration_fee']; ?>">
                </div>

                <div>
                    <label>מספר משתתפים מקסימלי *</label>
                    <input type="number" name="max_students" min="1" value="<?php echo $activity['max_students']; ?>" required>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>מאפיינים נוספים</h2>

            <div class="row2">

                <div>
                    <label>רמת קושי</label>
                    <select name="difficulty_level">
                        <option value="קל" <?php if ($activity['difficulty_level']=="קל") echo "selected"; ?>>קל</option>
                        <option value="בינוני" <?php if ($activity['difficulty_level']=="בינוני") echo "selected"; ?>>בינוני</option>
                        <option value="מתקדם" <?php if ($activity['difficulty_level']=="מתקדם") echo "selected"; ?>>מתקדם</option>
                    </select>
                </div>

                <div>
                    <label>שפת ההדרכה</label>
                    <select name="teaching_language">
                        <option value="עברית" <?php if ($activity['teaching_language']=="עברית") echo "selected"; ?>>עברית</option>
                        <option value="ערבית" <?php if ($activity['teaching_language']=="ערבית") echo "selected"; ?>>ערבית</option>
                        <option value="עברית וערבית" <?php if ($activity['teaching_language']=="עברית וערבית") echo "selected"; ?>>עברית וערבית</option>
                        <option value="אנגלית" <?php if ($activity['teaching_language']=="אנגלית") echo "selected"; ?>>אנגלית</option>
                    </select>
                </div>

                <div>
                    <label>מתאים לבנים ולבנות?</label>
                    <select name="suitable_for">
                        <option value="בנים ובנות" <?php if ($activity['suitable_for']=="בנים ובנות") echo "selected"; ?>>בנים ובנות</option>
                        <option value="בנים בלבד" <?php if ($activity['suitable_for']=="בנים בלבד") echo "selected"; ?>>בנים בלבד</option>
                        <option value="בנות בלבד" <?php if ($activity['suitable_for']=="בנות בלבד") echo "selected"; ?>>בנות בלבד</option>
                    </select>
                </div>

                <div>
                    <label>פעילות מסכמת</label>
                    <input type="text" name="final_activity" value="<?php echo $activity['final_activity']; ?>">
                </div>

            </div>
        </div>

        <div class="actions">
            <a href="my_activities.php" class="cancel-btn">ביטול</a>
            <button type="submit">שמור שינויים</button>
        </div>

    </form>

</div>

</body>
</html>