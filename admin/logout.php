<?php
// Nội dung file admin/logout.php
session_start();
session_destroy();
header("Location: login.php");
exit();