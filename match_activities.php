<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$selected_child_id = isset($_GET['child_id']) ? $_GET['child_id'] : null;
$interest_filter = isset($_GET['interest_filter']) ? $_GET['interest_filter'] : "";
$city_filter = isset($_GET['city_filter']) ? $_GET['city_filter'] : "";
$price_filter = isset($_GET['price_filter']) ? $_GET['price_filter'] : "";
$search_text = isset($_GET['search_text']) ? $_GET['search_text'] : "";

if ($selected_child_id) {
    $sql = "SELECT * FROM children 
            WHERE user_id = '$user_id' 
            AND id = '$selected_child_id'";
} else {
    $sql = "SELECT * FROM children WHERE user_id = '$user_id'";
}

$children = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>התאמת חוגים</title>
<link rel="stylesheet" href="./match_activities.css?v=30">
<link rel="stylesheet" href="parent_nav.css?v=30">
</head>
<body>
<div class="parent-navbar">
    <div class="parent-logo">🌟 KidsActivityMatch</div>

    <div class="parent-menu">
        <a href="home.php">🏠 דף הבית</a>
        <a href="add_child.html">➕ הוספת ילד</a>
        <a href="my_children.php">👨‍👩‍👧 הילדים שלי</a>
        <a href="match_activities.php">🎯 התאמת חוגים</a>
        <a href="my_favorites.php">⭐ מועדפים</a>
        <a href="logout.php" class="logout">🚪 התנתקות</a>
    </div>
