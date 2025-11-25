<?php
session_start();

// Conexão com MySQL
$mysqli = new mysqli("localhost", "root", "", "tornados");

if ($mysqli->connect_error) {
    die("Erro na conexão: " . $mysqli->connect_error);
}

// Se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    // Consulta segura para verificar login
    $sql = "SELECT id, email, senha, cidade FROM usuarios WHERE email = ? AND senha = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ss", $email, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Salva ID e email na sessão
        $_SESSION['id_usuario'] = $row['id'];
        $_SESSION['usuario']    = $row['email'];

        // Redireciona para prevencaoSite.php
        header("Location: prevencaoSite.php");
        exit;
    } else {
        echo "<p>Usuário ou senha inválidos.</p>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login - Prevenção de Tornados</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="topbar">
    <div class="container">
      <h1 class="logo">🌪️ Login - Prevenção de Tornados</h1>
    </div>
  </header>

  <main class="container">
    <form method="POST" action="index.php" class="card">
      <h2>Faça seu login</h2>
      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Senha:</label>
      <input type="password" name="senha" required>

      <button type="submit" class="btn btn-primary">Entrar</button>
    </form>

    <!-- Botão de cadastro -->
    <div class="card" style="margin-top:20px; text-align:center;">
      <p>Ainda não tem conta?</p>
      <a href="cadastro.php" class="btn btn-outline">Cadastro</a>
    </div>
  </main>
</body>
</html>
