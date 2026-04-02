<?php
// Vulnerabilidades corrigidas
require_once 'db.php';

// CORREÇÃO SESSÃO: Validação adequada
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// CORREÇÃO URL: Usar apenas dados da sessão
$user_id = $_SESSION['user_id'];

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CORREÇÃO: Validação de input
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($subject) || empty($message)) {
        $error = 'Todos os campos são obrigatórios';
    } elseif (strlen($subject) > 200) {
        $error = 'Assunto muito longo (máximo 200 caracteres)';
    } else {
        // CORREÇÃO SQL INJECTION: Prepared statements
        // CORREÇÃO XSS: Dados serão sanitizados no output (htmlspecialchars)
        $stmt = mysqli_prepare($conn, 
            "INSERT INTO support_messages (user_id, subject, message, status) 
             VALUES (?, ?, ?, 'pending')");
        
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $subject, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Mensagem enviada com sucesso!';
            $subject = '';
            $message = '';
        } else {
            $error = 'Erro ao enviar mensagem. Tente novamente.';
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
    <title>TelecomSupport - Enviar Mensagem</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        .header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 26px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .back-btn {
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,0.3);
            font-weight: 600;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateY(-2px);
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .card h2 {
            color: #2d3748;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #10b981;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #2d3748;
            font-weight: 600;
            font-size: 15px;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s;
        }
        textarea {
            min-height: 180px;
            resize: vertical;
        }
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        .btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid #a7f3d0;
            font-weight: 600;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid #fecaca;
            font-weight: 600;
        }
        .secure-badge {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #a7f3d0;
            font-weight: 600;
        }
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #fde68a;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>🔒 TelecomSupport</h1>
            <a href="user_dashboard.php" class="back-btn">← Voltar</a>
        </div>
    </div>
    
    <div class="container">
        <div class="secure-badge">
            ✅ <strong>Sistema Seguro:</strong> Proteção contra SQL Injection e XSS implementada.
        </div>
    <div class="container">
        <div class="warning">
            ⚠️ <strong><?php echo htmlspecialchars("<script>alert('XSS Vulnerabilidade!')</script>"); ?></strong>
        </div>
    </div>
        
        <?php if ($success): ?>
            <div class="success">✓ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error">✗ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>✉️ Enviar Mensagem de Suporte</h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="subject">Assunto (máx. 200 caracteres)</label>
                    <input type="text" id="subject" name="subject" required 
                           maxlength="200"
                           placeholder="Ex: Problema com a internet"
                           value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="message">Mensagem</label>
                    <textarea id="message" name="message" required 
                              placeholder="Descreva o seu problema em detalhe..."><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn">📤 Enviar Mensagem</button>
            </form>
        </div>
    </div>
</body>
</html>