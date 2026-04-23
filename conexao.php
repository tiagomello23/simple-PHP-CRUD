<?php
$host = "localhost";
$dbname = "sofrimento";
$username = "root";
$password = "";

try {
    // Cria uma nova instância PDO para a conexão com o MySQL
    // O DSN (Data Source Name) especifica o tipo de banco de dados, host e nome do banco
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Define o modo de erro do PDO para lançar exceções em caso de erros
    // Isso facilita a depuração e o tratamento de erros de forma mais robusta
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Em caso de erro na conexão, exibe uma mensagem de erro e encerra o script
    // É crucial não expor detalhes sensíveis do erro em ambientes de produção
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>