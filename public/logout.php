<?php
/**
 * Logout - Sistema de Gestão Imobiliária
 */

session_start();
session_destroy();
header('Location: index.php');
exit;
?>
