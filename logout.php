<?php
session_start();
session_destroy();
header("Location: dashboard.php?logout=success");
exit;
?>
