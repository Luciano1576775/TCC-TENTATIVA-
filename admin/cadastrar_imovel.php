<?php
/**
 * Cadastrar Novo Imóvel - Painel Administrativo
 */

require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

session_start();

$authController = new AuthController();
$authController->requireAdmin();

$adminController = new AdminController();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file upload
    $imagem = null;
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
    
    $result = $adminController->criarImovel($data, $imagem);
    $message = $result['message'];
    
    if ($result['success']) {
        header('Location: imoveis.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Imóvel - Painel Administrativo</title>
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
                    <h1><i class="fas fa-plus-circle"></i> Novo Imóvel</h1>
                    <p>Cadastre um novo imóvel no sistema</p>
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
                                   placeholder="Ex: Apartamento 2 Quartos no Centro"
                                   value="<?php echo isset($_POST['titulo']) ? htmlspecialchars($_POST['titulo']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="tipo">Tipo de Negócio *</label>
                            <select id="tipo" name="tipo" required>
                                <option value="">Selecione...</option>
                                <option value="venda" <?php echo (isset($_POST['tipo']) && $_POST['tipo'] === 'venda') ? 'selected' : ''; ?>>Venda</option>
                                <option value="aluguel" <?php echo (isset($_POST['tipo']) && $_POST['tipo'] === 'aluguel') ? 'selected' : ''; ?>>Aluguel</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="preco">Preço (R$) *</label>
                            <input type="text" id="preco" name="preco" required 
                                   placeholder="Ex: 450000.00"
                                   value="<?php echo isset($_POST['preco']) ? htmlspecialchars($_POST['preco']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="endereco">Endereço *</label>
                            <input type="text" id="endereco" name="endereco" required 
                                   placeholder="Rua, número"
                                   value="<?php echo isset($_POST['endereco']) ? htmlspecialchars($_POST['endereco']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="bairro">Bairro *</label>
                            <input type="text" id="bairro" name="bairro" required 
                                   placeholder="Ex: Centro"
                                   value="<?php echo isset($_POST['bairro']) ? htmlspecialchars($_POST['bairro']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="cidade">Cidade *</label>
                            <input type="text" id="cidade" name="cidade" required 
                                   placeholder="Ex: São Paulo"
                                   value="<?php echo isset($_POST['cidade']) ? htmlspecialchars($_POST['cidade']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select id="estado" name="estado" required>
                                <option value="">Selecione...</option>
                                <option value="AC">Acre</option>
                                <option value="AL">Alagoas</option>
                                <option value="AP">Amapá</option>
                                <option value="AM">Amazonas</option>
                                <option value="BA">Bahia</option>
                                <option value="CE">Ceará</option>
                                <option value="DF">Distrito Federal</option>
                                <option value="ES">Espírito Santo</option>
                                <option value="GO">Goiás</option>
                                <option value="MA">Maranhão</option>
                                <option value="MT">Mato Grosso</option>
                                <option value="MS">Mato Grosso do Sul</option>
                                <option value="MG">Minas Gerais</option>
                                <option value="PA">Pará</option>
                                <option value="PB">Paraíba</option>
                                <option value="PR">Paraná</option>
                                <option value="PE">Pernambuco</option>
                                <option value="PI">Piauí</option>
                                <option value="RJ">Rio de Janeiro</option>
                                <option value="RN">Rio Grande do Norte</option>
                                <option value="RS">Rio Grande do Sul</option>
                                <option value="RO">Rondônia</option>
                                <option value="RR">Roraima</option>
                                <option value="SC">Santa Catarina</option>
                                <option value="SP" selected>São Paulo</option>
                                <option value="SE">Sergipe</option>
                                <option value="TO">Tocantins</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="area">Área (m²)</label>
                            <input type="number" id="area" name="area" 
                                   placeholder="Ex: 85"
                                   value="<?php echo isset($_POST['area']) ? htmlspecialchars($_POST['area']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="quartos">Quartos</label>
                            <input type="number" id="quartos" name="quartos" min="0"
                                   placeholder="0"
                                   value="<?php echo isset($_POST['quartos']) ? htmlspecialchars($_POST['quartos']) : '0'; ?>">
                        </div>

                        <div class="form-group">
                            <label for="banheiros">Banheiros</label>
                            <input type="number" id="banheiros" name="banheiros" min="0"
                                   placeholder="0"
                                   value="<?php echo isset($_POST['banheiros']) ? htmlspecialchars($_POST['banheiros']) : '0'; ?>">
                        </div>

                        <div class="form-group">
                            <label for="garagem">Garagem (vagas)</label>
                            <input type="number" id="garagem" name="garagem" min="0"
                                   placeholder="0"
                                   value="<?php echo isset($_POST['garagem']) ? htmlspecialchars($_POST['garagem']) : '0'; ?>">
                        </div>

                        <div class="form-group">
                            <label for="imagem">Imagem</label>
                            <input type="file" id="imagem" name="imagem" accept="image/*">
                            <small style="color: #64748b;">Formatos: JPG, PNG, GIF, WebP. Tamanho máximo: 2MB</small>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="destaque" value="1">
                                Marcar como destaque
                            </label>
                        </div>

                        <div class="form-group full-width">
                            <label for="descricao">Descrição</label>
                            <textarea id="descricao" name="descricao" rows="5" 
                                      placeholder="Descreva as características do imóvel..."><?php echo isset($_POST['descricao']) ? htmlspecialchars($_POST['descricao']) : ''; ?></textarea>
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Salvar Imóvel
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
