<?php

// Destroy or clear all session variable
session_start();
session_destroy();
header("Location: index.php");
?>
