<?php require_once __DIR__.'/layout_admin.php'; ?>

<div class="table-box">
<h2>Gerenciar imóveis</h2>

<table>
<tr>
<th>ID</th><th>Título</th><th>Tipo</th><th>Finalidade</th><th>Ações</th>
</tr>

<?php foreach($imoveis as $i): ?>
<tr>
<td><?= $i['id'] ?></td>
<td><?= $i['titulo'] ?></td>
<td><?= $i['tipo'] ?></td>
<td><?= $i['finalidade'] ?></td>
<td>
<a href="?url=editar-imovel&id=<?= $i['id'] ?>">Editar</a> |
<a href="?url=excluir-imovel&id=<?= $i['id'] ?>" onclick="return confirm('Excluir imóvel?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

</section>
</main>
</div>
</body>
</html>