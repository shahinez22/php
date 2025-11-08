<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="col-md-6 offset-md-3">
<div class="card p-4 shadow">
<h3 class="text-center mb-3">🔐 تسجيل الدخول</h3>

<form method="post" action="">
    <div class="mb-3">
        <label class="form-label">اسم المستخدم</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">كلمة المرور</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" name="login" class="btn btn-success w-100">دخول</button>
    <p class="mt-3 text-center">ليس لديك حساب؟ <a href="register.php">سجّل الآن</a></p>
</form>

<?php
session_start();
include("db.php");

if (isset($_POST["login"])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user"] = $user["username"];
            header("Location: welcome.php");
            exit;
        } else {
            echo "<div class='alert alert-danger mt-3'>كلمة المرور غير صحيحة</div>";
        }
    } else {
        echo "<div class='alert alert-danger mt-3'>المستخدم غير موجود</div>";
    }
}
?>
</div>
</div>
</div>
</body>
</html>