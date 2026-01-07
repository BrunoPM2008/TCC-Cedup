<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "transformFit";

$id = mysqli_connect($servidor, $usuario, $senha, $banco);

mysqli_set_charset($id, "utf8mb4");

if (!$id) {
    die(" Não foi possível conectar ao MySQL: " . mysqli_connect_error());
}
?>
