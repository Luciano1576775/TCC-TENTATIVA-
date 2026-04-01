<?php
/**
 * Página de Contato - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/SiteController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$siteController = new SiteController();
$authController = new AuthController();

$isLoggedIn = $authController->isLoggedIn();

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $siteController->enviarContato($_POST);
    $message = $result['message'];
    $success = $result['success'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Imobiliária XPTO</title>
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
                    <a href="imoveis.php">Imóveis</a>
                    <a href="contato.php" class="active">Contato</a>
                </nav>

                <div class="auth-buttons">
                    <?php if ($isLoggedIn): ?>
                        <div class="user-menu">
                            <span class="user-name">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </span>
                            <?php if ($_SESSION['user_type'] === 'admin'): ?>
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
            <h1><i class="fas fa-envelope"></i> Fale Conosco</h1>
            <p>Estamos prontos para ajudá-lo a encontrar seu imóvel ideal</p>
        </div>
    </section>

    <!-- Contact Section -->
    <main class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Info -->
                <div class="contact-info">
                    <div class="info-card">
                        <h2>Informações de Contato</h2>
                        <p>Entre em contato conosco pelos canais abaixo ou preencha o formulário. Responderemos o mais breve possível!</p>
                        
                        <div class="contact-items">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Endereço</h4>
                                    <p>Rua das Flores, 123 - Centro<br>São Paulo - SP, 01234-567</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Telefone</h4>
                                    <p>(11) 3333-4444<br>(11) 99999-9999 (WhatsApp)</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>E-mail</h4>
                                    <p>contato@imobiliariaxpto.com.br<br>vendas@imobiliariaxpto.com.br</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Horário de Atendimento</h4>
                                    <p>Segunda a Sexta: 9h às 18h<br>Sábado: 9h às 13h</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="social-card">
                        <h3>Siga-nos nas Redes Sociais</h3>
                        <div class="social-links-large">
                            <a href="#" class="social-btn facebook">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="#" class="social-btn instagram">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                            <a href="#" class="social-btn whatsapp">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="#" class="social-btn linkedin">
                                <i class="fab fa-linkedin-in"></i> LinkedIn
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <div class="form-card">
                        <h2><i class="fas fa-paper-plane"></i> Envie sua Mensagem</h2>
                        
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" class="contact-form">
                            <div class="form-row">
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
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="telefone">Telefone</label>
                                    <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                                </div>
                                
                                <div class="form-group">
                                    <label for="assunto">Assunto *</label>
                                    <select id="assunto" name="assunto" required>
                                        <option value="">Selecione um assunto</option>
                                        <option value="Dúvida">Dúvida</option>
                                        <option value="Compra de Imóvel">Compra de Imóvel</option>
                                        <option value="Aluguel de Imóvel">Aluguel de Imóvel</option>
                                        <option value="Vender meu Imóvel">Vender meu Imóvel</option>
                                        <option value="Avaliação de Imóvel">Avaliação de Imóvel</option>
                                        <option value="Parcerias">Parcerias</option>
                                        <option value="Outros">Outros</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="mensagem">Mensagem *</label>
                                <textarea id="mensagem" name="mensagem" rows="6" required 
                                          placeholder="Descreva sua dúvida ou solicitação..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Enviar Mensagem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2><i class="fas fa-map-marked-alt"></i> Nossa Localização</h2>
            <div class="map-placeholder">
                <div class="map-content">
                    <i class="fas fa-map-marker-alt"></i>
                    <p>Rua das Flores, 123 - Centro, São Paulo - SP</p>
                    <a href="https://maps.google.com/?q=Rua+das+Flores+123+Sao+Paulo" 
                       target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> Abrir no Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2><i class="fas fa-question-circle"></i> Perguntas Frequentes</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h3><i class="fas fa-chevron-down"></i> Como funciona a compra de um imóvel?</h3>
                    <p>Nosso processo é simples: você visita o imóvel, realiza a proposta, a aceitaSeller analiza a documentação, e então formalizamos o contrato de compra e venda.</p>
                </div>
                <div class="faq-item">
                    <h3><i class="fas fa-chevron-down"></i> Quais documentos preciso para alugar?</h3>
                    <p>Geralmente solicitamos: RG, CPF, comprovante de renda (3 últimos meses), comprovante de residência e referências pessoais.</p>
                </div>
                <div class="faq-item">
                    <h3><i class="fas fa-chevron-down"></i> Vocês fazem avaliação de imóveis?</h3>
                    <p>Sim! Contamos com profissionais especializados para realizar a avaliação mercadológica do seu imóvel, de forma gratuita.</p>
                </div>
                <div class="faq-item">
                    <h3><i class="fas fa-chevron-down"></i> Quanto tempo leva para concretizar uma venda?</h3>
                    <p>O tempo varia de acordo com a documentação e negociação, mas geralmente o processo leva de 30 a 90 dias.</p>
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
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Contato</h4>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> Rua das Flores, 123 - Centro</li>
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

        // FAQ Accordion
        document.querySelectorAll('.faq-item h3').forEach(faq => {
            faq.addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
        });
    </script>
</body>
</html>
