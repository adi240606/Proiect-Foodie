<?php
session_start(); 
session_unset(); 
session_destroy(); 

// trimite direct pe index
header("Location: index.php");
exit;
?>