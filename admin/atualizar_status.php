<?php
/**
 * Atualizar Status do Imóvel - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

    if ($id && $status) {
        $result = $adminController->atualizarStatusImovel($id, $status);
        
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }
    } else {
        $_SESSION['error'] = 'Dados inválidos.';
    }

    header('Location: imoveis.php');
    exit;
}

// Se não for POST, redireciona
header('Location: imoveis.php');
exit;
