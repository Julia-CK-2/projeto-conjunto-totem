<?php
session_start();
include './conexao.php';

$cdItem = filter_input(INPUT_POST, 'cd_item', FILTER_VALIDATE_INT);
if ($cdItem === null || $cdItem === false) {
    $cdItem = filter_input(INPUT_GET, 'cd_item', FILTER_VALIDATE_INT);
}

if ($cdItem === null || $cdItem === false || $cdItem <= 0
    || !isset($_SESSION['carrinho'][$cdItem])
) {
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <title>Personalizar pedido</title>
    </head>
    <body>
        <p>Não há nenhum item para personalizar.</p>
        <form method="GET" action="tela_inicio.html">
            <button type="submit" id="voltar">Voltar</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}

$stmt = $pdo->prepare(
    'SELECT cd_ingredientes, nome, preco
     FROM ingredientes
     ORDER BY nome'
);
$stmt->execute();
$ingredientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
$ingredientesPorId = [];

foreach ($ingredientes as $ingrediente) {
    $ingredientesPorId[(int) $ingrediente['cd_ingredientes']] = $ingrediente;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['operacao'], $_POST['cd_ingredientes'])
) {
    $cdIngrediente = filter_input(INPUT_POST, 'cd_ingredientes', FILTER_VALIDATE_INT);
    $operacao = $_POST['operacao'];

    if ($cdIngrediente !== false && isset($ingredientesPorId[$cdIngrediente])) {
        if (!isset($_SESSION['customizacoes'][$cdItem])) {
            $_SESSION['customizacoes'][$cdItem] = [];
        }

        if ($operacao === 'aumentar') {
            $quantidadeAtual = (int) ($_SESSION['customizacoes'][$cdItem][$cdIngrediente] ?? 0);
            $_SESSION['customizacoes'][$cdItem][$cdIngrediente] = $quantidadeAtual + 1;
        } elseif ($operacao === 'diminuir') {
            $quantidadeAtual = (int) ($_SESSION['customizacoes'][$cdItem][$cdIngrediente] ?? 0);

            if ($quantidadeAtual <= 1) {
                unset($_SESSION['customizacoes'][$cdItem][$cdIngrediente]);
            } else {
                $_SESSION['customizacoes'][$cdItem][$cdIngrediente] = $quantidadeAtual - 1;
            }
        }
    }

    header('Location: customizar.php?cd_item=' . $cdItem);
    exit;
}

$stmt = $pdo->prepare('SELECT nome FROM item WHERE cd_item = ?');
$stmt->execute([$cdItem]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header('Location: customPedido.php');
    exit;
}

$nomeItem = htmlspecialchars($item['nome'], ENT_QUOTES, 'UTF-8');
$quantidadeItem = (int) $_SESSION['carrinho'][$cdItem];
$totalAdicionais = 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Personalizar pedido</title>
</head>
<body>
    <h1>Personalizar: <?= $nomeItem ?></h1>
    <?php if (empty($ingredientes)): ?>
        <p>Não há ingredientes disponíveis para customizar o pedido.</p>
    <?php else: ?>
        

    <table border="1">
    <thead>
        <tr>
            <th>Ingrediente</th>
            <th>Preço unitário</th>
            <th>Quantidade</th>
            <th>Total no pedido</th>
        </tr>
    </thead>
<tbody>
        
<?php foreach ($ingredientes as $ingrediente):
    $cdIngrediente = (int) $ingrediente['cd_ingredientes'];
    $nomeIngrediente = htmlspecialchars($ingrediente['nome'], ENT_QUOTES, 'UTF-8');
    $preco = (float) $ingrediente['preco'];
    $quantidade = (int) ($_SESSION['customizacoes'][$cdItem][$cdIngrediente] ?? 0);
    $totalIngrediente = $preco * $quantidade * $quantidadeItem;
    $totalAdicionais += $totalIngrediente;
?>


<tr>
    <td><?= $nomeIngrediente ?></td>
    <td>R$ <?= number_format($preco, 2, ',', '.') ?></td>
    <td>
        <form method="POST" action="customizar.php" style="display:inline;">
            <input type="hidden" name="cd_item" value="<?= $cdItem ?>">
            <input type="hidden" name="cd_ingredientes" value="<?= $cdIngrediente ?>">
            <input type="hidden" name="operacao" value="diminuir">
            <button type="submit" aria-label="Diminuir <?= $nomeIngrediente ?>">-</button>
        </form>



<?php echo $quantidade; ?>
    <form method="POST" action="customizar.php" style="display:inline;">
        <input type="hidden" name="cd_item" value="<?= $cdItem ?>">
        <input type="hidden" name="cd_ingredientes" value="<?= $cdIngrediente ?>">
        <input type="hidden" name="operacao" value="aumentar">
        <button type="submit" aria-label="Aumentar <?= $nomeIngrediente ?>">+</button>
</form>
    </td>
    <td>R$ <?= number_format($totalIngrediente, 2, ',', '.') ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
    
    <p><strong>Total dos adicionais: R$ <?= number_format($totalAdicionais, 2, ',', '.') ?></strong></p>
    <?php endif; ?>

    <div class="container">
        <form method="GET" action="customPedido.php">
            <button type="submit"  id="voltar">Voltar ao pedido</button>
        </form>
        <form method="GET" action="confirmacao_pedido.php">
            <button type="submit">Finalizar</button>
        </form>
    </div>
</body>
</html>
