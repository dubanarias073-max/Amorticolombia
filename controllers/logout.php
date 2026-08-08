<?php
session_start();
session_destroy();
header("Location: /amorticolombia/views/home.php");
exit();
?>