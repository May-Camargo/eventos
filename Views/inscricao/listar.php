<?php

if (empty($inscricoes)) {
    echo "<p>Nenhuma inscrição encontrada!</p>";
    echo "<a href='View/Inscricao/cadastrar.php'>Cadastrar</a>";
    return;
}

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><td><a href='View/Inscricao/cadastrar.php'>Cadastrar</a></td></tr>";
echo "<tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ações</th></tr>";

foreach ($inscricoes as $inscricao) {
    $id = $inscricao['id'];
    echo "<tr>";
    echo "<td>{$id}</td>";
    echo "<td>{$inscricao['nome']}</td>";
    echo "<td>{$inscricao['evento']}</td>";
    echo "<td>
                <a href='View/Inscricao/editar.php?id={$id}'>Editar</a> |
                <a href='View/Inscricao/deletar.php?id={$id}' onclick=\"return confirm('Tem certeza que deseja excluir esta inscrição?')\">Deletar</a>
            </td>";
    echo "</tr>";
}
echo "</table>";
