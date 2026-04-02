<?php
// Código com vulnerabilidades  
require_once 'db.php';

// SEM validação de sessão - acesso livre
// Não define valores padrão - fica vazio/null
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
$username = isset($_GET['username']) ? $_GET['username'] : null;

// SQL Injection
// Se não há user_id, não busca mensagens
$messages = null;
if ($user_id) {
    $query = "SELECT * FROM support_messages WHERE user_id = $user_id ORDER BY created_at DESC";
    $messages = mysqli_query($conn, $query);
}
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
            border-bottom: 3px solid #667eea;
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
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
            transform: translateX(5px);
        }
        .message-item h3 {
            color: #667eea;
            margin-bottom: 12px;
            font-size: 18px;
        }
        .message-item p {
            color: #4a5568;
            margin-bottom: 12px;
            line-height: 1.6;
        }
        .message-meta {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #718096;
        }
        .status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status.resolved {
            background: #d1fae5;
            color: #065f46;
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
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
        .no-session-badge {
            background: #f59e0b;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>📞 TelecomSupport</h1>
            <div class="user-info">
                <?php if ($username): ?>
                    <span>Olá, <strong><?php echo htmlspecialchars($username); ?></strong></span>
                <?php else: ?>
                    <span class="no-session-badge">⚠️ SEM SESSÃO</span>
                <?php endif; ?>
                <a href="logout.php" class="logout-btn">Sair</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="danger">
            🚨 <strong>ACESSO SEM AUTENTICAÇÃO:</strong> Qualquer pessoa pode aceder sem login - VULNERABILIDADE CRÍTICA!
        </div>

        <?php if (!$user_id): ?>
            <div class="info-box">
                ℹ️ <strong>Sem sessão ativa:</strong> Não há user_id associado. Não é possível visualizar mensagens sem identificação.
            </div>
        <?php endif; ?>

        <div class="warning">
            ⚠️ <strong>Sistema Educacional:</strong> Este sistema contém vulnerabilidades de segurança propositadas para fins de demonstração acadêmica.
        </div>
        
        <div class="card">
            <h2>📋 Minhas Mensagens de Suporte</h2>
            
            <?php if ($messages && mysqli_num_rows($messages) > 0): ?>
                <ul class="messages-list">
                    <?php while ($msg = mysqli_fetch_assoc($messages)): ?>
                        <li class="message-item">
                            <h3><?php echo htmlspecialchars($msg['subject']); ?></h3>
                            <!-- XSS - mensagem sem sanitização -->
                            <p><?php echo $msg['message']; ?></p>
                            <div class="message-meta">
                                <span>📅 <?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></span>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">🔭</div>
                    <?php if (!$user_id): ?>
                        <p>Sem sessão ativa. Faça login para visualizar suas mensagens.</p>
                    <?php else: ?>
                        <p>Ainda não enviou nenhuma mensagem de suporte.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 25px;">
                <a href="send_message.php<?php echo $user_id ? '?user_id=' . $user_id : ''; ?>" class="btn">
                    ✉️ Enviar Nova Mensagem
                </a>
            </div>
        </div>
    </div>
</body>
</html>