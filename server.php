<?php
$servername = "localhost";
$username = "root"; // padrão do XAMPP
$password = "";
$dbname = "formulario_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$acao = $_POST['acao'];

if ($acao == "cadastrar") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO clientes (nome, email, senha) VALUES ('$nome', '$email', '$senha')";
    if ($conn->query($sql) === TRUE) {
        echo "<h3>Cadastro realizado com sucesso!</h3><a href='index.html'>Fazer login</a>";
    } else {
        echo "Erro: " . $conn->error;
    }

} elseif ($acao == "login") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM clientes WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        if (password_verify($senha, $usuario['senha'])) {
            echo "<h3>Bem-vindo, " . $usuario['nome'] . "!</h3>";
        } else {
            echo "<h3>Senha incorreta!</h3><a href='index.html'>Tentar novamente</a>";
        }
    } else {
        echo "<h3>Usuário não encontrado!</h3><a href='cadastro.html'>Cadastrar</a>";
    }
}

$conn->close();
?>
