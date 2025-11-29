<?php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Carrinho - NOIR</title>
    <link rel="stylesheet" href="CSS/style.css"> 
    <style>
        
        html {
            height: 100%; 
        }
        body {
            min-height: 100vh; 
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;  
            margin: 0; 
            padding: 20px 0; 
        }
        footer {
            background-color: #000000de !important; 
            color: #ffffff !important;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            margin-top: auto; 
        }

        
        #total-carrinho {
            font-size: 18px;
            font-weight: bold;
            color: #8a8080e3 !important;
            margin: 20px 0;
            text-align: center;
        }

       
        .products {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: #535151ff;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(119, 108, 108, 0.1);
            text-align: center;
        }
        .card h3 {
            margin: 10px 0 5px;
            color: #a19595ff;
        }
        .card p {
            font-size: 14px;
            color: #c5c1c1ff;
        }
    </style>
</head>
<body>

  
    <header class="topbar">
        <h1>ɴᴏɪʀ</h1>
        <nav class="menu">
            <a>Seja bem vindo</a>
            <span id="nomeUsuario"></span>
            <a href="produtos.php?categoria=masculino">Masculino</a>
            <a href="produtos.php?categoria=feminino">Feminino</a>
            <button class="button-style" onclick="logout()">Logout</button>
            <button class="button-style" onclick="window.location.href='produtos.php'">Produtos</button>
        </nav>
    </header>

    
    <div class="main-content">
        <h2 class="section-title">Seu Carrinho</h2>
        <div id="carrinho-itens" class="products">
        </div>
        <p id="total-carrinho">Total: R$ 0,00</p>
        <div style="text-align: center;">
            <button onclick="finalizarCompra()">Finalizar Compra</button>
            <button onclick="limparCarrinho()">Limpar Carrinho</button>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 - Todos os direitos reservados a empresa NOIR.</p>
            <ul class="footer-links">
                <li><a href="home.php">Home</a></li>
                <li><a href="#">Contato: +55(67)99130-0068</a></li>
            </ul>
        </div>
    </footer>

    <?php
session_start();
?>
<script>

let logadoPHP = <?php echo isset($_SESSION["usuario_id"]) ? 'true' : 'false'; ?>;


document.getElementById("nomeUsuario").textContent =
    <?php echo isset($_SESSION["usuario_nome"]) ? json_encode($_SESSION["usuario_nome"]) : '""'; ?>;


function logout() {
    window.location.href = "logout.php"; 
}


function limparCarrinho() {
    localStorage.removeItem("carrinho");
    carregarCarrinho();
    alert("Carrinho limpo!");
}


function finalizarCompra() {
    if (!logadoPHP) {
        alert("Você precisa fazer login para finalizar a compra!");
        window.location.href = "login.php";
        return;
    }

    alert("Compra finalizada com sucesso!");
    limparCarrinho();
}


function carregarCarrinho() {
    let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
    let container = document.getElementById("carrinho-itens");
    container.innerHTML = "";
    let total = 0;

    if (carrinho.length === 0) {
        container.innerHTML = "<p>Seu carrinho está vazio.</p>";
    } else {
        carrinho.forEach(item => {
            let div = document.createElement("div");
            div.className = "card";
            div.innerHTML = `
                <h3>${item.nome}</h3>
                <p>Preço: R$ ${item.preco.toFixed(2)} | Quantidade: ${item.quantidade}</p>
                <p>Subtotal: R$ ${(item.preco * item.quantidade).toFixed(2)}</p>
            `;
            container.appendChild(div);
            total += item.preco * item.quantidade;
        });
    }

    document.getElementById("total-carrinho").textContent =
        `Total: R$ ${total.toFixed(2)}`;
}

window.onload = function() {
    carregarCarrinho();
};
</script>

</body>
</html>