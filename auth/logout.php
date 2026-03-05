<?php
session_start();
session_unset();
session_destroy();
header('Location: /todo-app/auth/login.php');
exit();
