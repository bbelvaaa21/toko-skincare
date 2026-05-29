<?php
session_start();


if (isset($_SESSION['user'])) {
    header("Location: users/dashboard_user.php");
    exit;
} else {
    header("Location: landingpage.php");
    exit;
}
?>