<?php
?>

<html>
<body>
    <form action="processar_cadastro.php" method="POST">
        <label>Nome</label>
        <input type="text" name="nome" placeholder="Nome do projeto">

        <label>Descricao</label>
        <input type="text" name="desc" placeholder="Descrição do projeto">

        <label>Status</label>
        <input type="text" name="status" placeholder="Status">

        <button type="submit">Enviar</button>
    </form>
</body>
</html>