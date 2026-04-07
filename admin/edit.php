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
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0f0f1a;
            --card-bg: #1a1a2e;
            --primary-purple: #6a0dad;
            --primary-blue: #00ffff;
            --text-light: #e0e0e0;
            --text-muted: #a0a0b5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .modal-box {
            background-color: var(--card-bg);
            width: 100%;
            max-width: 600px;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            border: 1px solid var(--primary-purple);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 15px;
        }

        .modal-header h2 {
            font-family: 'Fira Code', monospace;
            color: var(--primary-blue);
        }

        .btn-back {
            text-decoration: none;
            color: var(--primary-blue);
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            transition: color 0.3s;
        }

        .btn-back:hover {
            color: var(--primary-purple);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-size: 14px;
            font-family: 'Fira Code', monospace;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            padding: 12px;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 8px rgba(0, 255, 255, 0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, var(--primary-purple) 0%, var(--primary-blue) 100%);
            color: #0f0f1a;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Fira Code', monospace;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: opacity 0.3s;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }

        .error-msg {
            color: #ff3366;
            margin-bottom: 15px;
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            text-align: center;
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
                <textarea name="content" rows="8" required><?= htmlspecialchars($current_article['content']) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">EXECUTE UPDATE</button>
        </form>
    </div>

</body>
</html>