<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل مستخدم جديد</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="col-md-6 offset-md-3">
<div class="card p-4 shadow">
<h3 class="text-center mb-3">📝 تسجيل مستخدم جديد</h3>

<form method="post" action="">
    <div class="mb-3">
        <label class="form-label">اسم المستخدم</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">كلمة المرور</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" name="register" class="btn btn-primary w-100">تسجيل</button>
    <p class="mt-3 text-center">هل لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
</form>

<?php

include("db.php");

if (isset($_POST["register"])) {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success mt-3'>تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.</div>";
    } else {
        echo "<div class='alert alert-danger mt-3'>اسم المستخدم موجود مسبقاً.</div>";
    }
}
?>
</div>
</div>
</div>
</body>
</html>