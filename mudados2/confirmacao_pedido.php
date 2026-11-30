<?php
session_start();
include './conexao.php';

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

$ingredientesSelecionados = [];
$idsIngredientes = [];

foreach ($_SESSION['customizacoes'] ?? [] as $customizacao) {
    foreach ($customizacao as $cdIngrediente => $quantidade) {
        if ((int) $quantidade > 0) {
            $idsIngredientes[] = (int) $cdIngrediente;
        }
    }
}

$idsIngredientes = array_values(array_unique($idsIngredientes));

if (!empty($idsIngredientes)) {
    $placeholders = implode(', ', array_fill(0, count($idsIngredientes), '?'));
    $stmt = $pdo->prepare(
        "SELECT cd_ingredientes, nome, preco
         FROM ingredientes
         WHERE cd_ingredientes IN ($placeholders)"
    );
    $stmt->execute($idsIngredientes);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ingrediente) {
        $ingredientesSelecionados[(int) $ingrediente['cd_ingredientes']] = $ingrediente;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="confirmacao_pedido.css">
    <title>Confirmação do pedido</title>
</head>
<body>
	
	<div class="trian1"></div>
	
    <h1>Confirmação do pedido</h1>

<?php if (empty($resultados)): ?>
    <p>Não há nenhum pedido para confirmar.</p>
<?php else: ?>
<?php $totalCompra = 0; ?>
    <table border="1">
    <thead>
    <tr>
    <th>Item</th>
    <th>Preço unitário</th>
    <th>Quantidade</th>
    <th>Personalização</th>
    <th>Total</th>
    </tr>
</thead>
<tbody>

<?php foreach ($resultados as $dados):
    $cd = (int) $dados['cd_item'];
    $nome = htmlspecialchars($dados['nome'], ENT_QUOTES, 'UTF-8');
    $preco = (float) $dados['preco'];
    $quantidade = (int) $_SESSION['carrinho'][$cd];
    $totalPersonalizacaoPorUnidade = 0;
    $detalhesPersonalizacao = [];

    foreach ($_SESSION['customizacoes'][$cd] ?? [] as $cdIngrediente => $quantidadeIngrediente) {
        $cdIngrediente = (int) $cdIngrediente;
        $quantidadeIngrediente = (int) $quantidadeIngrediente;

        if ($quantidadeIngrediente > 0 && isset($ingredientesSelecionados[$cdIngrediente])) {
            $ingrediente = $ingredientesSelecionados[$cdIngrediente];
            $totalPersonalizacaoPorUnidade += (float) $ingrediente['preco'] * $quantidadeIngrediente;
            $detalhesPersonalizacao[] = htmlspecialchars($ingrediente['nome'], ENT_QUOTES, 'UTF-8')
                . ' x ' . $quantidadeIngrediente;
        }
    }

    $total = ($preco + $totalPersonalizacaoPorUnidade) * $quantidade;
    $totalCompra += $total;
?>
    <tr>
        <td><?= $nome ?></td>
        <td>R$ <?= number_format($preco, 2, ',', '.') ?></td>
        <td><?= $quantidade ?></td>
        <td><?= empty($detalhesPersonalizacao) ? '-' : implode('<br>', $detalhesPersonalizacao) ?></td>
        <td>R$ <?= number_format($total, 2, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
</tbody>
</table>
<p><strong>Total da compra: R$ <?= number_format($totalCompra, 2, ',', '.') ?></strong></p>

<?php endif; ?>

    <form method="GET" action="customPedido.php">
        <button type="submit" id="voltar">Voltar ao pedido</button>
        <a href="tipo_pagamento.html">Finalizar</a>
    </form>
    
    <div class="trian2"></div>
    
</body>
</html>
