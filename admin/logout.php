<?php
/**
 * Logout - Painel Administrativo
 */

session_start();
session_destroy();
header('Location: login.php');
exit;
?>
