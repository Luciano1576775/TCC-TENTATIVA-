<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = trim($_POST['senha'] ?? '');

    if($usuario && $senha){

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE usuario = :usuario LIMIT 1");
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
        $stmt->execute();

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if($admin){
            if(password_verify($senha, $admin['senha'])){
                $_SESSION['admin'] = $admin['id'];
                $_SESSION['nivel'] = $admin['nivel'];

                header("Location: dashboard.php");
                exit;
            } else {
                $erro = "Senha inválida";
            }
        } else {
            $erro = "Usuário não encontrado";
        }

    } else {
        $erro = "Preencha todos os campos";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="css/admin.css">
</head>

<body class="login-page">

<form method="POST" class="login-box">
<h2>Painel Administrativo</h2>

<?php if(isset($erro)): ?>
<p class="erro"><?= $erro ?></p>
<?php endif; ?>

<input type="text" name="usuario" placeholder="Usuário" autocomplete="off" required>
<input type="password" name="senha" placeholder="Senha" required>

<button type="submit">Entrar</button>
</form>

</body>
</html>