</div>
<div class="container">

    <div class="header">
        <h1>🎯 התאמת חוגים</h1>
        <p>חיפוש וסינון חוגים לפי התאמה, תחום, עיר ומחיר</p>
    </div>

    <form method="GET" class="filter-box">
        <?php
        if ($selected_child_id) {
            echo "<input type='hidden' name='child_id' value='" . $selected_child_id . "'>";
        }
        ?>

        <div>
            <label>חיפוש חוג</label>
            <input type="text" name="search_text" placeholder="שם חוג או מילת מפתח" value="<?php echo $search_text; ?>">
        </div>

        <div>
            <label>תחום</label>
            <select name="interest_filter">
                <option value="">כל התחומים</option>
                <option value="ספורט" <?php if ($interest_filter == "ספורט") echo "selected"; ?>>ספורט</option>
                <option value="אמנות" <?php if ($interest_filter == "אמנות") echo "selected"; ?>>אמנות</option>
                <option value="מוזיקה" <?php if ($interest_filter == "מוזיקה") echo "selected"; ?>>מוזיקה</option>
                <option value="טכנולוגיה" <?php if ($interest_filter == "טכנולוגיה") echo "selected"; ?>>טכנולוגיה</option>
                <option value="טבע" <?php if ($interest_filter == "טבע") echo "selected"; ?>>טבע</option>
                <option value="למידה" <?php if ($interest_filter == "למידה") echo "selected"; ?>>למידה</option>
            </select>
        </div>

        <div>
            <label>עיר</label>
            <select name="city_filter">
                <option value="">כל הערים</option>
                <?php
                $cities = $conn->query("SELECT DISTINCT city FROM activities WHERE city IS NOT NULL AND city != '' ORDER BY city");
                while ($city = $cities->fetch_assoc()) {
                    $selected = ($city_filter == $city['city']) ? "selected" : "";
                    echo "<option value='" . $city['city'] . "' $selected>" . $city['city'] . "</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label>מחיר</label>
            <select name="price_filter">
                <option value="">כל המחירים</option>
                <option value="200" <?php if ($price_filter == "200") echo "selected"; ?>>עד 200 ₪</option>
                <option value="300" <?php if ($price_filter == "300") echo "selected"; ?>>עד 300 ₪</option>
                <option value="500" <?php if ($price_filter == "500") echo "selected"; ?>>עד 500 ₪</option>
                <option value="501" <?php if ($price_filter == "501") echo "selected"; ?>>מעל 500 ₪</option>
            </select>
        </div>

        <button type="submit" class="filter-btn">חפש וסנן</button>
    </form>

    <?php
    if ($children->num_rows > 0) {
        while ($child = $children->fetch_assoc()) {

            if ($child['questionnaire_done'] != 1) {
                echo "<div class='empty-box'>";
                echo "<h3>יש למלא שאלון לפני צפייה בהתאמות</h3>";
                echo "<p>עבור הילד " . $child['name'] . " עדיין לא מולא שאלון.</p>";
               echo "<a href='child_questionnaire.php?child_id=" . $child['id'] . "'>מלא שאלון עכשיו</a>";
                echo "</div>";
                continue;
            }

            echo "<div class='child-section'>";
            echo "<h2>👦 " . $child['name'] . " | גיל: " . $child['age'] . "</h2>";

            $age = $child['age'];

            $activity_sql = "SELECT * FROM activities 
                             WHERE min_age <= '$age' 
                             AND max_age >= '$age'";

            if ($interest_filter != "") {
                $activity_sql .= " AND interest_type = '$interest_filter'";
            }

            if ($city_filter != "") {
                $activity_sql .= " AND city = '$city_filter'";
            }

            if ($search_text != "") {
                $activity_sql .= " AND (
                    name LIKE '%$search_text%' 
                    OR category LIKE '%$search_text%' 
                    OR description LIKE '%$search_text%'
                    OR requirements LIKE '%$search_text%'
                )";
            }

            if ($price_filter == "200") {
                $activity_sql .= " AND CAST(price AS UNSIGNED) <= 200";
            } elseif ($price_filter == "300") {
                $activity_sql .= " AND CAST(price AS UNSIGNED) <= 300";
            } elseif ($price_filter == "500") {
                $activity_sql .= " AND CAST(price AS UNSIGNED) <= 500";
            } elseif ($price_filter == "501") {
                $activity_sql .= " AND CAST(price AS UNSIGNED) > 500";
            }

            $activities = $conn->query($activity_sql);
            $matchedActivities = array();

            if ($activities->num_rows > 0) {
                while ($activity = $activities->fetch_assoc()) {

                    $score = 0;
                    $reasons = array();

                    if ($child['interest_type'] == $activity['interest_type']) {
                        $score += 20;
                        $reasons[] = "תחום העניין מתאים לילד";
                    }

                    if ($child['social_type'] == $activity['social_type']) {
                        $score += 20;
                        $reasons[] = "האופי החברתי מתאים לאופי החוג";
                    }

                    if ($child['energy_type'] == $activity['energy_type']) {
                        $score += 20;
                        $reasons[] = "רמת האנרגיה מתאימה לפעילות";
                    }

                    if ($child['learning_type'] == $activity['learning_type']) {
                        $score += 20;
                        $reasons[] = "סגנון הלמידה מתאים לחוג";
                    }

                    if ($child['goal_type'] == $activity['goal_type']) {
                        $score += 20;
                        $reasons[] = "מטרת החוג מתאימה לצורך של הילד";
                    }

                    $activity['score'] = $score;
                    $activity['reasons'] = $reasons;
                    $matchedActivities[] = $activity;
                }

                usort($matchedActivities, function($a, $b) {
                    return $b['score'] - $a['score'];
                });
            }

            echo "<div class='activities-grid'>";

            if (count($matchedActivities) > 0) {
                foreach ($matchedActivities as $activity) {

                    $score_class = "low-score";

                    if ($activity['score'] >= 70) {
                        $score_class = "high-score";
                    } elseif ($activity['score'] >= 40) {
                        $score_class = "medium-score";
                    }

                    echo "<div class='activity-card'>";
                    echo "<div class='activity-icon'>🏃</div>";
                    echo "<h3>" . $activity['name'] . "</h3>";

                    echo "<div class='match-percent $score_class'>";
                    echo "אחוז התאמה: " . $activity['score'] . "%";
                    echo "</div>";

                    echo "<p>קטגוריה: " . $activity['category'] . "</p>";
                    echo "<p>מתאים לגילאי " . $activity['min_age'] . " - " . $activity['max_age'] . "</p>";

                    echo "<div class='activity-details'>";
                    echo "<strong>פרטי החוג:</strong><br>";
                    echo "עיר: " . $activity['city'] . "<br>";
                    echo "כתובת: " . $activity['address'] . "<br>";
                    echo "מחיר חודשי: " . $activity['price'] . " ₪<br>";
                    echo "דמי הרשמה: " . $activity['registration_fee'] . " ₪<br>";
                    echo "ימים: " . $activity['days'] . "<br>";
                    echo "שעות: " . $activity['hours'] . "<br>";
                    echo "מדריך: " . $activity['instructor_name'] . "<br>";
                    echo "טלפון: " . $activity['instructor_phone'] . "<br>";
                    echo "מקומות פנויים: " . $activity['available_spots'] . " מתוך " . $activity['max_students'] . "<br>";
                    echo "סטטוס: " . $activity['status'] . "<br>";
                    echo "רמת קושי: " . $activity['difficulty_level'] . "<br>";
                    echo "שפת הדרכה: " . $activity['teaching_language'] . "<br>";
                    echo "מתאים ל: " . $activity['suitable_for'] . "<br>";
                    echo "פעילות מסכמת: " . $activity['final_activity'] . "<br>";
                    echo "דרישות: " . $activity['requirements'] . "<br>";
                    echo "</div>";

                    echo "<div class='match-reason'>";
                    echo "<strong>למה החוג מתאים?</strong><br>";

                    if (count($activity['reasons']) > 0) {
                        echo implode("<br>", $activity['reasons']);
                    } else {
                        echo "החוג מתאים לגיל הילד, אך יש התאמה נמוכה לפי מאפייני השאלון.";
                    }

                    echo "</div>";

                    if ($activity['status'] == "פתוח להרשמה" && $activity['available_spots'] > 0) {
                        echo "<form method='POST' action='register_activity.php'>";
                        echo "<input type='hidden' name='child_id' value='" . $child['id'] . "'>";
                        echo "<input type='hidden' name='activity_id' value='" . $activity['id'] . "'>";
                       echo "<button type='submit'>📝 שלח בקשת הרשמה</button>";
                        echo "</form>";
                    } else {
                        echo "<button type='button' disabled style='background:#9ca3af; cursor:not-allowed;'>החוג סגור להרשמה</button>";
                    }

                    echo "<form method='POST' action='add_favorite.php' style='margin-top:10px;'>";
                    echo "<input type='hidden' name='child_id' value='" . $child['id'] . "'>";
                    echo "<input type='hidden' name='activity_id' value='" . $activity['id'] . "'>";
                    echo "<button type='submit' style='background:#f59e0b;'>⭐ הוסף למועדפים</button>";
                    echo "</form>";

                    echo "</div>";
                }
            } else {
                echo "<p class='empty'>לא נמצאו חוגים מתאימים לפי החיפוש או הסינון שנבחר</p>";
            }

            echo "</div>";
            echo "</div>";
        }
    } else {
        echo "<div class='empty-box'>";
        echo "<h3>לא נמצאו ילדים</h3>";
        echo "<p>קודם צריך להוסיף ילד למערכת</p>";
        echo "<a href='add_child.html'>הוסף ילד</a>";
        echo "</div>";
    }
    ?>

    <div class="actions">
        <a href="home.php" class="btn">חזרה לדף הבית</a>
    </div>

