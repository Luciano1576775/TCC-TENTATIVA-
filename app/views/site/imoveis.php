<h1>Buscar imóveis</h1>

<form method="GET">
<input type="hidden" name="url" value="imoveis">

<input name="cidade" placeholder="Cidade">
<select name="tipo">
<option value="">Tipo</option>
<option>Casa</option>
<option>Apartamento</option>
<option>Terreno</option>
<option>Sala comercial</option>
</select>

<select name="finalidade">
<option value="">Finalidade</option>
<option>Venda</option>
<option>Aluguel</option>
</select>

<button>Filtrar</button>
</form>

<hr>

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