<?php
/**
 * Página de Cadastro - Sistema de Gestão Imobiliária
 */

require_once __DIR__ . '/../app/controllers/AuthController.php';

$authController = new AuthController();

if ($authController->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $authController->register($_POST);
    if (!$result['success']) {
        $errors = $result['errors'];
    } else {
        $_SESSION['success_message'] = $result['message'];
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Imobiliária XPTO</title>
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
                    <a href="login.php" class="btn btn-outline">
                        <i class="fas fa-sign-in-alt"></i> Entrar
                    </a>
                </div>

                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Register Section -->
    <main class="auth-section">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <i class="fas fa-user-plus"></i>
                    <h1>Criar Conta</h1>
                    <p>Cadastre-se para receber novidades e gerenciar seus interesses</p>
                </div>

                <form method="POST" action="" class="auth-form">
                    <div class="form-group">
                        <label for="nome">
                            <i class="fas fa-user"></i> Nome Completo *
                        </label>
                        <input type="text" id="nome" name="nome" required 
                               placeholder="Seu nome completo"
                               value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
                        <?php if (isset($errors['nome'])): ?>
                            <span class="error"><?php echo $errors['nome']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> E-mail *
                        </label>
                        <input type="email" id="email" name="email" required 
                               placeholder="seu@email.com.br"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        <?php if (isset($errors['email'])): ?>
                            <span class="error"><?php echo $errors['email']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="telefone">
                            <i class="fas fa-phone"></i> Telefone
                        </label>
                        <input type="tel" id="telefone" name="telefone" 
                               placeholder="(00) 00000-0000"
                               value="<?php echo isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="senha">
                            <i class="fas fa-lock"></i> Senha *
                        </label>
                        <div class="password-input">
                            <input type="password" id="senha" name="senha" required 
                                   placeholder="Mínimo 6 caracteres"
                                   autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('senha')">
                                <i class="fas fa-eye" id="eye-icon-senha"></i>
                            </button>
                        </div>
                        <?php if (isset($errors['senha'])): ?>
                            <span class="error"><?php echo $errors['senha']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="confirma_senha">
                            <i class="fas fa-lock"></i> Confirmar Senha *
                        </label>
                        <div class="password-input">
                            <input type="password" id="confirma_senha" name="confirma_senha" required 
                                   placeholder="Repita a senha"
                                   autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('confirma_senha')">
                                <i class="fas fa-eye" id="eye-icon-confirma_senha"></i>
                            </button>
                        </div>
                        <?php if (isset($errors['confirma_senha'])): ?>
                            <span class="error"><?php echo $errors['confirma_senha']; ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-terms">
                        <label>
                            <input type="checkbox" name="termos" required>
                            <span>Li e aceito os <a href="#" target="_blank">Termos de Uso</a> e <a href="#" target="_blank">Política de Privacidade</a></span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-user-plus"></i> Criar Conta
                    </button>
                </form>

                <div class="auth-footer">
                    <p>Já tem uma conta? 
                        <a href="login.php">Faça login aqui</a>
                    </p>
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
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeIcon = document.getElementById('eye-icon-' + fieldId);
            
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
