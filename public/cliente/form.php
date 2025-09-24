<form method="POST" action="/MVC/index.php?param=alunos/inserir">
    <label>Nome: </label>
    <input type="text" name="nome"
    value="<?= ($parametro != null) ? $parametro[0]["nome"] : "" ?>" />
    <br />
    <?php
    if ($parametro != null){
        ?>
        <input type="hidden" name="id" value="<?= $parametro[0]["id"] ?>" />
        <?php
    }
    ?>
    <input type="submit" value="enviar" />
</form>