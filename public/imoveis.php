<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/style.css">
<title>Imóveis</title>
</head>
<body>
<div class="container">
<h2>Todos os imóveis</h2>
<div class="cards">
<?php
$sql = $pdo->query("SELECT * FROM imoveis");
foreach($sql as $i){
 echo "<div class='card'>
 <img src='assets/images/{$i['imagem']}'>
 <h3>{$i['titulo']}</h3>
 <p>{$i['cidade']}</p>
 <p><b>{$i['preco']}</b></p>
 <a href='detalhes.php?id={$i['id']}'><button>Ver imóvel</button></a>
 </div>";
}
?>
</div>
</div>
</body>
</html>