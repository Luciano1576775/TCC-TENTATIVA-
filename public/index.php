<?php
// Conexão com o banco imobiliaria
$conn = new mysqli('localhost', 'root', '', 'imobiliaria');
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Captura os filtros do formulário (se enviados)
$negocio = $_GET['negocio'] ?? '';
$bairro  = $_GET['bairro'] ?? '';
$quartos = $_GET['quartos'] ?? '';
$valor_min = $_GET['valor_min'] ?? '';
$valor_max = $_GET['valor_max'] ?? '';
$busca_texto = $_GET['busca_texto'] ?? '';

// Monta a query base
$sql = "SELECT * FROM imoveis WHERE 1=1";

// Aplica filtros se preenchidos
if ($negocio !== '') {
    $sql .= " AND negocio = '" . $conn->real_escape_string($negocio) . "'";
}
if ($bairro !== '') {
    $sql .= " AND bairro = '" . $conn->real_escape_string($bairro) . "'";
}
if ($quartos !== '') {
    $sql .= " AND quartos = '" . $conn->real_escape_string($quartos) . "'";
}
if ($valor_min !== '') {
    $sql .= " AND valor >= " . floatval($valor_min);
}
if ($valor_max !== '') {
    $sql .= " AND valor <= " . floatval($valor_max);
}
if ($busca_texto !== '') {
    $sql .= " AND (titulo LIKE '%" . $conn->real_escape_string($busca_texto) . "%' 
                  OR descricao LIKE '%" . $conn->real_escape_string($busca_texto) . "%')";
}

// Executa a query
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Imobiliária Fayzer</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .imovel { border: 1px solid #ccc; padding: 10px; margin: 10px; }
        form input, form select { margin: 5px; }
    </style>
</head>
<body>
    <h1>Imóveis disponíveis</h1>

    <!-- Formulário de busca -->
    <form method="GET" action="">
        <select name="negocio">
            <option value="">Tipo</option>
            <option value="aluguel" <?php if($negocio=='aluguel') echo 'selected'; ?>>Aluguel</option>
            <option value="venda" <?php if($negocio=='venda') echo 'selected'; ?>>Venda</option>
        </select>

        <input type="text" name="bairro" placeholder="Bairro" value="<?php echo htmlspecialchars($bairro); ?>">
        <input type="number" name="quartos" placeholder="Quartos" value="<?php echo htmlspecialchars($quartos); ?>">
        <input type="number" step="0.01" name="valor_min" placeholder="Valor mínimo" value="<?php echo htmlspecialchars($valor_min); ?>">
        <input type="number" step="0.01" name="valor_max" placeholder="Valor máximo" value="<?php echo htmlspecialchars($valor_max); ?>">
        <input type="text" name="busca_texto" placeholder="Buscar por título ou descrição" value="<?php echo htmlspecialchars($busca_texto); ?>">
        <button type="submit">🔍 Buscar</button>
    </form>

    <?php
    if ($result && $result->num_rows > 0) {
        while ($imovel = $result->fetch_assoc()) {
            // Campos com fallback para evitar warnings
            $neg = ucfirst($imovel['negocio'] ?? 'Indefinido');
            $bairro = htmlspecialchars($imovel['bairro'] ?? 'Indefinido');
            $quartos = $imovel['quartos'] ?? '0';
            $valor = number_format($imovel['valor'] ?? 0, 2, ',', '.');
            $titulo = htmlspecialchars($imovel['titulo'] ?? 'Sem título');
            $descricao = htmlspecialchars($imovel['descricao'] ?? '');
    ?>
            <div class="imovel">
                <h2><?php echo $titulo; ?></h2>
                <p><?php echo $descricao; ?></p>
                <p><strong>Tipo:</strong> <?php echo $neg; ?></p>
                <p><strong>Bairro:</strong> <?php echo $bairro; ?></p>
                <p><strong>Quartos:</strong> <?php echo $quartos; ?></p>
                <p><strong>Valor:</strong> R$ <?php echo $valor; ?></p>
                <a href="detalhes.php?id=<?php echo $imovel['id'] ?? 0; ?>">Ver detalhes</a>
            </div>
    <?php
        }
    } else {
        echo "<p>Nenhum imóvel encontrado.</p>";
    }

    $conn->close();
    ?>

    <footer>
        <p>© 2026 Imobiliária Fayzer - Sistema TCC</p>
    </footer>
</body>
</html>