<?php
/**
 * Editar Usuário - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$user = $authController->getCurrentUser();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: usuarios.php');
    exit;
}

$usuario = $adminController->verUsuario($id);
if (!$usuario) {
    $_SESSION['error'] = 'Usuário não encontrado.';
    header('Location: usuarios.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nome' => filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING),
        'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        'tipo' => filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_STRING),
        'telefone' => filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING)
    ];

    // Se senha foi preenchida, incluir
    if (!empty($_POST['senha'])) {
        if (strlen($_POST['senha']) < 6) {
            $error = 'A senha deve ter no mínimo 6 caracteres.';
        } elseif ($_POST['senha'] !== $_POST['confirma_senha']) {
            $error = 'As senhas não coincidem.';
        } else {
            $data['senha'] = $_POST['senha'];
        }
    }

    if (empty($error)) {
        $result = $adminController->atualizarUsuario($id, $data);

        if ($result['success']) {
            $success = $result['message'];
            // Atualizar dados do usuário para exibição
            $usuario = $adminController->verUsuario($id);
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário - Painel Administrativo</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="../public/index.php" class="logo">
                    <i class="fas fa-home"></i>
                    <span>XPTO Admin</span>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="imoveis.php" class="nav-item">
                    <i class="fas fa-building"></i>
                    <span>Imóveis</span>
                </a>
                <a href="usuarios.php" class="nav-item active">
                    <i class="fas fa-users"></i>
                    <span>Usuários</span>
                </a>
                <a href="contatos.php" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Mensagens</span>
                </a>
                <div class="nav-divider"></div>
                <a href="../public/index.php" class="nav-item">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Ver Site</span>
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sair</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <div class="header-left">
                    <h1><i class="fas fa-user-edit"></i> Editar Usuário</h1>
                    <p>Atualize os dados do usuário</p>
                </div>
                <div class="header-right">
                    <a href="usuarios.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </header>

            <!-- Form -->
            <div class="admin-content">
                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <?php endif; ?>

                <div class="form-card">
                    <form method="POST" action="" class="admin-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nome">
                                    <i class="fas fa-user"></i> Nome Completo *
                                </label>
                                <input type="text" id="nome" name="nome" required
                                       value="<?php echo htmlspecialchars($usuario['nome'] ?? ''); ?>"
                                       placeholder="Digite o nome completo">
                            </div>

                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope"></i> E-mail *
                                </label>
                                <input type="email" id="email" name="email" required
                                       value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>"
                                       placeholder="Digite o e-mail">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="telefone">
                                    <i class="fas fa-phone"></i> Telefone
                                </label>
                                <input type="text" id="telefone" name="telefone"
                                       value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>"
                                       placeholder="(00) 00000-0000"
                                       class="mask-telefone">
                            </div>

                            <div class="form-group">
                                <label for="tipo">
                                    <i class="fas fa-user-shield"></i> Tipo de Usuário *
                                </label>
                                <select id="tipo" name="tipo" required>
                                    <option value="usuario" <?php echo ($usuario['tipo'] === 'usuario') ? 'selected' : ''; ?>>
                                        Usuário Comum
                                    </option>
                                    <option value="admin" <?php echo ($usuario['tipo'] === 'admin') ? 'selected' : ''; ?>>
                                        Administrador
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-key"></i> Alterar Senha</h3>
                            <p class="help-text">Preencha apenas se desejar alterar a senha.</p>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="senha">
                                    <i class="fas fa-lock"></i> Nova Senha
                                </label>
                                <input type="password" id="senha" name="senha"
                                       placeholder="Mínimo 6 caracteres">
                            </div>

                            <div class="form-group">
                                <label for="confirma_senha">
                                    <i class="fas fa-lock"></i> Confirmar Nova Senha
                                </label>
                                <input type="password" id="confirma_senha" name="confirma_senha"
                                       placeholder="Repita a nova senha">
                            </div>
                        </div>

                        <div class="form-info">
                            <p><i class="fas fa-info-circle"></i> 
                               Cadastrado em: <?php echo date('d/m/Y H:i', strtotime($usuario['created_at'])); ?>
                            </p>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Salvar Alterações
                            </button>
                            <a href="usuarios.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Máscara de telefone
        document.querySelector('.mask-telefone')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 2) {
                value = '(' + value.slice(0, 2) + ') ' + value.slice(2);
            }
            if (value.length > 10) {
                value = value.slice(0, 10) + '-' + value.slice(10);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>
