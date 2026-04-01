<?php
/**
 * Cadastrar Usuário - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$user = $authController->getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar confirmação de senha no PHP
    if ($_POST['senha'] !== $_POST['confirma_senha']) {
        $error = 'As senhas não coincidem.';
    } elseif (strlen($_POST['senha']) < 6) {
        $error = 'A senha deve ter no mínimo 6 caracteres.';
    } else {
        $data = [
            'nome' => filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'senha' => $_POST['senha'] ?? '',
            'tipo' => filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_STRING),
            'telefone' => filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING)
        ];

        $result = $adminController->criarUsuario($data);

        if ($result['success']) {
            $success = $result['message'];
            // Limpar campos após sucesso
            $data = ['nome' => '', 'email' => '', 'tipo' => 'usuario', 'telefone' => ''];
        } else {
            $error = $result['message'];
        }
    } // Fecha o else da validação de senha
} // Fecha o if POST
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário - Painel Administrativo</title>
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
                    <h1><i class="fas fa-user-plus"></i> Cadastrar Usuário</h1>
                    <p>Preencha os dados para criar um novo usuário</p>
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
                                       value="<?php echo htmlspecialchars($data['nome'] ?? ''); ?>"
                                       placeholder="Digite o nome completo">
                            </div>

                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope"></i> E-mail *
                                </label>
                                <input type="email" id="email" name="email" required
                                       value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>"
                                       placeholder="Digite o e-mail">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="telefone">
                                    <i class="fas fa-phone"></i> Telefone
                                </label>
                                <input type="text" id="telefone" name="telefone"
                                       value="<?php echo htmlspecialchars($data['telefone'] ?? ''); ?>"
                                       placeholder="(00) 00000-0000"
                                       class="mask-telefone">
                            </div>

                            <div class="form-group">
                                <label for="tipo">
                                    <i class="fas fa-user-shield"></i> Tipo de Usuário *
                                </label>
                                <select id="tipo" name="tipo" required>
                                    <option value="usuario" <?php echo (($data['tipo'] ?? '') === 'usuario') ? 'selected' : ''; ?>>
                                        Usuário Comum
                                    </option>
                                    <option value="admin" <?php echo (($data['tipo'] ?? '') === 'admin') ? 'selected' : ''; ?>>
                                        Administrador
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="senha">
                                    <i class="fas fa-lock"></i> Senha *
                                </label>
                                <input type="password" id="senha" name="senha" required
                                       placeholder="Mínimo 6 caracteres">
                            </div>

                            <div class="form-group">
                                <label for="confirma_senha">
                                    <i class="fas fa-lock"></i> Confirmar Senha *
                                </label>
                                <input type="password" id="confirma_senha" name="confirma_senha" required
                                       placeholder="Repita a senha">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cadastrar Usuário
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

        // Validação de senha
        document.querySelector('form').addEventListener('submit', function(e) {
            const senha = document.getElementById('senha').value;
            const confirma = document.getElementById('confirma_senha').value;
            
            if (senha.length < 6) {
                e.preventDefault();
                alert('A senha deve ter no mínimo 6 caracteres.');
                return;
            }
            
            if (senha !== confirma) {
                e.preventDefault();
                alert('As senhas não coincidem.');
            }
        });
    </script>
</body>
</html>
