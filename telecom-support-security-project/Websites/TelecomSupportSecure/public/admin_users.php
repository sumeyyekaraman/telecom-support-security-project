<?php
// Vulnerabilidades corrigidas
require_once 'db.php';

// CORREÇÃO SESSÃO: Validação completa de admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit();
}

// CORREÇÃO: Verificar se é ADMIN
if ($_SESSION['is_admin'] != 1) {
    header('Location: user_dashboard.php');
    exit();
}

// Buscar todos os utilizadores com prepared statement
$stmt = mysqli_prepare($conn, "SELECT id, username, email, is_admin, created_at FROM users ORDER BY created_at DESC");
mysqli_stmt_execute($stmt);
$users = mysqli_stmt_get_result($stmt);

// Pesquisar utilizador de forma segura
$search_results = null;
if (isset($_GET['search']) && !empty($_GET['search_term'])) {
    $search_term = "%" . $_GET['search_term'] . "%";
    
    // CORREÇÃO SQL INJECTION: Prepared statement
    $stmt_search = mysqli_prepare($conn, 
        "SELECT id, username, email, is_admin, created_at FROM users 
         WHERE username LIKE ? OR email LIKE ?");
    mysqli_stmt_bind_param($stmt_search, "ss", $search_term, $search_term);
    mysqli_stmt_execute($stmt_search);
    $search_results = mysqli_stmt_get_result($stmt_search);
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelecomSupport - Gestão de Utilizadores</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        .header {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1400px;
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
        .nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .nav-btn {
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,0.3);
            font-weight: 600;
            transition: all 0.3s;
        }
        .nav-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateY(-2px);
        }
        .container {
            max-width: 1400px;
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
            border-bottom: 3px solid #059669;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-box {
            margin-bottom: 25px;
            display: flex;
            gap: 10px;
        }
        .search-box input {
            flex: 1;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .search-box input:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }
        .search-box button {
            padding: 14px 28px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2d3748;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        tr:hover {
            background: #f8fafc;
        }
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .badge-admin {
            background: #059669;
            color: white;
        }
        .badge-user {
            background: #6b7280;
            color: white;
        }
        .action-form {
            display: inline-block;
        }
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            display: inline-block;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }
        .btn-delete {
            background: #ef4444;
            color: white;
        }
        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-2px);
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
        .admin-badge {
            background: #059669;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .password-info {
            font-family: 'Courier New', monospace;
            background: #d1fae5;
            padding: 6px 12px;
            border-radius: 6px;
            color: #065f46;
            font-weight: 600;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>🔒 TelecomSupport <span class="admin-badge">ADMIN</span></h1>
            <div class="nav">
                <a href="admin_dashboard.php" class="nav-btn">📨 Mensagens</a>
                <span style="color: rgba(255,255,255,0.9); font-weight: 500;">
                    Admin: <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="nav-btn">Sair</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="secure-badge">
            ✅ <strong>Gestão Segura:</strong> Passwords encriptadas com ARGON2 (não visíveis), proteção contra SQL Injection.
        </div>
        
        <div class="card">
            <h2>👥 Gestão de Utilizadores</h2>
            
            <form method="GET" action="" class="search-box">
                <input type="text" name="search_term" placeholder="🔍 Pesquisar por username ou email..." 
                       value="<?php echo isset($_GET['search_term']) ? htmlspecialchars($_GET['search_term']) : ''; ?>">
                <button type="submit" name="search">Pesquisar</button>
            </form>
            
            <?php 
            $display_users = $search_results ? $search_results : $users;
            
            if (mysqli_num_rows($display_users) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Tipo</th>
                            <th>Data Registo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = mysqli_fetch_assoc($display_users)): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($u['id']); ?></strong></td>
                                <td><?php echo htmlspecialchars($u['username']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <!-- CORREÇÃO PASSWORD: Não mostrar hash, informar que está segura -->
                                <td>
                                    <span class="password-info">🔒 HASH ARGON2</span>
                                </td>
                                <td>
                                    <?php if ($u['is_admin']): ?>
                                        <span class="badge badge-admin">⭐ ADMIN</span>
                                    <?php else: ?>
                                        <span class="badge badge-user">👤 USER</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($u['created_at']))); ?></td>
                                <td>
                                    <?php if (!$u['is_admin'] && $u['id'] != $_SESSION['user_id']): ?>
                                        <!-- CORREÇÃO: Usar POST em vez de GET -->
                                        <form method="POST" class="action-form" 
                                              onsubmit="return confirm('Tem a certeza que deseja eliminar este utilizador?')">
                                            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($u['id']); ?>">
                                            <button type="submit" name="delete" class="action-btn btn-delete">
                                                🗑️ Eliminar
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #a0aec0; padding: 60px; font-size: 16px;">
                    👤 Nenhum utilizador encontrado.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php 
mysqli_stmt_close($stmt);
if ($search_results) {
    mysqli_stmt_close($stmt_search);
}
?>