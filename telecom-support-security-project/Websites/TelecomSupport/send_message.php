<?php
// Código com vulnerabilidades  
require_once 'db.php';

// SEM validação de sessão - acesso livre
// Não define nenhum valor padrão - fica vazio/null
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // SQL Injection (mas com escape mínimo para funcionar)
    // XSS - mensagem armazenada sem sanitização
    $subject_escaped = mysqli_real_escape_string($conn, $subject);
    $message_escaped = mysqli_real_escape_string($conn, $message);
    
    // Se não há user_id, insere NULL na base de dados
    $user_id_value = $user_id ? $user_id : 'NULL';
    
    $query = "INSERT INTO support_messages (user_id, subject, message, status) 
              VALUES ($user_id_value, '$subject_escaped', '$message_escaped', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Mensagem enviada com sucesso!';
    } else {
        $error = 'Erro ao enviar mensagem.';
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            border-bottom: 3px solid #667eea;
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
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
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
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #fde68a;
        }
        .danger {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #fecaca;
            font-weight: 600;
        }
        .info-box {
            background: #e0e7ff;
            color: #3730a3;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #c7d2fe;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>📞 TelecomSupport</h1>
            <a href="user_dashboard.php" class="back-btn">← Voltar</a>
        </div>
    </div>
    
    <div class="container">
        <div class="danger">
            🚨 <strong>ACESSO SEM AUTENTICAÇÃO:</strong> Esta página está acessível sem login - VULNERABILIDADE CRÍTICA!
        </div>

        <?php if (!$user_id): ?>
            <div class="info-box">
                ℹ️ <strong>Sem sessão ativa:</strong> Não há user_id associado. A mensagem será enviada sem identificação de utilizador.
            </div>
        <?php endif; ?>

        <div class="warning">
            ⚠️ <?= htmlspecialchars("<script>alert('XSS Vulnerabilidade!')</script>") ?>
        </div>
        
        <?php if ($success): ?>
            <div class="success">✓ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error">✗ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>✉️ Enviar Mensagem de Suporte</h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="subject">Assunto</label>
                    <input type="text" id="subject" name="subject" required 
                           placeholder="Ex: Problema com a internet">
                </div>
                
                <div class="form-group">
                    <label for="message">Mensagem</label>
                    <textarea id="message" name="message" required 
                              placeholder="Descreva o seu problema em detalhe..."></textarea>
                </div>
                
                <button type="submit" class="btn">📤 Enviar Mensagem</button>
            </form>
        </div>
    </div>
</body>
</html>