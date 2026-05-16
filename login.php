<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Faça seu Login</h1>
    <form action="login.php" method="POST">
        <input type="text" name="usuario" id="usuario" placeholder="Usuário"><br><br>
        <input type="password" name="senha" id="senha" placeholder="Senha"><br><br>
        <button type="submit" name="botao" value="Logar">Logar</button>
    </form>
    
</body>
</html>

<?php
if ($_POST['botao'] == "Logar") {
include 'conexao.php';

$u = $_POST['usuario'];
$s = sha1 ($_POST['senha']);

$consulta = R::findOne('administradores', 'usuario = "'.$u.'" AND senha = "'.$s.'"');

if ($consulta != null) {
    $_SESSION['status'] = "logado";
    echo "<script>location.href='principal.php'</script>";
}else
echo "Dados de login incorretos!";

}