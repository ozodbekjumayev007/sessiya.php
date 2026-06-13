<?php
session_start();
if (!isset($_SESSION['registered']) || $_SESSION['registered'] !== true) {
    header('Location: ./login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General</title>
</head>
<style>
.chiqish_tugma {
    display: inline-block;
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    display: block;
    width: fit-content;
    margin: 20px auto;
}

.chiqish_tugma:hover {
    transform: translateY(-2px);
}

</style>
<body>
    <h1 
    style="text-align: center;
    font-size: 60px;
    font-weight: bold;
    color: #000000;"
    >Xush kelibsiz! <span style="color: #1c1212;"><?= isset($_SESSION['userName'])?></span>
    </h1>

    <p 
     style="text-align: center;
     font-size: 20px;
     color: #0d8924;"
     >Siz tizimda muvaffaqiyatli ro'yxatdan o'tdingiz.
    </p>

    <a href="./logout.php" class="chiqish_tugma">Tizimdan chiqish</a>
</body>
</html>