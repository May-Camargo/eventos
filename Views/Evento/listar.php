<?php

if (empty($eventos)) {
    echo "<p>Nenhum evento encontrado!</p>";
    echo "<a href='View/Evento/cadastrar.php'>Cadastrar</a>";
    return;
}

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><td><a href='View/Evento/cadastrar.php'>Cadastrar</a></td></tr>";
echo "<tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Ações</th></tr>";

foreach ($eventos as $evento) {
    $id = $evento['id'];
    echo "<tr>";
    echo "<td>{$id}</td>";
    echo "<td>{$evento['nome']}</td>";
    echo "<td>{$evento['descricao']}</td>";
    echo "<td>
                <a href='View/Evento/editar.php?id={$id}'>Editar</a> |
                <a href='View/Evento/deletar.php?id={$id}' onclick=\"return confirm('Tem certeza que deseja excluir este evento?')\">Deletar</a>
            </td>";
    echo "</tr>";
}
echo "</table>";
