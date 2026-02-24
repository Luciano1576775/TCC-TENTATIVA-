<?php
require_once __DIR__ . '/../config/db.php';

$usuario = 'admin';
$senha_teste = '123456';

$stmt = $pdo->prepare("SELECT * FROM admins WHERE usuario = ?");
$stmt->execute([$usuario]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";

if(!$admin){
    echo "❌ Usuário não encontrado\n";
    exit;
}

echo "Usuário encontrado:\n";
print_r($admin);

echo "\nSenha digitada: $senha_teste\n";
echo "Hash no banco: " . $admin['senha'] . "\n\n";

if(password_verify($senha_teste, $admin['senha'])){
    echo "✅ PASSWORD_VERIFY = TRUE (senha correta)\n";
} else {
    echo "❌ PASSWORD_VERIFY = FALSE (senha NÃO bate)\n";
}

echo "</pre>";