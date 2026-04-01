<?php
/**
 * Página Inicial - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/SiteController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$siteController = new SiteController();
$authController = new AuthController();
$data = $siteController->home();

$isLoggedIn = $authController->isLoggedIn();
$isAdmin = $authController->isAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imobiliária XPTO - Encontre seu imóvel ideal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header / Navbar -->
    <header class="header">
        <div class="container">
            <div class="navbar">
                <a href="index.php" class="logo">
                    <i class="fas fa-home"></i>
                    <span>Imobiliária XPTO</span>
                </a>
                
                <nav class="nav-menu">
                    <a href="index.php" class="active">Início</a>
                    <a href="imoveis.php">Imóveis</a>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Encontre seu <span>lar perfeito</span></h1>
                <p>As melhores opções de imóveis para compra e aluguel em todo o Brasil</p>
                
                <div class="search-box">
                    <form action="imoveis.php" method="GET" class="search-form">
                        <div class="search-row">
                            <select name="tipo" class="search-select">
                                <option value="">Tipo</option>
                                <option value="venda">Comprar</option>
                                <option value="aluguel">Alugar</option>
                            </select>
                            <input type="text" name="cidade" placeholder="Cidade, bairro ou estado..." class="search-input">
                            <button type="submit" class="search-btn">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <i class="fas fa-building"></i>
                    <div class="stat-number"><?php echo $data['stats']['total']; ?></div>
                    <div class="stat-label">Imóveis Cadastrados</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-handshake"></i>
                    <div class="stat-number"><?php echo $data['stats']['vendas']; ?></div>
                    <div class="stat-label">Para Venda</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-key"></i>
                    <div class="stat-number"><?php echo $data['stats']['alugueis']; ?></div>
                    <div class="stat-label">Para Aluguel</div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Clientes Satisfeitos</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties -->
    <section class="featured-properties">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-star"></i> Imóveis em Destaque</h2>
                <p>Confira algumas de nossas melhores opções</p>
            </div>
            
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">Todos</button>
                <button class="filter-tab" data-filter="venda">Para Venda</button>
                <button class="filter-tab" data-filter="aluguel">Para Alugar</button>
            </div>

            <div class="properties-grid" id="properties-grid">
                <?php foreach ($data['destaques'] as $imovel): ?>
                    <div class="property-card" data-tipo="<?php echo $imovel['tipo']; ?>">
                        <div class="property-image">
                            <?php if ($imovel['imagem']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($imovel['imagem']); ?>" alt="<?php echo htmlspecialchars($imovel['titulo']); ?>">
                            <?php else: ?>
                                <img src="assets/images/placeholder.jpg" alt="<?php echo htmlspecialchars($imovel['titulo']); ?>">
                            <?php endif; ?>
                            <span class="property-badge badge-<?php echo $imovel['tipo']; ?>">
                                <?php echo $imovel['tipo'] === 'venda' ? 'À Venda' : 'Para Alugar'; ?>
                            </span>
                            <span class="property-badge-destaque">
                                <i class="fas fa-star"></i> Destaque
                            </span>
                        </div>
                        <div class="property-info">
                            <h3 class="property-title"><?php echo htmlspecialchars($imovel['titulo']); ?></h3>
                            <p class="property-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <?php echo htmlspecialchars($imovel['bairro'] . ', ' . $imovel['cidade'] . ' - ' . $imovel['estado']); ?>
                            </p>
                            <div class="property-features">
                                <?php if ($imovel['quartos']): ?>
                                    <span><i class="fas fa-bed"></i> <?php echo $imovel['quartos']; ?></span>
                                <?php endif; ?>
                                <?php if ($imovel['banheiros']): ?>
                                    <span><i class="fas fa-bath"></i> <?php echo $imovel['banheiros']; ?></span>
                                <?php endif; ?>
                                <?php if ($imovel['garagem']): ?>
                                    <span><i class="fas fa-car"></i> <?php echo $imovel['garagem']; ?></span>
                                <?php endif; ?>
                                <?php if ($imovel['area']): ?>
                                    <span><i class="fas fa-ruler-combined"></i> <?php echo $imovel['area']; ?>m²</span>
                                <?php endif; ?>
                            </div>
                            <div class="property-price">
                                <?php if ($imovel['tipo'] === 'venda'): ?>
                                    R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?>
                                <?php else: ?>
                                    R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?>/mês
                                <?php endif; ?>
                            </div>
                            <a href="detalhes.php?id=<?php echo $imovel['id']; ?>" class="btn btn-details">
                                Ver Detalhes <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="section-footer">
                <a href="imoveis.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-th-large"></i> Ver Todos os Imóveis
                </a>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="services">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-concierge-bell"></i> Nossos Serviços</h2>
                <p>Oferecemos as melhores soluções para suas necessidades imobiliárias</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Compra de Imóveis</h3>
                    <p>Ajudamos você a encontrar o imóvel perfeito para comprar, com as melhores condições e acompanhamento completo.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <h3>Aluguel de Imóveis</h3>
                    <p>Dispomos de uma ampla carteira de imóveis para aluguel, desde apartamentos compactos até casas de luxo.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h3>Avaliação de Imóveis</h3>
                    <p>Realizamos avaliação profissional do seu imóvel para garantir o melhor valor de mercado.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3>Assessoria Jurídica</h3>
                    <p>Equipe especializada em documentação e regularização de imóveis para transações seguras.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Pronto para encontrar seu imóvel ideal?</h2>
                <p>Entre em contato conosco e nossa equipe terá prazer em ajudá-lo</p>
                <div class="cta-buttons">
                    <a href="contato.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-envelope"></i> Fale Conosco
                    </a>
                    <a href="tel:+5511999999999" class="btn btn-outline btn-lg">
                        <i class="fas fa-phone"></i> (11) 99999-9999
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3><i class="fas fa-home"></i> Imobiliária XPTO</h3>
                    <p>Sua parceira de confiança no mercado imobiliário há mais de 15 anos.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Links Rápidos</h4>
                    <ul>
                        <li><a href="index.php">Início</a></li>
                        <li><a href="imoveis.php">Imóveis</a></li>
                        <li><a href="contato.php">Contato</a></li>
                        <li><a href="login.php">Área do Cliente</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Imóveis</h4>
                    <ul>
                        <li><a href="imoveis.php?tipo=venda">Para Venda</a></li>
                        <li><a href="imoveis.php?tipo=aluguel">Para Alugar</a></li>
                        <li><a href="imoveis.php">Destaques</a></li>
                        <li><a href="imoveis.php">Novidades</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Contato</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> Rua das Flores, 123 - Centro</li>
                        <li><i class="fas fa-phone"></i> (11) 99999-9999</li>
                        <li><i class="fas fa-envelope"></i> contato@imobiliariaxpto.com.br</li>
                        <li><i class="fas fa-clock"></i> Seg-Sex: 9h-18h | Sáb: 9h-13h</li>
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
        // Filter tabs functionality
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                const cards = document.querySelectorAll('.property-card');
                
                cards.forEach(card => {
                    if (filter === 'all' || card.dataset.tipo === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
