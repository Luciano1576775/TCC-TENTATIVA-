<?php
/**
 * Excluir Usuário - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        // Verificar se não está tentando excluir a si mesmo
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = 'Você não pode excluir seu próprio usuário.';
            header('Location: usuarios.php');
            exit;
        }

        $result = $adminController->excluirUsuario($id);
        
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }
    } else {
        $_SESSION['error'] = 'ID do usuário inválido.';
    }

    header('Location: usuarios.php');
    exit;
}

// Se não for POST, redireciona
header('Location: usuarios.php');
exit;
