<?php
session_start();
session_unset();
session_destroy();

header("Location: /medisafe/auth/login.php");
exit();
?>