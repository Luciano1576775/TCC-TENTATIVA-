<?php
/**
 * Editar Imóvel - Painel Administrativo
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$message = '';
$imovel = null;

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    header('Location: imoveis.php');
    exit;
}

$imovel = $adminController->verImovel($id);

if (!$imovel) {
    header('Location: imoveis.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file upload
    $imagem = null;
    $updateWithImage = false;
    
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../public/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['imagem']['name']);
        $targetPath = $uploadDir . $fileName;
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['imagem']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $targetPath)) {
                $imagem = $fileName;
                $updateWithImage = true;
                
                // Delete old image
                if ($imovel['imagem'] && file_exists($uploadDir . $imovel['imagem'])) {
                    unlink($uploadDir . $imovel['imagem']);
                }
            }
        }
    }
    
    $data = [
        'titulo' => $_POST['titulo'] ?? '',
        'tipo' => $_POST['tipo'] ?? '',
        'preco' => $_POST['preco'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'endereco' => $_POST['endereco'] ?? '',
        'bairro' => $_POST['bairro'] ?? '',
        'cidade' => $_POST['cidade'] ?? '',
        'estado' => $_POST['estado'] ?? '',
        'area' => $_POST['area'] ?? null,
        'quartos' => $_POST['quartos'] ?? 0,
        'banheiros' => $_POST['banheiros'] ?? 0,
        'garagem' => $_POST['garagem'] ?? 0,
        'destaque' => isset($_POST['destaque']),
        'usuario_id' => $_SESSION['user_id']
    ];
    
    $result = $adminController->atualizarImovel($id, $data, $updateWithImage ? $imagem : null);
    $message = $result['message'];
    
    if ($result['success']) {
        header('Location: imoveis.php?success=1');
        exit;
    } else {
        // Refresh the data
        $imovel = $adminController->verImovel($id);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Imóvel - Painel Administrativo</title>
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
                <a href="imoveis.php" class="nav-item active">
                    <i class="fas fa-building"></i>
                    <span>Imóveis</span>
                </a>
                <a href="usuarios.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Usuários</span>
                </a>
                <a href="contatos.php" class="nav-item">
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
            <header class="admin-header">
                <div class="header-left">
                    <h1><i class="fas fa-edit"></i> Editar Imóvel</h1>
                    <p><?php echo htmlspecialchars($imovel['titulo']); ?></p>
                </div>
                <div class="header-right">
                    <a href="imoveis.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </header>

            <div class="form-card">
                <?php if ($message): ?>
                    <div class="alert alert-danger">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="titulo">Título do Imóvel *</label>
                            <input type="text" id="titulo" name="titulo" required 
                                   value="<?php echo htmlspecialchars($imovel['titulo']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="tipo">Tipo de Negócio *</label>
                            <select id="tipo" name="tipo" required>
                                <option value="venda" <?php echo $imovel['tipo'] === 'venda' ? 'selected' : ''; ?>>Venda</option>
                                <option value="aluguel" <?php echo $imovel['tipo'] === 'aluguel' ? 'selected' : ''; ?>>Aluguel</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="preco">Preço (R$) *</label>
                            <input type="text" id="preco" name="preco" required 
                                   value="<?php echo number_format($imovel['preco'], 2, '.', ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="endereco">Endereço *</label>
                            <input type="text" id="endereco" name="endereco" required 
                                   value="<?php echo htmlspecialchars($imovel['endereco']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="bairro">Bairro *</label>
                            <input type="text" id="bairro" name="bairro" required 
                                   value="<?php echo htmlspecialchars($imovel['bairro']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="cidade">Cidade *</label>
                            <input type="text" id="cidade" name="cidade" required 
                                   value="<?php echo htmlspecialchars($imovel['cidade']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select id="estado" name="estado" required>
                                <?php
                                $estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
                                foreach ($estados as $uf): ?>
                                    <option value="<?php echo $uf; ?>" <?php echo $imovel['estado'] === $uf ? 'selected' : ''; ?>><?php echo $uf; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="area">Área (m²)</label>
                            <input type="number" id="area" name="area" 
                                   value="<?php echo $imovel['area'] ?? ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="quartos">Quartos</label>
                            <input type="number" id="quartos" name="quartos" min="0"
                                   value="<?php echo $imovel['quartos']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="banheiros">Banheiros</label>
                            <input type="number" id="banheiros" name="banheiros" min="0"
                                   value="<?php echo $imovel['banheiros']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="garagem">Garagem (vagas)</label>
                            <input type="number" id="garagem" name="garagem" min="0"
                                   value="<?php echo $imovel['garagem']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="imagem">Nova Imagem</label>
                            <input type="file" id="imagem" name="imagem" accept="image/*">
                            <small style="color: #64748b;">Deixe vazio para manter a imagem atual</small>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="destaque" value="1" <?php echo $imovel['destaque'] ? 'checked' : ''; ?>>
                                Marcar como destaque
                            </label>
                        </div>

                        <div class="form-group full-width">
                            <label for="descricao">Descrição</label>
                            <textarea id="descricao" name="descricao" rows="5"><?php echo htmlspecialchars($imovel['descricao']); ?></textarea>
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Salvar Alterações
                        </button>
                        <a href="imoveis.php" class="btn btn-outline" style="margin-left: 10px;">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="../public/assets/js/script.js"></script>
    <script>
        // Price formatting
        document.getElementById('preco').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value) {
                value = (parseFloat(value) / 100).toFixed(2);
                e.target.value = value;
            }
        });
    </script>
</body>
</html>
