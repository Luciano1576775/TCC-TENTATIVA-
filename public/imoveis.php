<?php
/**
 * Página de Imóveis - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/SiteController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$siteController = new SiteController();
$authController = new AuthController();

$tipo = isset($_GET['tipo']) ? filter_var($_GET['tipo'], FILTER_SANITIZE_STRING) : null;
$cidade = isset($_GET['cidade']) ? filter_var($_GET['cidade'], FILTER_SANITIZE_STRING) : null;

$filtros = [];
if ($tipo) $filtros['tipo'] = $tipo;
if ($cidade) $filtros['cidade'] = $cidade;

// Apply advanced filters if present
if (isset($_GET['preco_min'])) $filtros['preco_min'] = floatval($_GET['preco_min']);
if (isset($_GET['preco_max'])) $filtros['preco_max'] = floatval($_GET['preco_max']);
if (isset($_GET['quartos'])) $filtros['quartos'] = intval($_GET['quartos']);
if (isset($_GET['banheiros'])) $filtros['banheiros'] = intval($_GET['banheiros']);

if (!empty($filtros)) {
    $imoveis = $siteController->filtrar($filtros);
} else {
    $imoveis = $siteController->imoveis($tipo);
}

$isLoggedIn = $authController->isLoggedIn();
$isAdmin = $authController->isAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imóveis - Imobiliária XPTO</title>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><i class="fas fa-building"></i> Nossos Imóveis</h1>
            <p>Encontre as melhores opções de imóveis para compra e aluguel</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="content-wrapper">
                <!-- Sidebar Filters -->
                <aside class="sidebar">
                    <div class="filter-box">
                        <h3><i class="fas fa-filter"></i> Filtrar Imóveis</h3>
                        
                        <form action="imoveis.php" method="GET" id="filter-form">
                            <div class="filter-group">
                                <label for="tipo">Tipo de Negócio</label>
                                <select name="tipo" id="tipo">
                                    <option value="">Todos</option>
                                    <option value="venda" <?php echo ($tipo === 'venda') ? 'selected' : ''; ?>>Para Venda</option>
                                    <option value="aluguel" <?php echo ($tipo === 'aluguel') ? 'selected' : ''; ?>>Para Alugar</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="cidade">Cidade</label>
                                <input type="text" name="cidade" id="cidade" placeholder="Ex: São Paulo" 
                                       value="<?php echo isset($_GET['cidade']) ? htmlspecialchars($_GET['cidade']) : ''; ?>">
                            </div>

                            <div class="filter-group">
                                <label>Faixa de Preço</label>
                                <div class="price-range">
                                    <input type="number" name="preco_min" placeholder="Mín" 
                                           value="<?php echo isset($_GET['preco_min']) ? htmlspecialchars($_GET['preco_min']) : ''; ?>">
                                    <span>até</span>
                                    <input type="number" name="preco_max" placeholder="Máx" 
                                           value="<?php echo isset($_GET['preco_max']) ? htmlspecialchars($_GET['preco_max']) : ''; ?>">
                                </div>
                            </div>

                            <div class="filter-group">
                                <label>Quartos</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="quartos" value=""> Qualquer</label>
                                    <label><input type="radio" name="quartos" value="1"> 1+</label>
                                    <label><input type="radio" name="quartos" value="2"> 2+</label>
                                    <label><input type="radio" name="quartos" value="3"> 3+</label>
                                    <label><input type="radio" name="quartos" value="4"> 4+</label>
                                </div>
                            </div>

                            <div class="filter-group">
                                <label>Banheiros</label>
                                <div class="radio-group">
                                    <label><input type="radio" name="banheiros" value=""> Qualquer</label>
                                    <label><input type="radio" name="banheiros" value="1"> 1+</label>
                                    <label><input type="radio" name="banheiros" value="2"> 2+</label>
                                    <label><input type="radio" name="banheiros" value="3"> 3+</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Aplicar Filtros
                            </button>
                            
                            <a href="imoveis.php" class="btn btn-outline btn-block">
                                <i class="fas fa-times"></i> Limpar Filtros
                            </a>
                        </form>
                    </div>
                </aside>

                <!-- Properties Grid -->
                <div class="properties-content">
                    <div class="results-header">
                        <h2>
                            <?php 
                            $tipoLabel = '';
                            if ($tipo === 'venda') $tipoLabel = 'Para Venda';
                            elseif ($tipo === 'aluguel') $tipoLabel = 'Para Alugar';
                            else $tipoLabel = 'Todos os Imóveis';
                            echo $tipoLabel;
                            ?>
                        </h2>
                        <span class="results-count"><?php echo count($imoveis); ?> imóveis encontrados</span>
                    </div>

                    <?php if (empty($imoveis)): ?>
                        <div class="no-results">
                            <i class="fas fa-search"></i>
                            <h3>Nenhum imóvel encontrado</h3>
                            <p>Tente ajustar os filtros ou buscar por outros critérios.</p>
                            <a href="imoveis.php" class="btn btn-primary">Ver Todos os Imóveis</a>
                        </div>
                    <?php else: ?>
                        <div class="properties-grid">
                            <?php foreach ($imoveis as $imovel): ?>
                                <div class="property-card">
                                    <div class="property-image">
                                        <?php if ($imovel['imagem']): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($imovel['imagem']); ?>" 
                                                 alt="<?php echo htmlspecialchars($imovel['titulo']); ?>">
                                        <?php else: ?>
                                            <img src="assets/images/placeholder.jpg" 
                                                 alt="<?php echo htmlspecialchars($imovel['titulo']); ?>">
                                        <?php endif; ?>
                                        <span class="property-badge badge-<?php echo $imovel['tipo']; ?>">
                                            <?php echo $imovel['tipo'] === 'venda' ? 'À Venda' : 'Para Alugar'; ?>
                                        </span>
                                        <?php if ($imovel['destaque']): ?>
                                            <span class="property-badge-destaque">
                                                <i class="fas fa-star"></i> Destaque
                                            </span>
                                        <?php endif; ?>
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
                                                R$ <?php echo number_format($imovel['preco'], 2, ',', '.'); ?><span>/mês</span>
                                            <?php endif; ?>
                                        </div>
                                        <a href="detalhes.php?id=<?php echo $imovel['id']; ?>" class="btn btn-details">
                                            Ver Detalhes <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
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
</body>
</html>
