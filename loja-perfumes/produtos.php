<?php
require "db.php";

$categoria = $_GET["categoria"] ?? "";
$marca     = $_GET["marca"] ?? "";

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($categoria !== "" && $categoria !== "todos") {
    $sql .= " AND categoria = :categoria";
    $params[":categoria"] = $categoria;
}

if ($marca !== "") {
    $sql .= " AND marca LIKE :marca";
    $params[":marca"] = "%$marca%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<header>
    <h1>Produtos</h1>
    <nav>
        <a href="home.php">Home</a>
    </nav>
</header>

<div class="container">

    <div class="filters">
        <button onclick="window.location.href='produtos.php'">Todos</button>
        <button onclick="window.location.href='produtos.php?categoria=masculino'">Masculino</button>
        <button onclick="window.location.href='produtos.php?categoria=feminino'">Feminino</button>
        <button onclick="window.location.href='carrinho.php'">Carrinho</button>

    </div>

    <div class="products">
        <?php foreach ($produtos as $p): ?>
            <div class="card">
                <img src="<?php echo $p['imagem']; ?>">
                <h3><?php echo $p['nome']; ?></h3>
                <p><?php echo $p['descricao']; ?></p>
                <p><strong>R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></strong></p>

                <button onclick="window.location.href='produto.php?id=<?php echo $p['id']; ?>'">
                    Comprar
                </button>
            </div>
        <?php endforeach; ?>
    </div>

</div>
<footer>
    <div class="footer-content">
        <p>&copy; 2025 - Todos os direitos reservados a empresa ɴᴏɪʀ</p>
        <ul class="footer-links">
            <li><a href="home.php">Home</a></li>
            <li><a href="#">Contato: +55(67)99130-0068</a></li>
        </ul>
    </div>
 </footer>

</body>
</html>
