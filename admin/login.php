<?php
/**
 * Login - Painel Administrativo
 */

require_once __DIR__ . '/../app/controllers/AuthController.php';

$authController = new AuthController();

if ($authController->isLoggedIn()) {
    header('Location: dashboard.php');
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
    <title>Login - Painel Administrativo</title>
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="auth-card" style="max-width: 400px; width: 100%;">
            <div class="auth-header">
                <i class="fas fa-user-shield"></i>
                <h1>Área Administrativa</h1>
                <p>Faça login para acessar o painel</p>
            </div>

            <?php if ($result): ?>
                <?php if ($result['success']): ?>
                    <div class="alert alert-success">
                        <?php echo $result['message']; ?>
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = '<?php echo $result['redirect']; ?>';
                        }, 1500);
                    </script>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <?php echo $result['message']; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> E-mail
                    </label>
                    <input type="email" id="email" name="email" required 
                           placeholder="admin@imobiliaria.com"
                           autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="senha">
                        <i class="fas fa-lock"></i> Senha
                    </label>
                    <input type="password" id="senha" name="senha" required 
                           placeholder="••••••••"
                           autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <i class="fas fa-sign-in-alt"></i> Entrar
                </button>
            </form>

            <div class="auth-footer">
                <p>
                    <a href="../public/login.php">
                        <i class="fas fa-arrow-left"></i> Voltar para o site
                    </a>
                </p>
            </div>

            <div class="demo-info" style="margin-top: 20px;">
                <h4><i class="fas fa-info-circle"></i> Dados de acesso</h4>
                <p><strong>E-mail:</strong> admin@imobiliaria.com</p>
                <p><strong>Senha:</strong> admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
