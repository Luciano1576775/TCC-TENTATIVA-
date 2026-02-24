<?php require_once __DIR__.'/layout_admin.php'; ?>

<div class="form-box">
<h2>Cadastrar Imóvel</h2>

<form method="POST" action="?url=salvar-imovel" enctype="multipart/form-data">
<input name="titulo" placeholder="Título" required>
<textarea name="descricao" placeholder="Descrição"></textarea>

<select name="tipo">
<option>Casa</option>
<option>Apartamento</option>
<option>Terreno</option>
<option>Sala comercial</option>
</select>

<select name="finalidade">
<option>Venda</option>
<option>Aluguel</option>
</select>

<input name="preco" placeholder="Preço">
<input name="cidade" placeholder="Cidade">

<input type="file" name="imagem" required>

<button>Salvar imóvel</button>
</form>
</div>

</section>
</main>
</div>
</body>
</html>