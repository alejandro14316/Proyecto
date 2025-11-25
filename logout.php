<?php
session_start();
session_unset();
session_destroy();
header("Location: validacion.php");
exit();
