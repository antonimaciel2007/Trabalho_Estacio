<?php
require "db.php";
session_start(); 


$logado = isset($_SESSION["usuario_id"]);

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([":id" => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    die("Produto não encontrado!");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?php echo $produto["nome"]; ?></title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<header>
    <h1><?php echo $produto["nome"]; ?></h1>
    <nav>
        <a href="produtos.php">Voltar</a>
    </nav>
</header>

<div class="product-page">
    <img src="<?php echo $produto["imagem"]; ?>">
    <h2><?php echo $produto["nome"]; ?></h2>
    <p><?php echo $produto["descricao"]; ?></p>

    <h3>Preço: R$ <?php echo number_format($produto["preco"], 2, ',', '.'); ?></h3>

    <div class="quantity">
        <label>Quantidade:</label>
        <input type="number" id="quantidade" value="1" min="1">
    </div>

    <br>

    <button class="big-button" onclick="adicionarCarrinho(<?php echo $produto['id']; ?>)">Adicionar ao Carrinho</button>

    <button class="big-button" style="background:#3b82f6;" onclick="finalizarCompra()">
        Finalizar Compra
    </button>
</div>

<script>
const logado = <?php echo $logado ? 'true' : 'false'; ?>;

function adicionarCarrinho(id){
    if(!logado){
        alert("Faça login para adicionar ao carrinho.");
        window.location.href = "login.php";
        return;
    }

    let qtd = parseInt(document.getElementById("quantidade").value);
    let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];

    let item = carrinho.find(p => p.id == id);
    if(item){
        item.quantidade += qtd;
    } else {
        carrinho.push({
            id: id,
            nome: "<?php echo addslashes($produto['nome']); ?>",
            preco: <?php echo $produto['preco']; ?>,
            quantidade: qtd
        });
    }

    localStorage.setItem("carrinho", JSON.stringify(carrinho));
    alert("Adicionado ao carrinho!");
}

function finalizarCompra(){
    if(!logado){
        alert("Faça login para finalizar a compra.");
        window.location.href = "login.php";
        return;
    }

    alert("Compra finalizada com sucesso!");
}
</script>

</body>
</html>
