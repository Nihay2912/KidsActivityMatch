<?php
session_start();
include "db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($email === "" || $new_password === "" || $confirm_password === "") {
        $message = "יש למלא את כל השדות.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "כתובת האימייל אינה תקינה.";
        $message_type = "error";

    } elseif (strlen($new_password) < 6) {
        $message = "הסיסמה חייבת להכיל לפחות 6 תווים.";
        $message_type = "error";

    } elseif ($new_password !== $confirm_password) {
        $message = "הסיסמאות אינן תואמות.";
        $message_type = "error";

    } else {

        /* בדיקה אם האימייל קיים */
        $check_stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        if (!$check_stmt) {
            $message = "אירעה שגיאה במערכת.";
            $message_type = "error";
        } else {

            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();

            $result = $check_stmt->get_result();

            if ($result->num_rows === 0) {
                $message = "לא נמצא משתמש עם כתובת האימייל הזאת.";
                $message_type = "error";

            } else {

                $hashed_password = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                /*
                  מאפסים גם את ניסיונות ההתחברות
                  ואת נעילת החשבון.
                */
                $update_stmt = $conn->prepare(
                    "UPDATE users
                     SET password = ?,
                         failed_attempts = 0,
                         is_locked = 0
                     WHERE email = ?"
                );

                if (!$update_stmt) {
                    $message = "אירעה שגיאה בעדכון הסיסמה.";
                    $message_type = "error";

                } else {

                    $update_stmt->bind_param(
                        "ss",
                        $hashed_password,
                        $email
                    );

                    if ($update_stmt->execute()) {
                        header(
                            "Location: login.html?msg=password_reset"
                        );
                        exit();
                    }

                    $message = "לא ניתן היה לעדכן את הסיסמה.";
                    $message_type = "error";

                    $update_stmt->close();
                }
            }

            $check_stmt->close();
        }
    }
}
?>

<!doctype html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>שחזור סיסמה - KidsActivityMatch</title>

    <link
        rel="stylesheet"
        href="forgot_password.css?v=1"
    >
</head>

<body>

<div class="top-brand">

    <div class="brand-logo">
        <span class="logo-icon">★</span>

        <span>
            <strong>KidsActivityMatch</strong>
            <small>Find the perfect activity</small>
        </span>
    </div>

    <a href="index.html" class="home-link">
        🏠 דף הבית
    </a>

</div>

<div class="background-icon icon-one">🔐</div>
<div class="background-icon icon-two">⭐</div>
<div class="background-icon icon-three">🎯</div>

<main class="page">

    <section class="reset-card">

        <div class="reset-icon">🔑</div>

        <h1>שחזור סיסמה</h1>

        <p class="subtitle">
            הזן את כתובת האימייל ובחר סיסמה חדשה
        </p>

        <?php if ($message !== "") { ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST" action="forgot_password.php">

            <label for="email">אימייל</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="example@email.com"
                value="<?php
                    echo isset($_POST["email"])
                        ? htmlspecialchars($_POST["email"])
                        : "";
                ?>"
                required
            >

            <label for="new_password">סיסמה חדשה</label>

            <div class="password-box">

                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    placeholder="לפחות 6 תווים"
                    minlength="6"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword(
                        'new_password',
                        this
                    )"
                    aria-label="הצג או הסתר סיסמה"
                >
                    👁️
                </button>

            </div>

            <label for="confirm_password">
                אימות סיסמה חדשה
            </label>

            <div class="password-box">

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="הקלד שוב את הסיסמה"
                    minlength="6"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword(
                        'confirm_password',
                        this
                    )"
                    aria-label="הצג או הסתר סיסמה"
                >
                    👁️
                </button>

            </div>

            <button type="submit" class="submit-btn">
                🔐 עדכן סיסמה
            </button>

        </form>

        <a href="login.html" class="back-login">
            ← חזרה להתחברות
        </a>

    </section>

</main>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "🙈";
    } else {
        input.type = "password";
        button.textContent = "👁️";
    }
}
</script>

</body>
</html>