<?php
session_start();
require_once "db.php";

function checkLogin() {
    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit();
    }
}

function sanitize($conn, $input) {
    return mysqli_real_escape_string($conn, trim($input));
}
?>
