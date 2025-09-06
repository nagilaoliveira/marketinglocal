<?php
session_start();
require_once 'config/database.php';

$error = '';

if ($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($email && $password) {
        // Por enquanto, vamos usar um login simples para teste
        if ($email === 'admin@teste.com' && $password === '123456') {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Administrador';
            header('Location: index.php');
            exit();
        } else {
            $error = 'Email ou senha incorretos!';
        }
    } else {
        $error = 'Preencha todos os campos!';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Marketing Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-card">
                    <div class="login-header">
                        <h3>🚀 Marketing Platform</h3>
                        <p class="mb-0">Faça login para continuar</p>
                    </div>
                    
                    <div class="p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">📧 Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">🔒 Senha</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                Entrar
                            </button>
                        </form>
                        
                        <div class="mt-4 p-3 bg-light rounded">
                            <h6>🔑 Dados para teste:</h6>
                            <p class="mb-1"><strong>Email:</strong> admin@teste.com</p>
                            <p class="mb-0"><strong>Senha:</strong> 123456</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>