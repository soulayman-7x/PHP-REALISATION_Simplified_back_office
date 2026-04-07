<?php
require_once 'classes/database.php';
require_once 'classes/Article.php';

$current_article = null;
$article_image_path = 'uploads/default.png';

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $article = new Article($db);

    $id = $_GET['id'];

    $current_article = $article->findById($id);

    if ($current_article) {
        $images = $article->article_image($id);
        if (!empty($images)) {
            $article_image_path = $images[0]['image_path'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $current_article ? htmlspecialchars($current_article['title']) : 'NOT FOUND' ?> // 7X_NEXUS</title>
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--primary-blue);
            text-decoration: none;
            font-family: 'Fira Code', monospace;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .btn-back:hover {
            color: var(--primary-purple);
        }

        .article-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .article-title {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: white;
        }

        .article-meta {
            color: var(--primary-purple);
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
        }

        .article-cover {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(106, 13, 173, 0.3);
        }

        .article-body {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-light);
            white-space: pre-wrap;
        }

        .err-text {
            font-family: 'Fira Code', monospace;
            color: #ff3366;
            background-color: rgba(255, 51, 102, 0.05);
            border: 1px solid rgba(255, 51, 102, 0.2);
            border-left: 4px solid #ff3366;
            padding: 15px 20px;
            margin: 30px auto;
            text-align: center;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <main class="container">
        <a href="index.php" class="btn-back">← RETURN TO SYSTEM</a>

        <?php if ($current_article): ?>
            <article>
                <div class="article-header">
                    <h1 class="article-title"><?= htmlspecialchars($current_article['title']) ?></h1>
                    <div class="article-meta">
                        <span>AUTHOR: <?= htmlspecialchars($current_article['author']) ?></span>
                    </div>
                </div>

                <img src="<?= htmlspecialchars($article_image_path) ?>" alt="Cover Image" class="article-cover">

                <div class="article-body">
                    <?= htmlspecialchars($current_article['content']) ?>
                </div>
            </article>

        <?php else: ?>
            <p class="err-text">ERROR 404: FRAGMENT NOT FOUND IN ARCHIVES</p>
        <?php endif; ?>
    </main>
</body>
</html>