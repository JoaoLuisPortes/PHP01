<?php
require_once "db.php";
$pdo = getConnection();

$sql = "SELECT * FROM produtos";
$stmt = $pdo->query($sql);
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lista de Produtos</title>
</head>
<body>
    <h2>Produtos Cadastrados</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Código</th>
            <th>Produto</th>
            <th>Validade</th>
            <th>Preço</th>
        </tr>
        <?php foreach ($produtos as $p): ?>
        <tr>
            <td><?php echo $p["codigo"]; ?></td>
            <td><?php echo $p["produto"]; ?></td>
            <td><?php echo $p["data_validade"]; ?></td>
            <td><?php echo $p["preco"]; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="menu.php">Voltar ao menu</a>
</body>
</html>
