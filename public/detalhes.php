<?php
/**
 * Página de Detalhes do Imóvel - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/SiteController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$siteController = new SiteController();
$authController = new AuthController();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$imovel = $siteController->detalhe($id);

if (!$imovel) {
    header('Location: imoveis.php');
    exit;
}

$isLoggedIn = $authController->isLoggedIn();
$isAdmin = $authController->isAdmin();

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $siteController->enviarContato([
        'nome' => $_POST['nome'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'assunto' => 'Interesse no imóvel: ' . $imovel['titulo'],
        'mensagem' => $_POST['mensagem'] ?? '',
        'imovel_id' => $id
    ]);
    $message = $result['message'];
    $success = $result['success'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($imovel['titulo']); ?> - Imobiliária XPTO</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="navbar">
                <a href="index.php" class="logo">
                    <i class="fas fa-home"></i>
                    <span>Imobiliária XPTO</span>
                </a>
                
                <nav class="nav-menu">
                    <a href="index.php">Início</a>
                    <a href="imoveis.php" class="active">Imóveis</a>
                    <a href="contato.php">Contato</a>
                </nav>

                <div class="auth-buttons">
                    <?php if ($isLoggedIn): ?>
                        <div class="user-menu">
                            <span class="user-name">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </span>
                            <?php if ($isAdmin): ?>
                                <a href="admin/dashboard.php" class="btn btn-admin">
                                    <i class="fas fa-cog"></i> Painel Admin
                                </a>
                            <?php endif; ?>
                            <a href="logout.php" class="btn btn-outline">
                                <i class="fas fa-sign-out-alt"></i> Sair
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline">
                            <i class="fas fa-user"></i> Entrar
                        </a>
                        <a href="cadastro.php" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Cadastrar
                        </a>
                    <?php endif; ?>
                </div>

                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Breadcrumb -->
    <section class="breadcrumb">
        <div class="container">
            <a href="index.php">Início</a>
            <i class="fas fa-chevron-right"></i>
            <a href="imoveis.php">Imóveis</a>
            <i class="fas fa-chevron-right"></i>
            <span><?php echo htmlspecialchars($imovel['titulo']); ?></span>
        </div>
    </section>

    <!-- Property Details -->
    <main class="property-details">
        <div class="container">
            <div class="details-grid">
                <!-- Main Content -->
                <div class="details-main">
                    <!-- Image Gallery -->
                    <div class="gallery">
                        <div class="main-image">
                            <?php if ($imovel['imagem']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($imovel['imagem']); ?>" 
                                     alt="<?php echo htmlspecialchars($imovel['titulo']); ?>" 
                                     id="main-image">
                            <?php else: ?>
                                <img src="assets/images/placeholder.jpg" 
                                     alt="<?php echo htmlspecialchars($imovel['titulo']); ?>" 
                                     id="main-image">
                            <?php endif; ?>
                            <span class="property-badge-large badge-<?php echo $imovel['tipo']; ?>">
                                <?php echo $imovel['tipo'] === 'venda' ? 'À Venda' : 'Para Alugar'; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Property Info -->
                    <div class="property-info-box">
                        <div class="info-header">
                            <h1><?php echo htmlspecialchars($imovel['titulo']); ?></h1>
                            <p class="location">
                                <i class="fas fa-map-marker-alt"></i>
                                <?php echo htmlspecialchars($imovel['endereco'] . ', ' . $imovel['bairro'] . ' - ' . $imovel['cidade'] . ', ' . $imovel['estado']); ?>
                            </p>
                        </div>

                        <div class="info-price">
                            <?php if ($imovel['tipo'] === 'venda'): ?>
                                <span class="price-label">Valor de Venda</span>
                                <span class="price">R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?></span>
                            <?php else: ?>
                                <span class="price-label">Valor do Aluguel</span>
                                <span class="price">R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?><span class="price-period">/mês</span></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="property-features-box">
                        <h3><i class="fas fa-list"></i> Características do Imóvel</h3>
                        <div class="features-grid">
                            <?php if ($imovel['area']): ?>
                                <div class="feature-item">
                                    <i class="fas fa-ruler-combined"></i>
                                    <div>
                                        <span class="feature-label">Área Total</span>
                                        <span class="feature-value"><?php echo $imovel['area']; ?> m²</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if ($imovel['quartos']): ?>
                                <div class="feature-item">
                                    <i class="fas fa-bed"></i>
                                    <div>
                                        <span class="feature-label">Quartos</span>
                                        <span class="feature-value"><?php echo $imovel['quartos']; ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if ($imovel['banheiros']): ?>
                                <div class="feature-item">
                                    <i class="fas fa-bath"></i>
                                    <div>
                                        <span class="feature-label">Banheiros</span>
                                        <span class="feature-value"><?php echo $imovel['banheiros']; ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if ($imovel['garagem']): ?>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <span class="feature-label">Garagem</span>
                                        <span class="feature-value"><?php echo $imovel['garagem']; ?> vaga(s)</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="property-description-box">
                        <h3><i class="fas fa-info-circle"></i> Descrição do Imóvel</h3>
                        <div class="description">
                            <?php if ($imovel['descricao']): ?>
                                <p><?php echo nl2br(htmlspecialchars($imovel['descricao'])); ?></p>
                            <?php else: ?>
                                <p>Descrição não disponível.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="property-location-box">
                        <h3><i class="fas fa-map-marker-alt"></i> Localização</h3>
                        <div class="location-details">
                            <p><strong>Endereço:</strong> <?php echo htmlspecialchars($imovel['endereco']); ?></p>
                            <p><strong>Bairro:</strong> <?php echo htmlspecialchars($imovel['bairro']); ?></p>
                            <p><strong>Cidade:</strong> <?php echo htmlspecialchars($imovel['cidade']); ?> - <?php echo htmlspecialchars($imovel['estado']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="details-sidebar">
                    <!-- Contact Form -->
                    <div class="contact-card">
                        <h3><i class="fas fa-envelope"></i> Tenho Interesse</h3>
                        <p>Preencha o formulário abaixo e entraremos em contato.</p>
                        
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="nome">Nome Completo *</label>
                                <input type="text" id="nome" name="nome" required 
                                       value="<?php echo $isLoggedIn ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">E-mail *</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo $isLoggedIn ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="telefone">Telefone</label>
                                <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                            </div>
                            
                            <div class="form-group">
                                <label for="mensagem">Mensagem *</label>
                                <textarea id="mensagem" name="mensagem" rows="4" required>
Olá, tenho interesse no imóvel "<?php echo htmlspecialchars($imovel['titulo']); ?>" que vi no site. Gostaria de mais informações.
                                </textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-paper-plane"></i> Enviar Mensagem
                            </button>
                        </form>
                    </div>

                    <!-- Quick Contact -->
                    <div class="quick-contact">
                        <h3><i class="fas fa-phone"></i> Contato Rápido</h3>
                        <a href="tel:+5511999999999" class="btn btn-success btn-block">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="tel:+551133334444" class="btn btn-outline btn-block">
                            <i class="fas fa-phone"></i> Ligar Agora
                        </a>
                    </div>

                    <!-- Back Link -->
                    <a href="imoveis.php" class="btn btn-outline btn-block">
                        <i class="fas fa-arrow-left"></i> Voltar para Imóveis
                    </a>
                </aside>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3><i class="fas fa-home"></i> Imobiliária XPTO</h3>
                    <p>Sua parceira de confiança no mercado imobiliário.</p>
                </div>
                <div class="footer-col">
                    <h4>Links Rápidos</h4>
                    <ul>
                        <li><a href="index.php">Início</a></li>
                        <li><a href="imoveis.php">Imóveis</a></li>
                        <li><a href="contato.php">Contato</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contato</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-phone"></i> (11) 99999-9999</li>
                        <li><i class="fas fa-envelope"></i> contato@imobiliariaxpto.com.br</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Imobiliária XPTO. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
    <script>
        // Phone mask
        document.getElementById('telefone')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            if (value.length > 6) {
                value = `(${value.slice(0,2)}) ${value.slice(2,7)}-${value.slice(7)}`;
            } else if (value.length > 2) {
                value = `(${value.slice(0,2)}) ${value.slice(2)}`;
            } else if (value.length > 0) {
                value = `(${value}`;
            }
            
            e.target.value = value;
        });
    </script>
</body>
</html>
