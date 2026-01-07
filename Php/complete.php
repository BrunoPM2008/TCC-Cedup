<?php
include('connection.php');
include("verify.php");

$id_login = $_SESSION['cpf'];
$volume = $_POST['volumeTotal'];
$tempo = $_POST['tempo'];
$id_treino = $_GET['treino'];
$tipo = $_GET['tipo'];

$queryUser = mysqli_query($id, "SELECT * FROM Perfil WHERE cpf_usuario = '$id_login'");
$id_user = mysqli_fetch_array($queryUser);

if (!$id_user) {
    echo "<script>
            alert('Usuário não encontrado!');
            window.location.href = '../dashboard.php';
          </script>";
    exit();
}

$id_perfil = $id_user['id_Perfil'];

// -------------------------
// SOMAR TEMPO AO PERFIL
// -------------------------

$tempoConcluido = $tempo; 

$tempoAtual = $id_user['tempo_Treino']; 

if ($tempoAtual == NULL) {
    $tempoAtual = "00:00:00";
}

$sqlSomarTempo = "
    UPDATE Perfil 
    SET tempo_Treino = ADDTIME('$tempoAtual', '$tempoConcluido')
    WHERE id_Perfil = $id_perfil
";

mysqli_query($id, $sqlSomarTempo);

$sqlInsert = "
    INSERT INTO treino_concluido (id_treino, id_Perfil, tipo) 
    VALUES ($id_treino, $id_perfil, '$tipo')
";

if (mysqli_query($id, $sqlInsert)) {
    $_SESSION['complete'] = "C";
    header("Location: ../complete.php?tempo=$tempo&volume=$volume");
    exit();
} else {
    echo "<script>
            alert('" . mysqli_error($id) . "');            
            window.location.href = '../dashboard.php';
        </script>";
}
?>