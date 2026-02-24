<?php require_once __DIR__.'/layout_admin.php'; ?>

<div class="form-box">
<h2>Editar Imóvel</h2>

<form method="POST" action="?url=atualizar-imovel">
<input type="hidden" name="id" value="<?= $imovel['id'] ?>">

<input name="titulo" value="<?= $imovel['titulo'] ?>">
<textarea name="descricao"><?= $imovel['descricao'] ?></textarea>

<input name="tipo" value="<?= $imovel['tipo'] ?>">
<input name="finalidade" value="<?= $imovel['finalidade'] ?>">
<input name="preco" value="<?= $imovel['preco'] ?>">
<input name="cidade" value="<?= $imovel['cidade'] ?>">

<button>Atualizar imóvel</button>
</form>
</div>

</section>
</main>
</div>
</body>
</html>