<?php
session_start();

if (isset($_SESSION['registered']) && $_SESSION['registered'] === true) {
    header("Location: ./index.php");
    exit;
}

if (empty($_SESSION['captcha'])) {
    $_SESSION['captcha'] = substr(uniqid(), -5);
}

$userName = 'ozodbek';
$userPassword = '111222333';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <form action="" method="post">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <input type="text" name="captcha" placeholder="Captcha" style="width: 50%;">
        <p style="font-size: 28px;font-weight: bold;letter-spacing: 8px;transform: rotate(-3deg);user-select: none;-webkit-user-select: none;cursor: default;font-family: monospace; "
            oncopy="return false"
            oncut="return false"
            oncontextmenu="return false">
            <?= $_SESSION['captcha'] ?>
        </p>
        <button type="submit">Tizimga kirish</button>
    </form>

</body>

</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (empty($_POST['username'])) {
        echo "<p style='color:blue'>Username maydonini to'ldiring!</p>";
        exit;
    }

    if (strlen($_POST['username']) < 3) {
        echo "<p style='color:blue'>Username kamida 3 ta belgidan iborat bo'lishi kerak!</p>";
        exit;
    }

    if (!preg_match('/^[a-z0-9_]+$/', $_POST['username'])) {
        echo "<p style='color:blue'>Username faqat a-z, 0-9 va _ belgilaridan iborat bo'lishi mumkin!</p>";
        exit;
    }

    if (empty($_POST['password'])) {
        echo "<p style='color:blue'>Password maydonini to'ldiring!</p>";
        exit;
    }

    if (strlen($_POST['password']) < 8) {
        echo "<p style='color:blue'>Password kamida 8 ta belgidan iborat bo'lishi kerak!</p>";
        exit;
    }

    if (empty($_POST['captcha'])) {
        echo "<p style='color:blue'>Captcha maydonini to'ldiring!</p>";
        exit;
    }

    if ($_SESSION['captcha'] != $_POST['captcha']) {
        echo "<p style='color:blue'>Captcha xato!</p>";
        exit;
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username !== $userName) {
        echo "<p style='color:blue'>Bunaqa foydalanuvchi mavjud emas!</p>";
        exit;
    }

    if ($userPassword !== $password) {
        echo "<p style='color:blue'>Parol xato!</p>";
        exit;
    }

    $_SESSION['registered'] = true;
    $_SESSION['username'] = $userName;
    header("Location: ./index.php");
    exit;
}
?>
