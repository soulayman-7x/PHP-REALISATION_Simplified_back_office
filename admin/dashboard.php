<?php
require_once '../classes/database.php';
require_once '../classes/Article.php';

$database = new Database();
$db = $database->getConnection();
$article = new Article($db);

$articles = $article->All();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X BLOG // COMMAND_CENTER</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&display=swap');

        :root {
            --color-7x-purple: #6A0DAD;
            --color-7x-purple-light: #B829EA;
            --color-7x-blue: #00D4FF;
            --color-7x-cyan: #00FFFF;
            --color-7x-dark: #05050A;
            --text-light: #ffffff;
            --text-muted: #a0a0a0;
            --neon-green: #00ffcc;
            --danger-neon: #ff0055; 
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--color-7x-dark);
            color: var(--text-light);
            background-image: 
                radial-gradient(circle at 80% 20%, rgba(106, 13, 173, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(0, 212, 255, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--color-7x-dark); }
        ::-webkit-scrollbar-thumb { background: var(--color-7x-purple-light); border-radius: 10px; }

        .navbar {
            background-color: rgba(5, 5, 10, 0.8);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 212, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo img {
            width: 40px;
            filter: drop-shadow(0 0 8px var(--color-7x-blue));
        }

        .logo h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 2px;
            color: var(--text-light);
        }

        .logo span {
            color: var(--danger-neon);
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        .btn-add {
            position: fixed;
            bottom: 40px;
            right: 40px;
            z-index: 9999;
            width: 60px;
            height: 60px;
            background: var(--color-7x-dark);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--color-7x-cyan);
            font-size: 30px;
            font-weight: 300;
            text-decoration: none;
            border: 2px solid var(--color-7x-cyan);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-add:hover {
            transform: scale(1.15) rotate(90deg);
            background: var(--color-7x-cyan);
            color: var(--color-7x-dark);
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.6);
        }

        .table {
            margin: 40px auto;
            width: 90%;
            max-width: 1400px;
            border-collapse: collapse;
            background-color: rgba(15, 15, 20, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(184, 41, 234, 0.3);
        }

        .table th,
        .table td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
        }

        .table th {
            background-color: rgba(0, 255, 255, 0.05);
            color: var(--color-7x-cyan);
            font-family: 'Fira Code', monospace;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 1px;
            border-bottom: 2px solid rgba(0, 255, 255, 0.2);
        }

        .table tr {
            transition: background-color 0.3s;
        }

        .table tr:hover {
            background-color: rgba(184, 41, 234, 0.08);
        }

        .table td {
            font-size: 14px;
            color: var(--text-light);
        }

        .table td:first-child {
            font-family: 'Fira Code', monospace;
            color: var(--text-muted);
            font-size: 13px;
        }

        .thumb-img {
            width: 80px;
            height: 45px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s;
        }

        .table tr:hover .thumb-img {
            border-color: var(--color-7x-purple-light);
            transform: scale(1.05);
        }

        .btn-action {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-family: 'Fira Code', monospace;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: inline-block;
            margin-right: 8px;
            white-space: nowrap;
        }

        .btn-edit {
            background-color: transparent;
            color: var(--color-7x-cyan);
            border: 1px solid rgba(0, 255, 255, 0.4);
        }

        .btn-edit:hover {
            background-color: var(--color-7x-cyan);
            color: var(--color-7x-dark);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.4);
            border-color: var(--color-7x-cyan);
        }

        .btn-delete {
            background-color: transparent;
            color: var(--danger-neon);
            border: 1px solid rgba(255, 0, 85, 0.4);
        }

        .btn-delete:hover {
            background-color: var(--danger-neon);
            color: var(--text-light);
            box-shadow: 0 0 15px rgba(255, 0, 85, 0.5);
            border-color: var(--danger-neon);
        }

        .navbar .btn-edit {
            border-color: rgba(184, 41, 234, 0.4);
            color: var(--color-7x-purple-light);
        }
        
        .navbar .btn-edit:hover {
            background-color: var(--color-7x-purple-light);
            color: var(--text-light);
            box-shadow: 0 0 15px rgba(184, 41, 234, 0.4);
            border-color: var(--color-7x-purple-light);
        }

    </style>
</head>

<body>

    <header class="navbar">
        <div class="logo">
            <img src="../assets/7X-V5-02-26.png" alt="7x logo">
            <h2>7X BLOG // DATA GRID<span>.</span></h2>
        </div>
        <a href="../index.php" class="btn-action btn-edit">← BACK TO FRONTEND</a>
    </header>
    
    <a href="create.php" class="btn-add">+</a>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>COVER</th>
                <th>TITLE</th>
                <th>AUTHOR</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($articles) > 0): ?>
                <?php foreach ($articles as $item): ?>
                    <tr>
                        <td>#<?= $item['id'] ?></td>
                        <td>
                            <img src="../<?= $item['image_path'] ? htmlspecialchars($item['image_path']) : 'uploads/default.png' ?>" class="thumb-img">
                        </td>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td><?= htmlspecialchars($item['author']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $item['id'] ?>" class="btn-action btn-edit">UPDATE</a>
                            <a href="delete.php?id=<?= $item['id'] ?>" class="btn-action btn-delete" onclick="return confirm('WARNING: DELETION PROTOCOL INITIATED. Are you sure you want to erase this data?');">DELETE</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--danger-neon); padding: 40px; font-family: 'Fira Code', monospace; letter-spacing: 1px;">
                        NO DATA FRAGMENTS FOUND.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>