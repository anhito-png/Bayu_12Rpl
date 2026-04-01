<?php
session_start();
session_destroy();
header("Location: index.php"); // ganti dengan halaman login Anda
exit();
?>