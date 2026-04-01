<?php
/**
 * Dashboard Administrativo - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$data = $adminController->dashboard();

$user = $authController->getCurrentUser();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Painel Administrativo</title>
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
                <a href="dashboard.php" class="nav-item active">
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
                <a href="contatos.php" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Mensagens</span>
                    <?php if ($data['contatos']['nao_lidos'] > 0): ?>
                        <span class="badge"><?php echo $data['contatos']['nao_lidos']; ?></span>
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
            <!-- Header -->
            <header class="admin-header">
                <div class="header-left">
                    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                    <p>Bem-vindo, <?php echo htmlspecialchars($user['nome']); ?>!</p>
                </div>
                <div class="header-right">
                    <span class="admin-badge">
                        <i class="fas fa-user-shield"></i> Administrador
                    </span>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['imoveis']['total']; ?></h3>
                        <p>Total de Imóveis</p>
                    </div>
                    <div class="stat-detail">
                        <span class="text-success"><i class="fas fa-check"></i> <?php echo $data['imoveis']['disponiveis']; ?> disponíveis</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #f3e5f5; color: #7b1fa2;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['imoveis']['vendas']; ?></h3>
                        <p>Para Venda</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #e8f5e9; color: #388e3c;">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['imoveis']['alugueis']; ?></h3>
                        <p>Para Aluguel</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3e0; color: #f57c00;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['usuarios']['total']; ?></h3>
                        <p>Usuários</p>
                    </div>
                    <div class="stat-detail">
                        <span><?php echo $data['usuarios']['admin']; ?> admins</span> • 
                        <span><?php echo $data['usuarios']['usuarios']; ?> clientes</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #fce4ec; color: #c2185b;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['contatos']['total']; ?></h3>
                        <p>Mensagens</p>
                    </div>
                    <?php if ($data['contatos']['nao_lidos'] > 0): ?>
                        <div class="stat-detail">
                            <span class="text-danger"><i class="fas fa-circle"></i> <?php echo $data['contatos']['nao_lidos']; ?> não lidas</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="dashboard-grid">
                <!-- Recent Properties -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2><i class="fas fa-building"></i> Imóveis Recentes</h2>
                        <a href="imoveis.php" class="btn btn-sm btn-primary">Ver Todos</a>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Tipo</th>
                                    <th>Preço</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['recentImoveis'] as $imovel): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($imovel['titulo']); ?></strong>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($imovel['cidade']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge-<?php echo $imovel['tipo']; ?>">
                                                <?php echo $imovel['tipo'] === 'venda' ? 'Venda' : 'Aluguel'; ?>
                                            </span>
                                        </td>
                                        <td>R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge-status badge-<?php echo $imovel['status']; ?>">
                                                <?php echo ucfirst($imovel['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="editar_imovel.php?id=<?php echo $imovel['id']; ?>" class="btn-icon" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Messages -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2><i class="fas fa-envelope"></i> Mensagens Recentes</h2>
                        <a href="contatos.php" class="btn btn-sm btn-primary">Ver Todas</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($data['recentContatos'])): ?>
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Nenhuma mensagem não lida</p>
                            </div>
                        <?php else: ?>
                            <div class="message-list">
                                <?php foreach ($data['recentContatos'] as $contato): ?>
                                    <div class="message-item">
                                        <div class="message-info">
                                            <strong><?php echo htmlspecialchars($contato['nome']); ?></strong>
                                            <span class="message-time">
                                                <?php echo date('d/m H:i', strtotime($contato['created_at'])); ?>
                                            </span>
                                        </div>
                                        <p class="message-subject"><?php echo htmlspecialchars($contato['assunto']); ?></p>
                                        <?php if ($contato['imovel_titulo']): ?>
                                            <small class="text-muted">Re: <?php echo htmlspecialchars($contato['imovel_titulo']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2><i class="fas fa-bolt"></i> Ações Rápidas</h2>
                <div class="action-buttons">
                    <a href="cadastrar_imovel.php" class="action-btn">
                        <i class="fas fa-plus"></i>
                        <span>Novo Imóvel</span>
                    </a>
                    <a href="cadastrar_usuario.php" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Novo Usuário</span>
                    </a>
                    <a href="../public/imoveis.php" class="action-btn" target="_blank">
                        <i class="fas fa-eye"></i>
                        <span>Ver Site</span>
                    </a>
                    <a href="../public/contato.php" class="action-btn" target="_blank">
                        <i class="fas fa-phone"></i>
                        <span>Contato</span>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="../public/assets/js/script.js"></script>
</body>
</html>
