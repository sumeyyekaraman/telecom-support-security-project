<?php
// Vulnerabilidades corrigidas
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validação e sanitização de input
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validação básica
    if (empty($username) || empty($password)) {
        $error = 'Por favor, preencha todos os campos';
    } else {
        // CORREÇÃO SQL INJECTION: Usar prepared statements
        $stmt = mysqli_prepare($conn, "SELECT id, username, password, is_admin FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // CORREÇÃO PASSWORD: Verificar hash (Argon2)
            if (password_verify($password, $user['password'])) {
                // Regenerar session ID (previne session fixation)
                session_regenerate_id(true);
                
                // CORREÇÃO SESSÃO: Armazenar dados apenas na sessão PHP
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];
                $_SESSION['login_time'] = time();
                
                // Registrar sessão ativa no banco
                $session_id = session_id();
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                
                $stmt_session = mysqli_prepare($conn, 
                    "INSERT INTO active_sessions (user_id, session_id, ip_address, user_agent) 
                     VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_session, "isss", $user['id'], $session_id, $ip_address, $user_agent);
                mysqli_stmt_execute($stmt_session);
                
                // Atualizar último login
                $stmt_update = mysqli_prepare($conn, "UPDATE users SET last_login = NOW() WHERE id = ?");
                mysqli_stmt_bind_param($stmt_update, "i", $user['id']);
                mysqli_stmt_execute($stmt_update);
                
                // CORREÇÃO URL: Redirecionar SEM dados sensíveis no URL
                if ($user['is_admin']) {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: user_dashboard.php");
                }
                exit();
            } else {
                $error = 'Credenciais inválidas';
            }
        } else {
            $error = 'Credenciais inválidas';
        }
        
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelecomSupport - Login Seguro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-icon {
            font-size: 60px;
            margin-bottom: 10px;
        }
        h1 {
            color: #10b981;
            margin-bottom: 5px;
            text-align: center;
            font-size: 28px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #fcc;
        }
        .link {
            text-align: center;
            margin-top: 20px;
        }
        .link a {
            color: #10b981;
            text-decoration: none;
            font-weight: 500;
        }
        .link a:hover {
            text-decoration: underline;
        }
        .secure-badge {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
            text-align: center;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }
        .test-credentials {
            background: #f0f0f0;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .test-credentials strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <div class="logo-icon">🔒</div>
            <h1>TelecomSupport</h1>
            <p class="subtitle">Sistema Seguro de Apoio ao Cliente</p>
        </div>
        
        <div class="secure-badge">
            ✅ Sistema Seguro - Todas as Vulnerabilidades Corrigidas
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Entrar</button>
        </form>
        
        <div class="link">
            <a href="register.php">Criar nova conta</a>
        </div>
        
        <div class="test-credentials">
            <strong>Conta de teste:</strong><br>
            Admin: admin / admin123<br>
            User: joao_silva / password123
        </div>
        <div class="test-credentials">
            <strong>SQL Injection (não esquecer do espaço no final)</strong><br>
            admin' OR '1'='1' -- 
        </div>
    </div>
</body>
</html>