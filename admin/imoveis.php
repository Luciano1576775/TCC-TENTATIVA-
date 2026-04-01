<?php
/**
 * Gerenciar Imóveis - Painel Administrativo
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$imoveis = $adminController->listarImoveis();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imóveis - Painel Administrativo</title>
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
                <a href="imoveis.php" class="nav-item active">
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
                    <h1><i class="fas fa-building"></i> Gerenciar Imóveis</h1>
                    <p>Total: <?php echo count($imoveis); ?> imóveis cadastrados</p>
                </div>
                <div class="header-right">
                    <a href="cadastrar_imovel.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Novo Imóvel
                    </a>
                </div>
            </header>

            <div class="dashboard-card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Imagem</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Preço</th>
                            <th>Cidade</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($imoveis)): ?>
                            <tr>
                                <td colspan="7" class="text-center" style="padding: 40px;">
                                    <p>Nenhum imóvel cadastrado.</p>
                                    <a href="cadastrar_imovel.php" class="btn btn-primary">Cadastrar Primeiro Imóvel</a>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($imoveis as $imovel): ?>
                                <tr>
                                    <td>
                                        <?php if ($imovel['imagem']): ?>
                                            <img src="../public/uploads/<?php echo htmlspecialchars($imovel['imagem']); ?>" 
                                                 alt="" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;">
                                        <?php else: ?>
                                            <div style="width: 60px; height: 45px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image" style="color: #94a3b8;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($imovel['titulo']); ?></strong>
                                        <?php if ($imovel['destaque']): ?>
                                            <br><span style="color: #f59e0b; font-size: 0.75rem;"><i class="fas fa-star"></i> Destaque</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-<?php echo $imovel['tipo']; ?>">
                                            <?php echo $imovel['tipo'] === 'venda' ? 'Venda' : 'Aluguel'; ?>
                                        </span>
                                    </td>
                                    <td>R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars($imovel['cidade']); ?> - <?php echo htmlspecialchars($imovel['estado']); ?></td>
                                    <td>
                                        <form action="atualizar_status.php" method="POST" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $imovel['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" 
                                                    style="padding: 5px 10px; border-radius: 15px; border: 1px solid #e2e8f0; font-size: 0.8rem;">
                                                <option value="disponivel" <?php echo $imovel['status'] === 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                                                <option value="vendido" <?php echo $imovel['status'] === 'vendido' ? 'selected' : ''; ?>>Vendido</option>
                                                <option value="alugado" <?php echo $imovel['status'] === 'alugado' ? 'selected' : ''; ?>>Alugado</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="editar_imovel.php?id=<?php echo $imovel['id']; ?>" class="btn-icon" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="excluir_imovel.php" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $imovel['id']; ?>">
                                            <button type="submit" class="btn-icon text-danger" title="Excluir"
                                                    onclick="return confirm('Tem certeza que deseja excluir este imóvel?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
