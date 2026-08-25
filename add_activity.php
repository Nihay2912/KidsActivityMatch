<?php
session_start();
include "db.php";
include "log_action.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION['role'] != "instructor") {
    echo "אין לך הרשאה לצפות בדף זה";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $instructor_id = $_SESSION['user_id'];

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

    $sql = "INSERT INTO activities
    (
        instructor_id,
        name,
        category,
        description,
        city,
        address,
        price,
        registration_fee,
        days,
        hours,
        max_students,
        available_spots,
        requirements,
        status,
        interest_type,
        social_type,
        energy_type,
        learning_type,
        goal_type,
        min_age,
        max_age,
        instructor_name,
        instructor_phone,
        difficulty_level,
        teaching_language,
        suitable_for,
        final_activity
    )
    VALUES
    (
        '$instructor_id',
        '$name',
        '$category',
        '$description',
        '$city',
        '$address',
        '$price',
        '$registration_fee',
        '$days',
        '$hours',
        '$max_students',
        '$available_spots',
        '$requirements',
        '$status',
        '$interest_type',
        '$social_type',
        '$energy_type',
        '$learning_type',
        '$goal_type',
        '$min_age',
        '$max_age',
        '$instructor_name',
        '$instructor_phone',
        '$difficulty_level',
        '$teaching_language',
        '$suitable_for',
        '$final_activity'
    )";

   if ($conn->query($sql) === TRUE) {
    logAction($conn, $_SESSION['user_id'], "יצירת חוג חדש". $name);
    header("Location: my_activities.php?msg=activity_added");
    exit();
}
    } 

?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>הוספת חוג</title>
    <link rel="stylesheet" href="instructor_nav.css?v=2">
<link rel="stylesheet" href="add_activity.css?v=2">
</head>
<body>

<div class="instructor-navbar">
    <div class="instructor-logo">🌟 KidsActivityMatch</div>

    <div class="instructor-menu">
        <a href="instructor_home.php">🏠 דף הבית</a>
        <a href="add_activity.php" class="active">➕ הוסף חוג</a>
        <a href="my_activities.php">📜 החוגים שלי</a>
        <a href="instructor_students.php">👨‍🎓 התלמידים שלי</a>
        <a href="instructor_requests.php">📩 פניות מהורים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>

