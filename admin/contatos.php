<?php
/**
 * Gerenciar Mensagens - Painel Administrativo
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$contatos = $adminController->listarContatos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens - Painel Administrativo</title>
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
                <a href="usuarios.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Usuários</span>
                </a>
                <a href="contatos.php" class="nav-item active">
                    <i class="fas fa-envelope"></i>
                    <span>Mensagens</span>
                    <?php 
                    $naoLidos = 0;
                    foreach ($contatos as $c) { if (!$c['lida']) $naoLidos++; }
                    if ($naoLidos > 0): 
                    ?>
                        <span class="badge"><?php echo $naoLidos; ?></span>
                    <?php endif; ?>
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
                    <h1><i class="fas fa-envelope"></i> Mensagens</h1>
                    <p><?php echo count($contatos); ?> mensagens - <?php echo $naoLidos; ?> não lidas</p>
                </div>
            </header>

            <div class="dashboard-card">
                <?php if (empty($contatos)): ?>
                    <div class="empty-state" style="padding: 60px;">
                        <i class="fas fa-inbox" style="font-size: 4rem;"></i>
                        <h3>Nenhuma mensagem</h3>
                        <p>As mensagens de contato aparecerão aqui.</p>
                    </div>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Assunto</th>
                                <th>Imóvel</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($contatos as $contato): ?>
                                <tr style="<?php echo !$contato['lida'] ? 'background: #f0f9ff;' : ''; ?>">
                                    <td>
                                        <?php if (!$contato['lida']): ?>
                                            <span class="badge-status" style="background: #fee2e2; color: #dc2626;">
                                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Nova
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-status" style="background: #e8f5e9; color: #388e3c;">
                                                <i class="fas fa-check"></i> Lida
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($contato['nome']); ?></strong>
                                        <?php if ($contato['telefone']): ?>
                                            <br><small style="color: #64748b;"><?php echo htmlspecialchars($contato['telefone']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($contato['email']); ?></td>
                                    <td><?php echo htmlspecialchars($contato['assunto']); ?></td>
                                    <td>
                                        <?php if ($contato['imovel_titulo']): ?>
                                            <a href="../public/detalhes.php?id=<?php echo $contato['imovel_id']; ?>" target="_blank" style="color: var(--primary);">
                                                <?php echo htmlspecialchars(substr($contato['imovel_titulo'], 0, 30)); ?>...
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #94a3b8;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($contato['created_at'])); ?></td>
                                    <td>
                                        <a href="ver_contato.php?id=<?php echo $contato['id']; ?>" class="btn-icon" title="Ver mensagem">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form method="POST" action="excluir_contato.php" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $contato['id']; ?>">
                                            <button type="submit" class="btn-icon text-danger" title="Excluir"
                                                    onclick="return confirm('Tem certeza que deseja excluir esta mensagem?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
