<?php
/**
 * Página de Login - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AuthController.php';

$authController = new AuthController();

if ($authController->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $authController->login();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Imobiliária XPTO</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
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
                    <a href="contato.php">Contato</a>
                </nav>

                <div class="auth-buttons">
                    <a href="cadastro.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Cadastrar
                    </a>
                </div>

                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Login Section -->
    <main class="auth-section">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <i class="fas fa-user-circle"></i>
                    <h1>Entrar</h1>
                    <p>Acesse sua conta para gerenciar imóveis e mensagens</p>
                </div>

                <?php if ($result): ?>
                    <div class="alert alert-<?php echo $result['success'] ? 'success' : 'danger'; ?>">
                        <?php echo $result['message']; ?>
                    </div>
                    <?php if ($result['success']): ?>
                        <script>
                            setTimeout(function() {
                                window.location.href = '<?php echo $result['redirect']; ?>';
                            }, 1500);
                        </script>
                    <?php endif; ?>
                <?php endif; ?>

                <form method="POST" action="" class="auth-form">
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> E-mail
                        </label>
                        <input type="email" id="email" name="email" required 
                               placeholder="seu@email.com.br"
                               autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label for="senha">
                            <i class="fas fa-lock"></i> Senha
                        </label>
                        <div class="password-input">
                            <input type="password" id="senha" name="senha" required 
                                   placeholder="••••••••"
                                   autocomplete="current-password">
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" name="lembrar">
                            <span>Lembrar-me</span>
                        </label>
                        <a href="#" class="forgot-password">Esqueceu a senha?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-sign-in-alt"></i> Entrar
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Não tem uma conta? 
                        <a href="cadastro.php">Cadastre-se aqui</a>
                    </p>
                </div>

                <div class="demo-info">
                    <h4><i class="fas fa-info-circle"></i> Dados para teste</h4>
                    <p><strong>Admin:</strong> admin@imobiliaria.com / admin123</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-minimal">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Imobiliária XPTO. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('senha');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
