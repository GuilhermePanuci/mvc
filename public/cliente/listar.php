<a href="/MVC/alunos/formulario">Cadastrar</a>
<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Ações</th>
    </tr>
<?php
foreach($parametro as $p){
    ?>
    <tr>
        <td><?= $p["id"] ?></td>
        <td><?= $p["nome"] ?></td>
        <td>
            <a href="/MVC/alunos/formularioalterar?id=<?= $p["id"] ?>">Alterar</a> |
            <a href="/MVC/alunos/deletar?id=<?= $p["id"] ?>">Deletar</a>
        </td>
    </tr>
    <?php
}
?>
</table>
