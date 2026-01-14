<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - CIPA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding-top:40px}</style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="mb-3">Login</h3>
            <?php if (session_status() === PHP_SESSION_NONE) session_start();
                if (!empty($_SESSION['flash'])) { echo '<div class="alert alert-info">'.htmlspecialchars($_SESSION['flash']).'</div>'; unset($_SESSION['flash']); }
            ?>
            <form method="post" action="/code/cipa-t3/login">
                <div class="mb-3">
                    <label class="form-label">Matrícula</label>
                    <input name="matricula" class="form-control" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input name="senha" type="password" class="form-control" required />
                </div>
                <div class="d-flex justify-content-between">
                    <a class="btn btn-secondary" href="/code/cipa-t3/">Voltar</a>
                    <button class="btn btn-primary" type="submit">Entrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
