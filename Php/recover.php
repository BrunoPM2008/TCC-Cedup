<?php
include ("connection.php");
session_start();

$email = $_POST['email'];
$sql = "SELECT * FROM usuario WHERE email = '".$_POST['email']."'"; 
    $res = mysqli_query($id, $sql);
    $linha = mysqli_num_rows($res);

if($linha > 0 && filter_var($email, FILTER_VALIDATE_EMAIL)) {

$novasenha = substr(md5(time()), 0, length: 6);
$novasenhacript = md5($novasenha);

$sql = "UPDATE usuario SET senha = '$novasenhacript' WHERE email = '$email'";
$res = mysqli_query($id, $sql);

    $_SESSION['nova_senha'] = $novasenha;
    $_SESSION['email'] = $email;
}else{
        $_SESSION['login_error'] = "Email invalido!";
        header("Location: ../login.php");
}
?>

<script type="text/javascript"src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

<script defer>
emailjs.init({
    publicKey: "r4HC0Lqq0399DoDeU",
});

// Sintaxe corrigida
emailjs.send("service_01v4eum", "template_ffm47f8", {
    subject: "Sua nova senha é: <?php echo $_SESSION['nova_senha']; ?>",
    name: "TransformFit",
    message: "Sua nova senha: <?php echo $_SESSION['nova_senha']; ?>",
    email: "<?php echo $_SESSION['email']; ?>",
})
.then(function(response) {
    alert("Sua senha foi alterada com sucesso verificar sua caixa de entrada no Email!");
    window.location.href = '../login.php?success=1';
}, function(error) {
    alert('Erro ao enviar email: ' + JSON.stringify(error));
    window.location.href = '../login.php';
});
</script>

    <!DOCTYPE html>
<html lang="pt-Br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- Fim -->
    <link rel="shortcut icon" href="../Images/Logo.png" type="image/x-icon">
    <title>Editado com sucesso</title>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            title: "Senha alterada com sucesso!",
            icon: "success",
            denyButtonText: "Cancelar",
            background: "#0C0E11",
            color: "#fff",
            confirmButtonText: "Voltar",
            customClass: {
                confirmButton: 'ConfirmPop',
            }
        }).then(() => {
            window.location.href = '../login.php'
        });
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #0B0E0F;
        }

        .ConfirmPop {
            background: transparent !important;
            border: 1px solid greenyellow;
            font-weight: 600 !important;
            transition: 0.3s !important;

            &:hover {
                box-shadow: 0px 0px 10px greenyellow;
            }
        }
    </style>
</body>

</html>