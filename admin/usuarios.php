<?php
/**
 * Gerenciar Usuários - Painel Administrativo
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$usuarios = $adminController->listarUsuarios();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Painel Administrativo</title>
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
            <header class="admin-header">
                <div class="header-left">
                    <h1><i class="fas fa-users"></i> Gerenciar Usuários</h1>
                    <p>Total: <?php echo count($usuarios); ?> usuários cadastrados</p>
                </div>
                <div class="header-right">
                    <a href="cadastrar_usuario.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Novo Usuário
                    </a>
                </div>
            </header>

            <div class="dashboard-card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Tipo</th>
                            <th>Telefone</th>
                            <th>Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($usuario['nome']); ?></strong>
                                    <?php if ($usuario['id'] == $_SESSION['user_id']): ?>
                                        <span style="color: var(--primary); font-size: 0.75rem;"> (Você)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td>
                                    <?php if ($usuario['tipo'] === 'admin'): ?>
                                        <span class="badge-status" style="background: #f3e5f5; color: #7b1fa2;">
                                            <i class="fas fa-shield-alt"></i> Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-status" style="background: #e3f2fd; color: #1976d2;">
                                            <i class="fas fa-user"></i> Cliente
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $usuario['telefone'] ? htmlspecialchars($usuario['telefone']) : '-'; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($usuario['created_at'])); ?></td>
                                <td>
                                    <a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>" class="btn-icon" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($usuario['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" action="excluir_usuario.php" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                                            <button type="submit" class="btn-icon text-danger" title="Excluir"
                                                    onclick="return confirm('Tem certeza que deseja excluir este usuário?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
