<?php
// Conexão com o BD
$servername = "localhost";  //define o endereço de acesso do MySQL: equipamento local
$username = "root";  //define o usuario de BD para acesso: root é o usuario padrao
$password = "";  //define a senha de acesso do usuario: padrao é senha vazia
$dbname = "minhaBase";  //define a base de dados a ser acessada


// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica se a criação da conexão foi bem sucedida
if (!$conn) {  //Se a criação nao foi criada, encerra a execução do PHP com a mensagem de erro
  die("Falha na conexão: " . mysqli_connect_error());
}
  echo "Conexão bem sucedida!";

?>