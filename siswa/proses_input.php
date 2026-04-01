<?php
session_start();
if (!isset($_SESSION['siswa'])) {
    header("Location: ../index.php");
    exit();
}
header("Location: proses_input.php");
?>