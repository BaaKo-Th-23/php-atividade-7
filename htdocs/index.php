<?php
include 'conecta.php';
//Verifica se o formulário enviou algo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_POST['email_usuario'] ?? '';
    $senha_usuario = $_POST['senha_usuario'] ?? '';
    if (!is_string($email_usuario) || !filter_var($email_usuario, FILTER_VALIDATE_EMAIL) || !is_string($senha_usuario) || $senha_usuario === '' || strlen($senha_usuario) > 72 || strpos($senha_usuario, "\0") !== false) {
        http_response_code(400);
        exit('E-mail ou senha inválidos.');
    }

    // Busca o usuário pelo e-mail; a senha é verificada pelo PHP
    $sql = "SELECT id, email, senha FROM usuarios WHERE email = :email_usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email_usuario', $email_usuario, PDO::PARAM_STR);

    $stmt->execute();
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha_usuario, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['email_usuario'] = $usuario['email'];
        header('Location: inicio.php'); // Redireciona para a página inicial após login
        exit();
    } else {
        $erro = "Usuário ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container d-flex flex-column justify-content-center align-items-center vh-100">
        <form method="POST" action="" class="w-100" style="max-width: 400px;">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="d-flex justify-content-center mb-4">
                <img src="https://placehold.co/150x70?text=Meu%20App" alt="Logo" class="img-fluid mb-4">
            </div>
            <h1 class="h3 mb-3 fw-normal text-center">Faça login</h1>
            <?php if (isset($erro)): ?>
                <div class="alert alert-danger"><?php echo $erro; ?></div>
            <?php endif; ?>
            <div class="form-floating mb-3">
                <input type="email" name="email_usuario" class="form-control" placeholder="E-mail de usuário" required>
                <label>E-mail de usuário</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" name="senha_usuario" class="form-control" placeholder="Senha" required>
                <label>Senha</label>
            </div>
            <button class="w-100 btn btn-lg btn-primary" type="submit">Entrar</button>
            <p class="mt-3 text-center"><a href="cadastro.php">Cadastrar-se</a></p>
        </form>
    </div>
</body>

</html>