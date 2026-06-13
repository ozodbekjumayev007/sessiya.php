<?php
session_start();

if (!isset($_SESSION['registered']) || $_SESSION['registered'] !== true) {
    header("Location: ./login.php");
    exit;
}

session_destroy();
session_unset();

header("Location: ./login.php");
exit;
