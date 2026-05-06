
<?php
$conn = new mysqli("localhost", "root", "", "email_checker");

if ($conn->connect_error) {
    die("فشل الاتصال");
}
function isSuspicious($email) {

    // لو الصيغة غلط
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    }

    $score = 0;

    $parts = explode("@", $email);
    $name = $parts[0];
    $domain = $parts[1];

    // شروط أخف
    if (strlen($name) > 15) $score++;
    if (preg_match('/[0-9]{4,}/', $name)) $score++;
    if (preg_match('/[^a-zA-Z0-9._%+-]/', $email)) $score++;

    // القرار
    return $score >= 2;
}


$result = "";
$color = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];

    if (isSuspicious($email)) {
        $status = "danger";
        $result = "⚠️ الإيميل خطير";
        $color = "red";
    } else {
        $status = "safe";
        $result = "✅ الإيميل آمن";
        $color = "green";
    }

   $stmt = $conn->prepare("SELECT * FROM emails WHERE email = ?");

if (!$stmt) {
    die("خطأ في SQL: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

    if ($stmt->num_rows == 0) {
        $stmt2 = $conn->prepare("INSERT INTO emails (email, status) VALUES (?, ?)");
        $stmt2->bind_param("ss", $email, $status);
        $stmt2->execute();
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>فحص الإيميل</title>
</head>

<body style="text-align:center; font-family:Arial;">

<h2>فحص الإيميل</h2>

<form method="POST">
    <input type="text" name="email" placeholder="example@mail.com" required>
    <button type="submit">فحص</button>
</form>

<br>

<?php if ($result != ""): ?>
    <h3 style="color: <?php echo $color; ?>;">
        <?php echo $result; ?>
    </h3>
<?php endif; ?>

</body>
</html>
<!DOCTYPE html>
<html>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>فحص الإيميل</title>
</head>
<body style="text-align:center; font-family:Arial;

    <?php if ($result != ""): ?>
        <h3 style="color: <?php echo $color; ?>;">
        </h3>
    <?php endif; ?>

</body>
</html>