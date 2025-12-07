<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rede Social</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width: 350px;">
    <h4 class="text-center mb-4 text-primary">Entrar na Rede Social</h4>
    
    <?php if ($erro): ?>
        <div class="alert alert-danger py-2"><?= $erro ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="alert alert-success py-2"><?= $sucesso ?></div>
    <?php endif; ?>

    <form method="POST" action="login_controller.php">
        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" value="<?= $email_preenchido ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Senha:</label>
            <input type="password" name="senha" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>
    
    <p class="text-center mt-3 mb-0">
        Não tem conta? <a href="cadastro_controller.php">Cadastre-se</a>
    </p>
</div>

</body>
</html>