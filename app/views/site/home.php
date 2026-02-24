<h1>Imóveis em destaque</h1>

<div class="cards">
<?php foreach($imoveis as $i): ?>
<div class="card">
<img src="/TCC%20TENTATIVA/public/uploads/<?= $i['imagem'] ?>" width="100%">
<h3><?= $i['titulo'] ?></h3>
<p><?= $i['cidade'] ?></p>
<p><?= $i['finalidade'] ?> - <?= $i['tipo'] ?></p>
<p><b>R$ <?= $i['preco'] ?></b></p>
<a href="?url=detalhe&id=<?= $i['id'] ?>">Ver detalhes</a>
</div>
<?php endforeach; ?>
</div>