<?php session_start(); 
if (@$_SESSION['status']== "") {
    echo "Voce nao tem acesso a esta pagina, faça login para acessar!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    parabens, você fez login com sucesso!
</body>
</html>