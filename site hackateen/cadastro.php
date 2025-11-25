<?php
session_start();

// Conexão com MySQL
$mysqli = new mysqli("localhost", "root", "", "tornados");

if ($mysqli->connect_error) {
  die("Erro na conexão: " . $mysqli->connect_error);
}

// Se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nome   = $_POST['nome'];
  $email  = $_POST['email'];
  $senha  = $_POST['senha'];
  $cidade = $_POST['cidade'];

  // Inserir usuário no banco
  $sql = "INSERT INTO usuarios (nome, email, senha, cidade) VALUES (?, ?, ?, ?)";
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param("ssss", $nome, $email, $senha, $cidade);

  if ($stmt->execute()) {
    echo "<p>Cadastro realizado com sucesso!</p>";
    echo "<a href='index.php'>Ir para login</a>";
  } else {
    echo "<p>Erro ao cadastrar: " . $stmt->error . "</p>";
  }

  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Cadastro - Prevenção de Tornados</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <header class="topbar">
    <div class="container">
      <h1 class="logo">🌪️ Cadastro - Prevenção de Tornados</h1>
    </div>
  </header>

  <main class="container">
    <form method="POST" action="cadastro.php" class="card">
      <h2>Crie sua conta</h2>

      <label>Nome:</label>
      <input type="text" name="nome" required>

      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Senha:</label>
      <input type="password" name="senha" required>

      <label>Escolha sua cidade:</label>
      <select name="cidade" required>
        <option value="São Paulo">São Paulo</option>
        <option value="Rio de Janeiro">Rio de Janeiro</option>
        <option value="Curitiba">Curitiba</option>
        <option value="Brasília">Brasília</option>
        <option value="Porto Alegre">Porto Alegre</option>
        <option value="New Orleans">New Orleans</option>
        <option value="Nova York">Nova York</option>
        <option value="Paris">Paris</option>
        <option value="Tóquio">Tóquio</option>
        <option value="Londres">Londres</option>
        <option value="Sydney">Sydney</option>
        <option value="Cidade do México">Cidade do México</option>
        <option value="Buenos Aires">Buenos Aires</option>
        <option value="Toronto">Toronto</option>
        <option value="Berlim">Berlim</option>
      </select>


      <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>

    <div class="card" style="margin-top:20px; text-align:center;">
      <p>Já tem conta?</p>
      <a href="index.php" class="btn btn-outline">Login</a>
    </div>
  </main>
</body>

</html>