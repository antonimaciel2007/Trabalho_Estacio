<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

$nome = $_SESSION["usuario_nome"];
?>
<!DOCTYPE html>
<html lang="pt-BR">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ɴᴏɪʀ</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:#fafafa; }
        header { background:#111; color:#fff; padding:20px; display:flex; justify-content:space-between; align-items:center; }
        header h1 { margin:0; font-size:24px; letter-spacing:2px; }
        nav a { color:#fff; margin-left:20px; text-decoration:none; font-size:16px; }
        .carousel-container { width:100%; max-width:1200px; margin:30px auto; overflow:hidden; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.2); }
        .carousel { display:flex; width:100%; transition:transform .6s ease; }
        .carousel img { width:100%; flex-shrink:0; }
        .section-title { text-align:center; font-size:28px; margin-top:40px; font-weight:bold; color:#222; }
        .products { max-width:1200px; margin:30px auto; display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; }
        .card { background:#fff; border-radius:10px; padding:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1); text-align:center; }
        .card img { width:120px; height:150px; object-fit:cover; }
        .card h3 { margin:10px 0 5px;  color:#666; }
        .card p { font-size:14px; color:#666; }
        .card button { margin-top:10px; padding:10px 15px; background:#111; color:#fff; border:none; border-radius:5px; cursor:pointer; transition:0.3s; }
        .card button:hover { background:#444; }
    </style>
</head>
<body>
    <header class="topbar">
        <h1>ɴᴏɪʀ</h1>
        <nav class="menu">
            <a>Seja bem vindo, <?php echo htmlspecialchars($nome); ?></a>
            <a href="produtos.php?categoria=masculino">Masculino</a>
            <a href="produtos.php?categoria=feminino">Feminino</a>
            <button class="button-style" onclick="window.location.href='logout.php'">Logout</button>
            <button onclick="window.location.href='produtos.php'" class="button-style" >Produtos</button>
        </nav>
    </header>


<div class="carousel-container">
        <div class="carousel" id="carousel">
            <img src="imagens/banner1.jpg" alt="Banner 1">
            <img src="imagens/banner2.jpg" alt="Banner 2">
            <img src="imagens/banner3.jpg" alt="Banner 3">
        </div>
    </div>


    <h2 class="section-title">Destaques</h2>
    <div class="products">
        <div class="card">
         
            <h3>Yves Saint Laurent</h3>
              <button onclick="window.location.href='produtos.php?marca=Yves%20Saint%20Laurent'">
            Comprar
        </button>
        </div>
        <div class="card">
          
            <h3>Jean Paul Gaultier</h3>
           <button onclick="window.location.href='produtos.php?marca=Jean%20Paul%20Gaultier'">
            Comprar
        </button>
        </div>
        <div class="card">
           
            <h3>Dior</h3>
            <button onclick="window.location.href='produtos.php?marca=Dior'">
            Comprar
        </button>
    </div>
       </div>

<script>
let index = 0;
const carousel = document.getElementById('carousel');
const slides = carousel.children;

function nextSlide() {
    index = (index + 1) % slides.length;
    carousel.style.transform = `translateX(${-index * 100}%)`;
}
setInterval(nextSlide, 3000);

function logout() {
    window.location.href = "logout.php";
}

</script>
 <footer>
    <div class="footer-content">
        <p>&copy; 2025 - Todos os direitos reservados a empresa ɴᴏɪʀ</p>
        <ul class="footer-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Contato: +55(67)99130-0068</a></li>
        </ul>
    </div>
 </footer>
</body>
</html>
