<?php
session_start();

// Configurações do banco de dados
$host = "localhost";
$dbname = "shoplg";
$user = "root";  // seu usuário do MySQL
$pass = "";      // sua senha do MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Erro na conexão: " . $e->getMessage());
}

// Recebe dados do formulário
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Busca usuário no banco
$stmt = $pdo->prepare("SELECT id, nome, senha_hash FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['senha_hash'])){
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['nome'];
    header("Location: painel.php"); // redireciona para o painel real
    exit;
} else {
    echo "<script>alert('E-mail ou senha incorretos'); window.location.href='index.html';</script>";
}
?>
