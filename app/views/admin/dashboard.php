<?php require_once __DIR__.'/layout_admin.php'; ?>

<div class="stats">
    <div class="stat-card">
        <h3>Total de Imóveis</h3>
        <p><?= count(Imovel::all()) ?></p>
    </div>

    <div class="stat-card">
        <h3>Imóveis para Venda</h3>
        <p><?= count(array_filter(Imovel::all(), fn($i)=>$i['finalidade']=='Venda')) ?></p>
    </div>

    <div class="stat-card">
        <h3>Imóveis para Aluguel</h3>
        <p><?= count(array_filter(Imovel::all(), fn($i)=>$i['finalidade']=='Aluguel')) ?></p>
    </div>

    <div class="stat-card">
        <h3>Cidades Atendidas</h3>
        <p><?= count(array_unique(array_column(Imovel::all(),'cidade'))) ?></p>
    </div>
</div>

<div class="table-box">
<h3>Últimos imóveis cadastrados</h3>
<table>
<tr><th>Título</th><th>Cidade</th><th>Finalidade</th></tr>

<?php foreach(array_slice(Imovel::all(),0,5) as $i): ?>
<tr>
<td><?= $i['titulo'] ?></td>
<td><?= $i['cidade'] ?></td>
<td><?= $i['finalidade'] ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</section>
</main>
</div>
</body>
</html>