<div class="container">

    <div class="page-title">
        <h1>הוספת חוג חדש📝</h1>
        <p>מלא את פרטי החוג בצורה מסודרת</p>
    </div>

    <form method="POST" action="add_activity.php">

        <div class="section">
            <h2>פרטי החוג</h2>

            <label>קטגוריית החוג *</label>
            <input type="text" name="category" placeholder="לדוגמה: ספורט / אמנות / מוזיקה" required>

            <label>שם החוג *</label>
            <input type="text" name="name" placeholder="לדוגמה: כדורגל ילדים" required>

            <label>תיאור החוג *</label>
            <textarea name="description" placeholder="תאר את החוג, מה לומדים בו ולמי הוא מתאים" required></textarea>

            <div class="row2">
                <div>
                    <label>עיר *</label>
                    <input type="text" name="city" placeholder="לדוגמה: ירכא" required>
                </div>

                <div>
                    <label>כתובת מלאה *</label>
                    <input type="text" name="address" placeholder="לדוגמה: מתנ״ס מרכזי" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>ימי פעילות *</label>
                    <input type="text" name="days" placeholder="לדוגמה: שני, רביעי" required>
                </div>

                <div>
                    <label>שעות פעילות *</label>
                    <input type="text" name="hours" placeholder="לדוגמה: 16:00-17:30" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>מחיר חודשי *</label>
                    <input type="text" name="price" placeholder="לדוגמה: 350₪" required>
                </div>

                <div>
                    <label>גילאים מתאימים *</label>
                    <div class="row2">
                        <input type="number" name="min_age" min="1" max="18" placeholder="מגיל" required>
                        <input type="number" name="max_age" min="1" max="18" placeholder="עד גיל" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>דרישות החוג</h2>

            <label>דרישות מהמשתתפים</label>
            <textarea name="requirements" placeholder="לדוגמה: נעלי ספורט, בקבוק מים, בגדים נוחים"></textarea>
        </div>

        <div class="section">
            <h2>מאפייני החוג</h2>

            <div class="row3">
                <div>
                    <label>תחום עניין *</label>
                    <select name="interest_type" required>
                        <option value="ספורט">ספורט</option>
                        <option value="אמנות">אמנות</option>
                        <option value="מוזיקה">מוזיקה</option>
                        <option value="טכנולוגיה">טכנולוגיה</option>
                        <option value="טבע">טבע</option>
                        <option value="למידה">למידה</option>
                    </select>
                </div>

                <div>
                    <label>אופי חברתי *</label>
                    <select name="social_type" required>
                        <option value="חברותי">חברותי</option>
                        <option value="קבוצתי">קבוצתי</option>
                        <option value="קטן">קבוצה קטנה</option>
                        <option value="עצמאי">עצמאי</option>
                        <option value="משולב">משולב</option>
                    </select>
                </div>

                <div>
                    <label>רמת אנרגיה *</label>
                    <select name="energy_type" required>
                        <option value="גבוהה">גבוהה</option>
                        <option value="בינונית">בינונית</option>
                        <option value="רגועה">רגועה</option>
                    </select>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>סגנון למידה *</label>
                    <select name="learning_type" required>
                        <option value="ויזואלי">ויזואלי</option>
                        <option value="מעשי">מעשי</option>
                        <option value="שמיעתי">שמיעתי</option>
                        <option value="משולב">משולב</option>
                    </select>
                </div>

                <div>
                    <label>מטרת החוג *</label>
                    <input type="text" name="goal_type" placeholder="לדוגמה: כושר / ביטחון עצמי / יצירתיות" required>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>פרטי מדריך</h2>

            <div class="row2">
                <div>
                    <label>שם המדריך *</label>
                    <input type="text" name="instructor_name" placeholder="לדוגמה: אוראל כהן" required>
                </div>

                <div>
                    <label>מספר טלפון *</label>
                    <input type="text" name="instructor_phone" placeholder="050-1234567" required>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>ניהול הרשמה</h2>

            <div class="row2">
                <div>
                    <label>סטטוס הרשמה *</label>
                    <select name="status" required>
                        <option value="פתוח להרשמה">פתוח להרשמה</option>
                        <option value="סגור להרשמה">סגור להרשמה</option>
                    </select>
                </div>

                <div>
                    <label>מספר מקומות פנויים *</label>
                    <input type="number" name="available_spots" min="0" placeholder="לדוגמה: 15" required>
                </div>
            </div>

            <div class="row2">
                <div>
                    <label>דמי הרשמה</label>
                    <input type="text" name="registration_fee" placeholder="לדוגמה: 100₪">
                </div>

                <div>
                    <label>מספר משתתפים מקסימלי *</label>
                    <input type="number" name="max_students" min="1" placeholder="לדוגמה: 25" required>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>מאפיינים נוספים</h2>

            <div class="row2">
                <div>
                    <label>רמת קושי</label>
                    <select name="difficulty_level">
                        <option value="קל">קל</option>
                        <option value="בינוני">בינוני</option>
                        <option value="מתקדם">מתקדם</option>
                    </select>
                </div>
                <div>
                    <label>שפת ההדרכה</label>
                    <select name="teaching_language">
                        <option value="עברית">עברית</option>
                        <option value="ערבית">ערבית</option>
                        <option value="עברית וערבית">עברית וערבית</option>
                        <option value="אנגלית">אנגלית</option>
                    </select>
                </div>
                <div>
                    <label>מתאים לבנים ולבנות?</label>
                    <select name="suitable_for">
                        <option value="בנים ובנות">בנים ובנות</option>
                        <option value="בנים בלבד">בנים בלבד</option>
                        <option value="בנות בלבד">בנות בלבד</option>
                    </select>
                </div>
                <div>
                    <label>פעילות מסכמת</label>
                    <input type="text" name="final_activity" placeholder="לדוגמה: תחרות / הצגת פרויקט סוף">
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="instructor_home.php" class="cancel-btn">ביטול</a>
            <button type="submit">שמור חוג</button>
        </div>

    </form>

</div>
</body>
</html>