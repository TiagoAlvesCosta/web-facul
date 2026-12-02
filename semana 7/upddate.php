<?php
$servername = "localhost"; // define o endereço de acesso do MySQL: equipamento local 
$username = "root";        // define o usuário de BD para acesso: root é o usuário padrão
$password = "";            // define a senha de acesso do usuário: padrão é senha vazia
$dbname = "minhaBase";     // define a base de dados a ser acessada

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica se a criação da conexão foi bem sucedida
if ($conn -> connect_error) {
    die("Falha de conexao: " . $conn -> connect_error);
}

// Cria o comando SQL adequado para o UPDATE
$sql = "UPDATE minhaTabela SET sobrenome = 'Alencar' WHERE id=1";

// Executa e testa se o comando foi bem sucedido
if ($conn -> query($sql)  === TRUE) {
    echo "Registro atualizado com sucesso.";
} else {
    echo "Erro ao atualizar registro: " . $conn -> error;
}

$conn -> close();  // Encerra a conexão com o BD
?>