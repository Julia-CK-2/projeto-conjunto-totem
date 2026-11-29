<?php
session_start();

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

include './conexao.php';

// Adiciona um item ao carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['adicionar'])
) {
    $cdItem = filter_input(INPUT_POST, 'cd_item', FILTER_VALIDATE_INT);

    if ($cdItem !== false) {
        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }

        if (!isset($_SESSION['carrinho'][$cdItem])) {
            $_SESSION['carrinho'][$cdItem] = 1;
        } else {
            $_SESSION['carrinho'][$cdItem]++;
        }
    }

    header('Location: customPedido.php');
    exit;
}

// Aumenta ou diminui um item já no carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['operacao'], $_POST['cd_item'])
) {
    $cdItem = filter_input(INPUT_POST, 'cd_item', FILTER_VALIDATE_INT);
    $operacao = $_POST['operacao'];

    if ($cdItem !== false && isset($_SESSION['carrinho'][$cdItem])) {
        if ($operacao === 'aumentar') {
            $_SESSION['carrinho'][$cdItem]++;
        }

        if ($operacao === 'diminuir') {
            $_SESSION['carrinho'][$cdItem]--;

            if ($_SESSION['carrinho'][$cdItem] <= 0) {
                unset($_SESSION['carrinho'][$cdItem]);
            }
        }
    }

    header('Location: customPedido.php');
    exit;
}

$resultados = [];

if (!empty($_SESSION['carrinho'])) {
    $ids = array_keys($_SESSION['carrinho']);
    $placeholders = implode(', ', array_fill(0, count($ids), '?'));

    $sql = "SELECT cd_item, nome, preco
            FROM item
            WHERE cd_item IN ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Seu pedido</title>
</head>
<body>
    <h1>Seu pedido</h1>

    <?php if (empty($resultados)): ?>
        <p>Não há nenhum pedido.</p>
    <?php else: ?>
<table border="1">
<thead>
<tr>
<th>Código</th>
<th>Item</th>
<th>Preço unitário</th>
<th>Quantidade</th>
<th>Total</th>

</tr>
</thead>
<tbody>
<?php $totalCompra = 0; ?>

<?php foreach ($resultados as $dados):
$cd = (int) $dados['cd_item'];
$nome = htmlspecialchars($dados['nome']);
$preco = (float) $dados['preco'];
$quantidade = (int) $_SESSION['carrinho'][$cd];
$total = $preco * $quantidade;
    $totalCompra += $total;
?>
    <tr>
    <td><?= $cd ?></td>
    <td><?= $nome ?></td>
    <td>R$ <?= number_format($preco, 2, ',', '.') ?></td>
    <td>
    <form method="POST" style="display:inline;">
    <input type="hidden"
        name="cd_item"
        value="<?= $cd ?>">
        <input type="hidden"
        name="operacao"
        value="diminuir">
        <button type="submit">-</button>
    </form>

    <?= $quantidade ?>

<form method="POST" style="display:inline;">
<input type="hidden"
name="cd_item"
value="<?= $cd ?>">
    <input type="hidden"
name="operacao"
value="aumentar">
    <button type="submit">+</button>
</form>
</td>
    <td>R$ <?= number_format($total, 2, ',', '.') ?></td>
    <td>
    <form method="POST"
        action="customizar.php"
        style="display:inline;">

    <input type="hidden"
        name="cd_item"
    value="<?= $cd ?>">
    <button type="submit">Customizar</button>
    </form>
    </td>
    </tr>
    <?php endforeach ?>
    </tbody>
    </table>
<p><strong>Total da compra: R$ <?= number_format($totalCompra, 2, ',', '.') ?></strong></p>

    <?php endif ?>

    <div class="container">
    <form method="POST" action="tela_inicio.html">
    <button type="submit">Cancelar</button>
    </form>

    <form method="POST" action="confirmacao_pedido.php">
            <button type="submit">Finalizar</button>
        </form>
    </div>
</body>
</html>
