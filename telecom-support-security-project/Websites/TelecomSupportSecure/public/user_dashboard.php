<?php
// Vulnerabilidades corrigidas
require_once 'db.php';

// CORREÇÃO SESSÃO: Validação adequada
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// CORREÇÃO URL: Não aceitar dados do URL, usar APENAS sessão
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// CORREÇÃO SQL INJECTION: Prepared statements
$stmt = mysqli_prepare($conn, 
    "SELECT * FROM support_messages WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$messages = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelecomSupport - Dashboard</title>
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
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logout-btn {
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,0.3);
            font-weight: 600;
            transition: all 0.3s;
        }
        .logout-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateY(-2px);
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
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
        .messages-list {
            list-style: none;
        }
        .message-item {
            padding: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 15px;
            background: #f8fafc;
            transition: all 0.3s;
        }
        .message-item:hover {
            border-color: #10b981;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
            transform: translateX(5px);
        }
        .message-item h3 {
            color: #10b981;
            margin-bottom: 12px;
            font-size: 18px;
        }
        .message-item p {
            color: #4a5568;
            margin-bottom: 12px;
            line-height: 1.6;
            word-wrap: break-word;
        }
        .message-meta {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #718096;
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #a0aec0;
        }
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 15px;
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
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>🔒 TelecomSupport</h1>
            <div class="user-info">
                <span>Olá, <strong><?php echo htmlspecialchars($username); ?></strong></span>
                <a href="logout.php" class="logout-btn">Sair</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="secure-badge">
            ✅ <strong>Sistema Seguro:</strong> Proteção contra SQL Injection, XSS, e exposição de dados no URL.
        </div>
        
        <div class="card">
            <h2>📋 Minhas Mensagens de Suporte</h2>
            
            <?php if (mysqli_num_rows($messages) > 0): ?>
                <ul class="messages-list">
                    <?php while ($msg = mysqli_fetch_assoc($messages)): ?>
                        <li class="message-item">
                            <h3><?php echo htmlspecialchars($msg['subject']); ?></h3>
                            <!-- CORREÇÃO XSS: htmlspecialchars para sanitizar output -->
                            <p><?php echo htmlspecialchars($msg['message']); ?></p>
                            <div class="message-meta">
                                <span>📅 <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($msg['created_at']))); ?></span>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p>Ainda não enviou nenhuma mensagem de suporte.</p>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 25px;">
                <!-- CORREÇÃO URL: Sem parâmetros na URL -->
                <a href="send_message.php" class="btn">
                    ✉️ Enviar Nova Mensagem
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>