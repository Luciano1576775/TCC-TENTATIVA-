<form method="GET" action="index.php" class="filtro-box">

    <select name="tipo">
        <option value="">Tipo</option>
        <option value="casa">Casa</option>
        <option value="apartamento">Apartamento</option>
        <option value="terreno">Terreno</option>
    </select>

    <select name="negocio">
        <option value="">Negócio</option>
        <option value="venda">Venda</option>
        <option value="aluguel">Aluguel</option>
    </select>

    <input type="text" name="bairro" placeholder="Bairro">

    <input type="number" name="quartos" placeholder="Quartos">

    <input type="number" name="valor_min" placeholder="Valor mínimo">

    <input type="number" name="valor_max" placeholder="Valor máximo">

    <input type="text" name="busca" placeholder="Buscar por título ou descrição">

    <button type="submit">🔍 Buscar</button>

</form>