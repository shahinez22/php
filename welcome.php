<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>مرحباً بك</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-6 offset-md-3">
        <div class="card p-4 shadow text-center">
            <h3 class="mb-3">🎉 أهلاً وسهلاً، !</h3>
            <p class="lead">لقد قمت بتسجيل الدخول بنجاح.</p>
            <hr>
            <a href="logout.php" class="btn btn-danger w-100">تسجيل الخروج</a>
        </div>
    </div>

    <?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>

</div>

</body>