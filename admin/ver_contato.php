<?php
/**
 * Ver Mensagem de Contato - Sistema de Gestão Imobiliária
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
    header('Location: contatos.php');
    exit;
}

$contato = $adminController->verContato($id);
if (!$contato) {
    $_SESSION['error'] = 'Mensagem não encontrada.';
    header('Location: contatos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Mensagem - Painel Administrativo</title>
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
                    <h1><i class="fas fa-envelope-open-text"></i> Ver Mensagem</h1>
                    <p>Detalhes da mensagem de contato</p>
                </div>
                <div class="header-right">
                    <a href="contatos.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                    <form method="POST" action="excluir_contato.php" class="inline-form" 
                          onsubmit="return confirm('Tem certeza que deseja excluir esta mensagem?');">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Excluir
                        </button>
                    </form>
                </div>
            </header>

            <!-- Message Details -->
            <div class="admin-content">
                <div class="message-card">
                    <div class="message-header">
                        <div class="message-info">
                            <h2><?php echo htmlspecialchars($contato['assunto']); ?></h2>
                            <span class="message-status <?php echo $contato['lida'] ? 'read' : 'unread'; ?>">
                                <i class="fas fa-<?php echo $contato['lida'] ? 'check' : 'envelope'; ?>"></i>
                                <?php echo $contato['lida'] ? 'Lida' : 'Não lida'; ?>
                            </span>
                        </div>
                        <div class="message-date">
                            <i class="fas fa-calendar-alt"></i>
                            <?php echo date('d/m/Y H:i', strtotime($contato['created_at'])); ?>
                        </div>
                    </div>

                    <div class="message-body">
                        <div class="message-meta">
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <strong>Nome:</strong>
                                <span><?php echo htmlspecialchars($contato['nome']); ?></span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-envelope"></i>
                                <strong>E-mail:</strong>
                                <a href="mailto:<?php echo htmlspecialchars($contato['email']); ?>">
                                    <?php echo htmlspecialchars($contato['email']); ?>
                                </a>
                            </div>
                            <?php if (!empty($contato['telefone'])): ?>
                            <div class="meta-item">
                                <i class="fas fa-phone"></i>
                                <strong>Telefone:</strong>
                                <span><?php echo htmlspecialchars($contato['telefone']); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($contato['imovel_id'])): ?>
                            <div class="meta-item">
                                <i class="fas fa-building"></i>
                                <strong>Imóvel:</strong>
                                <a href="../public/detalhes.php?id=<?php echo $contato['imovel_id']; ?>" target="_blank">
                                    Ver imóvel #<?php echo $contato['imovel_id']; ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="message-content">
                            <h3><i class="fas fa-comment"></i> Mensagem:</h3>
                            <div class="message-text">
                                <?php echo nl2br(htmlspecialchars($contato['mensagem'])); ?>
                            </div>
                        </div>
                    </div>

                    <div class="message-actions">
                        <a href="mailto:<?php echo htmlspecialchars($contato['email']); ?>?subject=Re: <?php echo htmlspecialchars($contato['assunto']); ?>" 
                           class="btn btn-primary">
                            <i class="fas fa-reply"></i> Responder por E-mail
                        </a>
                        <?php if (!empty($contato['telefone'])): ?>
                        <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $contato['telefone']); ?>" 
                           class="btn btn-success">
                            <i class="fas fa-phone"></i> Ligar
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        .message-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .message-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .message-info h2 {
            margin: 0 0 10px 0;
            font-size: 1.5rem;
        }
        .message-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .message-status.unread {
            background: rgba(255,255,255,0.2);
        }
        .message-status.read {
            background: rgba(255,255,255,0.3);
        }
        .message-date {
            text-align: right;
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .message-body {
            padding: 30px;
        }
        .message-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .meta-item i {
            color: #667eea;
            width: 20px;
        }
        .meta-item a {
            color: #667eea;
            text-decoration: none;
        }
        .meta-item a:hover {
            text-decoration: underline;
        }
        .message-content h3 {
            margin: 0 0 15px 0;
            color: #333;
            font-size: 1.1rem;
        }
        .message-text {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            line-height: 1.8;
            color: #555;
        }
        .message-actions {
            padding: 20px 30px;
            background: #f8f9fa;
            display: flex;
            gap: 10px;
        }
        .inline-form {
            display: inline;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-success {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-success:hover {
            background: #218838;
        }
    </style>
</body>
</html>