</div>
<?php
$msg = isset($_GET['msg']) ? $_GET['msg'] : "";
?>

<?php if ($msg == "registration_sent") { ?>
<div class="popup-overlay"></div>

<div class="popup-box">
    <div class="popup-icon">🎉</div>
    <h2>בקשת ההרשמה נשלחה</h2>
    <p>
        בקשת ההרשמה לחוג נשלחה בהצלחה.<br>
        כעת היא ממתינה לאישור המדריך.
    </p>
    <a href="match_activities.php" class="btn">אישור</a>
</div>
<?php } ?>
<?php if ($msg == "already_exists") { ?>
<div class="popup-overlay"></div>

<div class="popup-box">
    <div class="popup-icon">ℹ️</div>
    <h2>הבקשה כבר קיימת</h2>
    <p>
        כבר שלחת בקשת התאמה לחוג הזה עבור הילד הזה.
    </p>
    <a href="match_activities.php" class="btn">אישור</a>
</div>
<?php } ?>
<?php if ($msg == "favorite_added") { ?>
<div class="popup-overlay"></div>

<div class="popup-box">
    <div class="popup-icon">⭐</div>
    <h2>נוסף למועדפים!</h2>
    <p>
        החוג נוסף בהצלחה לרשימת המועדפים שלך.<br>
        ניתן לצפות בו בכל עת מאזור המועדפים.
    </p>
    <a href="match_activities.php" class="btn">מעולה</a>
</div>
<?php } ?>

<?php if ($msg == "favorite_exists") { ?>
<div class="popup-overlay"></div>

<div class="popup-box">
    <div class="popup-icon">💛</div>
    <h2>כבר נמצא במועדפים</h2>
    <p>
        החוג הזה כבר קיים ברשימת המועדפים שלך.
    </p>
    <a href="match_activities.php" class="btn">אישור</a>
</div>
<?php } ?>
</body>
</html>