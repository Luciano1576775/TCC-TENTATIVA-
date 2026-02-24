<?php
include '../config/db.php';
$id = $_GET['id'];
$sql = $pdo->prepare("SELECT * FROM imoveis WHERE id=?");
$sql->execute([$id]);
$i = $sql->fetch();
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/style.css">
<title><?php echo $i['titulo']; ?></title>
</head>
<body>
<div class="container">
<img src="assets/images/<?php echo $i['imagem']; ?>" style="max-width:400px">
<h2><?php echo $i['titulo']; ?></h2>
<p><?php echo $i['descricao']; ?></p>
<p><b><?php echo $i['preco']; ?></b></p>
<p><?php echo $i['cidade']; ?></p>
</div>
</body>
</html>