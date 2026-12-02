<?php
$servername = "localhost"; // define o endereço de acesso do MySQL: equipamento local 
$username = "root";        // define o usuário de BD para acesso: root é o usuário padrão
$password = "";            // define a senha de acesso do usuário: padrão é senha vazia
$dbname = "minhaBase";     // define a base de dados a ser acessada

// Cria conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica se a criação da conexão foi bem-sucedida
if ($conn -> connect_error) {
    die("Falha de conexão: " . $conn -> connect_error);
}

// Cria o comando SQL adequado para o SELECT
$sql = "SELECT id, nome, sobrenome FROM minhaTabela";
$result = $conn -> query($sql);  // Executa o comando SQL

if ($result -> num_rows > 0) {  // Verifica se sao retornadas linhas
    // Exibe os dados de cada linha retornada
    while($row = $result -> fetch_assoc()) {
        echo "id: " . $row["id"] . " - Nome: " . $row["nome"]. " " . $row["sobrenome"] . "";
    }
} else {
    echo "Nao foram retornados registros.";  // Nao ha linhas (registros) retornados
}

$conn -> close();  // Encerr conexao com o BD

?>