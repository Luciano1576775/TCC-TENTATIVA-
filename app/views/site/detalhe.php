<div class="detalhe">
<h1><?= $imovel['titulo'] ?></h1>

<img src="/TCC%20TENTATIVA/public/uploads/<?= $imovel['imagem'] ?>">

<p><b>Cidade:</b> <?= $imovel['cidade'] ?></p>
<p><b>Tipo:</b> <?= $imovel['tipo'] ?></p>
<p><b>Finalidade:</b> <?= $imovel['finalidade'] ?></p>
<p><b>Preço:</b> R$ <?= $imovel['preco'] ?></p>

<p><?= $imovel['descricao'] ?></p>

<a href="?url=imoveis" class="hero-btn">Voltar</a>
</div>