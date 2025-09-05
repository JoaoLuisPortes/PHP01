<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST["codigo"];
    $nome = $_POST["produto"];
    $validade = $_POST["validade"];
    $preco = $_POST["preco"];

    $pdo = getConnection();
    $sql = "INSERT INTO produtos (codigo, produto, data_validade, preco) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$codigo, $nome, $validade, $preco]);

    echo "Produto cadastrado com sucesso!<br><br>";
    echo "<a href='menu.php'>Voltar ao menu</a>";
    exit;
}
?>

<html>
<head>
    <title>Novo Produto</title>
</head>
<body>
    <h2>Cadastrar Produto</h2>
    <form method="POST">
        Código: <input type="text" name="codigo" required><br><br>
        Produto: <input type="text" name="produto" required><br><br>
        Data de Validade: <input type="text" name="validade"><br><br>
        Preço: <input type="number" step="0.01" name="preco" required><br><br>
        <button type="submit">Cadastrar</button>
    </form>
    <br>
    <a href="menu.php">Voltar ao menu</a>
</body>
</html>