<?php
session_start();
unset($_SESSION['siswa']);
header("Location: ../index.php");
exit();
?>