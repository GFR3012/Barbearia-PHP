<?php
include 'conexao.php';

$nome = $_POST['nome'] ?? '';
$ingredientes = $_POST['ingredientes'] ?? '';
$preco = $_POST['preco'] ?? '';
$tamanho = $_POST['tamanho'] ?? '';
$observacao = $_POST['observacao'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (
        !empty($nome) &&
        !empty($ingredientes) &&
        !empty($preco) &&
        !empty($tamanho)
    ) {

        $pizza = R::dispense('pizza');

        $pizza->nome = $nome;
        $pizza->ingredientes = $ingredientes;
        $pizza->preco = $preco;
        $pizza->tamanho = $tamanho;
        $pizza->observacao = $observacao;

        R::store($pizza);

        header("Location: pizzas.php");
        exit;
    }
}
?>

<h1>Nova Pizza</h1>

<form method="POST">

    <input type="text" name="nome" placeholder="Nome"><br><br>
    <input type="text" name="ingredientes" placeholder="Ingredientes"><br><br>
    <input type="text" name="preco" placeholder="Preço"><br><br>

    <select name="tamanho">
        <option value="">Tamanho</option>
        <option value="Pequena">Pequena</option>
        <option value="Média">Média</option>
        <option value="Grande">Grande</option>
    </select>

    <br><br>

    <textarea name="observacao" placeholder="Observação"></textarea>

    <br><br>

    <button>Cadastrar</button>

</form>

<br>

<a href="pizzas.php">Ver pizzas</a>