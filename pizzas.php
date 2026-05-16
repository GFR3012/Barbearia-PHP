<?php
include 'conexao.php';

if (isset($_GET['delete'])) {
    $pizza = R::load('pizza', $_GET['delete']);
    R::trash($pizza);

    header("Location: pizzas.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {

    $pizza = R::load('pizza', $_POST['id']);

    $pizza->nome = $_POST['nome'];
    $pizza->ingredientes = $_POST['ingredientes'];
    $pizza->preco = $_POST['preco'];
    $pizza->tamanho = $_POST['tamanho'];
    $pizza->observacao = $_POST['observacao'];

    R::store($pizza);

    header("Location: pizzas.php");
    exit;
}

$edit = null;

if (isset($_GET['edit'])) {
    $edit = R::load('pizza', $_GET['edit']);
}


$lista = R::findAll('pizza', ' ORDER BY id ASC ');
?>

<h1>Lista de Pizzas</h1>

<a href="formulario.php">➕ Nova Pizza</a>

<br><br>

<?php if ($edit): ?>

<h2>Editar Pizza</h2>

<form method="POST">

    <input type="hidden" name="id" value="<?= $edit->id ?>">

    <input type="text" name="nome" value="<?= $edit->nome ?>"><br><br>
    <input type="text" name="ingredientes" value="<?= $edit->ingredientes ?>"><br><br>
    <input type="text" name="preco" value="<?= $edit->preco ?>"><br><br>

    <select name="tamanho">
        <option value="Pequena" <?= $edit->tamanho == 'Pequena' ? 'selected' : '' ?>>Pequena</option>
        <option value="Média" <?= $edit->tamanho == 'Média' ? 'selected' : '' ?>>Média</option>
        <option value="Grande" <?= $edit->tamanho == 'Grande' ? 'selected' : '' ?>>Grande</option>
    </select>

    <br><br>

    <textarea name="observacao"><?= $edit->observacao ?></textarea>

    <br><br>

    <button>Salvar</button>

</form>

<hr>

<?php endif; ?>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Ingredientes</th>
        <th>Preço</th>
        <th>Tamanho</th>
        <th>Observação</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($lista as $p): ?>

    <tr>

        <td><?= $p->id ?></td>
        <td><?= $p->nome ?></td>
        <td><?= $p->ingredientes ?></td>
        <td>R$ <?= $p->preco ?></td>
        <td><?= $p->tamanho ?></td>
        <td><?= $p->observacao ?></td>

        <td>

            <a href="pizzas.php?edit=<?= $p->id ?>">✍️ Editar</a>

            |

            <a href="pizzas.php?delete=<?= $p->id ?>"
               onclick="return confirm('Deseja deletar essa pizza?')">
               🗑️ Excluir
            </a>

        </td>

    </tr>

    <?php endforeach; ?>

</table>