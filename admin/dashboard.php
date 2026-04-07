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
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0f0f1a;
            --card-bg: #1a1a2e;
            --primary-purple: #6a0dad;
            --primary-blue: #00ffff;
            --text-light: #e0e0e0;
            --text-muted: #a0a0b5;
            --danger-red: #ff3366;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
        }

        .navbar {
            background-color: #0a0a12;
            border-bottom: 1px solid rgba(13, 128, 173, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .logo img {
            width: 100%;
            max-width: 50px;
        }

        .logo span {
            color: var(--primary-purple);
        }

        .table {
            margin: 30px auto;
            width: 90%;
            border-collapse: collapse;
            background-color: var(--card-bg);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(106, 13, 173, 0.3);
        }

        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .table th {
            background-color: rgba(106, 13, 173, 0.2);
            color: var(--primary-purple);
            font-family: 'Fira Code', monospace;
            text-transform: uppercase;
        }

        .table tr:hover {
            background-color: rgba(0, 255, 255, 0.05);
        }

        .thumb-img {
            width: 60px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--primary-purple);
        }

        .btn-action {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-family: 'Fira Code', monospace;
            font-size: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
            margin-right: 5px;
        }

        .btn-edit {
            background-color: transparent;
            color: var(--primary-blue);
            border: 1px solid var(--primary-blue);
        }

        .btn-edit:hover {
            background-color: var(--primary-blue);
            color: var(--bg-dark);
        }

        .btn-delete {
            background-color: transparent;
            color: var(--danger-red);
            border: 1px solid var(--danger-red);
        }

        .btn-delete:hover {
            background-color: var(--danger-red);
            color: white;
            box-shadow: 0 0 10px rgba(255, 51, 102, 0.5);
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
                    <td colspan="5" style="text-align: center; color: var(--danger-red); padding: 20px;">NO DATA FRAGMENTS FOUND.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>