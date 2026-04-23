<?php
require_once "conexao.php";

$nome = $_POST["nome"];
$descricao = $_POST["desc"];
$status = $_POST["status"];

if (!isset($nome) || !isset($descricao) || !isset($status)) {
    echo "morra";
    header("cadastrar_projeto.php");
}

try {
    $sql = "INSERT INTO projetos (nome, descricao, status) VALUES (:nome, :descricao, :statu)";

    //Pré-processa a query de inserção
    $stmt = $pdo->prepare($sql);

    //Executa os dados 
    $stmt->execute([
        'nome' => $nome,
        'descricao' => $descricao,
        'statu' => $status
    ]);

    // Exibe uma mensagem de sucesso no cadastro (apenas para depuração, remover depois que implementar as outras etapas)
    header("Location: cadastrar_projeto.php?sucesso=1");
    exit;
} catch (PDOException $e) {
    echo "morraa";
    header("cadastrar_projeto.php");
}

?>