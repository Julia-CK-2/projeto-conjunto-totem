<?php
include './conexao.php';

$sql = "SELECT cd_item, nome, preco FROM item";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1'>";
echo "<tr><td>Codigo</td><td>Itens</td><td>Preco</td></tr>";

foreach ($itens as $item) {
    echo "<tr>"
       . "<td>" . htmlspecialchars($item["cd_item"]) . "</td>"
       . "<td>" . htmlspecialchars($item["nome"]) . "</td>"
       . "<td>R$ " . number_format((float)$item["preco"], 2, ',', '.') . "</td>"
       . "</tr>";
}

echo "</table>";
?>
