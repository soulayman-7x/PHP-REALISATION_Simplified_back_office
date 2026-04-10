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
                radial-gradient(circle at 50% 0%, rgba(106, 13, 173, 0.12) 0%, transparent 60%),
                radial-gradient(circle at 50% 100%, rgba(0, 212, 255, 0.08) 0%, transparent 60%);
            background-attachment: fixed;
            line-height: 1.6;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--color-7x-dark);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--color-7x-purple-light);
            /* border-radius: 10px; */
        }

        ::selection {
            background: var(--color-7x-purple);
            color: var(--text-light);
        }

        .container {
            max-width: 800px;
            margin: 60px auto;
            padding: 0 25px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            margin-bottom: 40px;
            color: var(--neon-green);
            background: rgba(0, 255, 204, 0.05);
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid transparent;
            text-decoration: none;
            font-family: 'Fira Code', monospace;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(0, 255, 204, 0.1);
            border-color: var(--neon-green);
            box-shadow: 0 0 15px rgba(0, 255, 204, 0.3);
            transform: translateX(-5px);
        }

        .article-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 25px;
            margin-bottom: 35px;
        }

        .article-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--text-light);
            line-height: 1.2;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.15);
        }

        .article-meta {
            color: var(--color-7x-cyan);
            font-family: 'Fira Code', monospace;
            font-size: 0.95rem;
            display: inline-block;
            padding: 6px 12px;
            background: rgba(0, 255, 255, 0.05);
            border-radius: 4px;
            border-left: 3px solid var(--color-7x-cyan);
        }

        .article-cover {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 40px;
            border: 1px solid rgba(184, 41, 234, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 20px rgba(184, 41, 234, 0.1);
        }

        .article-body {
            font-size: 1.15rem;
            line-height: 1.85;
            color: #f0f0f0;
            white-space: pre-wrap;
            letter-spacing: 0.3px;
        }

        .err-text {
            font-family: 'Fira Code', monospace;
            color: var(--color-7x-cyan);
            background-color: rgba(0, 255, 255, 0.05);
            border: 1px dashed var(--color-7x-cyan);
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            font-size: 15px;
            letter-spacing: 1px;
            margin-top: 50px;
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