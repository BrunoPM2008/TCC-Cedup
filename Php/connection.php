<?php
// Dados de conexão do ByetHost
$servidor = "sql305.byethost7.com";     // Host MySQL
$usuario  = "b7_40394159";              // Usuário MySQL
$senha    = "9cgv42m3";           // Substitua pela senha real do MySQL
$banco    = "b7_40394159_transformFit"; // Nome do banco (criado no painel)

$id = mysqli_connect($servidor, $usuario, $senha, $banco);

mysqli_set_charset($id, "utf8mb4");

if (!$id) {
    die(" Não foi possível conectar ao MySQL: " . mysqli_connect_error());
}else{
}

mysqli_set_charset($id, "utf8mb4");

?>
