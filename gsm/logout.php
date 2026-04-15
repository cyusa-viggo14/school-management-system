<?php
setcookie("user_id", $user['user_id'], time() - (86400 * 30), "/");
setcookie("username", $user['username'], time() - (86400 ), "/");
setcookie("role", $user['role'], time() - (86400 * 30), "/");
header("location:index.php");
?>