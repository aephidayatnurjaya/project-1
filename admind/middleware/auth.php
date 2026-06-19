<?php
session_start();

if (
    !isset($_SESSION['id_users']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: /Project1/login/index.php");
    exit;
}