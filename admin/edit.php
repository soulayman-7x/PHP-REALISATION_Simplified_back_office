<?php
require_once '../classes/database.php';
require_once '../classes/Article.php';

$database = new Database();
$db = $database->getConnection();
$article = new Article($db);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $current_article = $article->findById($id);

    if (!$current_article) {
        header("Location: dashboard.php");
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article->id = $id;
    $article->title = $_POST['title'];
    $article->content = $_POST['content'];
    $article->author = $_POST['author'];

    if ($article->update()) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error_msg = "SYSTEM ERROR: FAILED TO UPDATE FRAGMENT.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE FRAGMENT // 7X BLOG</title>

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
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--color-7x-dark);
            color: var(--text-light);
            background-image: radial-gradient(circle at 50% 50%, rgba(106, 13, 173, 0.08) 0%, transparent 60%);
            background-attachment: fixed;


            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 50px 20px;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--color-7x-purple-light);
            border-radius: 10px;
        }

        .modal-box {
            background-color: rgba(15, 15, 20, 0.85);
            backdrop-filter: blur(15px);
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7), 0 0 20px rgba(184, 41, 234, 0.15);
            border: 1px solid rgba(184, 41, 234, 0.3);
            position: relative;
            margin: auto;
        }

        .modal-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--color-7x-cyan), var(--color-7x-purple-light));
            border-radius: 12px 12px 0 0;
            box-shadow: 0 0 10px var(--color-7x-cyan);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
            padding-bottom: 15px;
        }

        .modal-header h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--text-light);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        }

        .btn-back {
            text-decoration: none;
            color: var(--neon-green);
            font-family: 'Fira Code', monospace;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border: 1px solid transparent;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(0, 255, 204, 0.1);
            border-color: var(--neon-green);
            box-shadow: 0 0 10px rgba(0, 255, 204, 0.3);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--color-7x-cyan);
            font-family: 'Fira Code', monospace;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            padding: 12px 15px;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 180px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--color-7x-cyan);
            background-color: rgba(0, 255, 255, 0.02);
            box-shadow: inset 0 0 10px rgba(0, 255, 255, 0.05), 0 0 10px rgba(0, 255, 255, 0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: transparent;
            color: var(--color-7x-cyan);
            border: 1px solid var(--color-7x-cyan);
            border-radius: 6px;
            font-family: 'Orbitron', sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: var(--color-7x-cyan);
            color: var(--color-7x-dark);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
        }

        .error-msg {
            color: var(--danger-neon);
            background-color: rgba(255, 0, 85, 0.05);
            border: 1px dashed var(--danger-neon);
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-family: 'Fira Code', monospace;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            letter-spacing: 1px;
            box-shadow: inset 0 0 10px rgba(255, 0, 85, 0.1);
        }

        .error-msg::before {
            content: '[!] ';
        }
    </style>
</head>

<body>

    <div class="modal-box">
        <div class="modal-header">
            <h2>UPDATE FRAGMENT</h2>
            <a href="dashboard.php" class="btn-back">← CANCEL</a>
        </div>

        <?php if (isset($error_msg)): ?>
            <div class="error-msg"><?= $error_msg ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>> TITLE:</label>
                <input type="text" name="title" required value="<?= htmlspecialchars($current_article['title']) ?>">
            </div>

            <div class="form-group">
                <label>> AUTHOR:</label>
                <input type="text" name="author" value="<?= htmlspecialchars($current_article['author']) ?>">
            </div>

            <div class="form-group">
                <label>> CONTENT:</label>
                <textarea name="content" required><?= htmlspecialchars($current_article['content']) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">EXECUTE UPDATE</button>
        </form>
    </div>

</body>

</html>