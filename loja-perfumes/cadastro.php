<?php
require "db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e");
    $stmt->execute([":e"=>$email]);
    if ($stmt->fetch()) {
        $msg = "Esse e-mail já está cadastrado.";
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nome,email,senha_hash) VALUES (:n,:e,:s)");
        $stmt->execute([":n"=>$nome, ":e"=>$email, ":s"=>$hash]);
        $msg = "Cadastro realizado com sucesso! Você já pode fazer login.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cadastro - NOIR</title>
<link rel="stylesheet" href="CSS/style.css">
<style>
    
    .login-box, .cadastro-box {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: url('imagens/fundo.jpg') center/cover no-repeat fixed;
    }

    
    .login-card, .cadastro-card {
        background: rgba(0,0,0,0.75);
        padding: 40px 30px; 
        border-radius: 12px;
        width: 420px;
        max-width: 90%;        
        color: white;
        box-shadow: 0 8px 30px rgba(0,0,0,0.6);
        box-sizing: border-box; 
    }

    .login-card h1, .cadastro-card h1 {
        text-align: center;
        margin: 0 0 20px 0;
        font-size: 28px;
    }

    .login-card p.msg, .cadastro-card p.msg {
        color: #ffb3b3;
        text-align: center;
        margin-bottom: 12px;
    }

   
    .login-card input,
    .cadastro-card input,
    .login-card button,
    .cadastro-card button {
        width: 100%;
        padding: 12px 16px;
        margin: 8px 0;
        border-radius: 8px;
        border: none;
        box-sizing: border-box; 
        font-size: 16px;
    }

    .login-card input,
    .cadastro-card input {
        background: #1a1a1a;
        color: #fff;
    }

    .login-card button,
    .cadastro-card button {
        background: #cc43dfff;
        color: #fff;
        cursor: pointer;
        margin-top: 15px;
        font-weight: bold;
    }

    
    .cadastro-card button {
        background: #d4af37;
    }

    .login-card .links,
    .cadastro-card .links {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    .login-card .links a,
    .cadastro-card .links a {
        color: #d4af37;
        text-decoration: none;
        margin: 0 10px;
    }
</style>
</head>
<body>

<div class="login-box">
  <div class="login-card">
    <h1>ɴᴏɪʀ</h1>
    <p class="msg"><?php echo htmlspecialchars($msg); ?></p>

    <form method="post" action="cadastro.php">
      <input type="text" name="nome" placeholder="Nome completo" required>
      <input type="email" name="email" placeholder="E-mail" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Cadastrar</button>
    </form>

    <div class="links">
      <a href="login.php">Já tenho conta</a> · <a href="index.php">Voltar</a>
    </div>
  </div>
</div>

</body>
</html>
