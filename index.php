<?php
require_once 'classes/database.php';
require_once 'classes/Article.php';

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
    <title>7X BLOG</title>

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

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
        }

        ::-webkit-scrollbar {
            width: 10px;
            background-color: var(--bg-dark);
        }

        ::-webkit-scrollbar-track {
            background: var(--card-bg);
            border: 2px solid var(--bg-dark);
            box-shadow: inset 0 0 5px rgba(0, 255, 255, 0.2);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary-purple) 0%, var(--primary-blue) 100%);
            border: 2px solid var(--bg-dark);
            box-shadow: inset 0 0 5px rgba(0, 255, 255, 0.2);
        }

        .navbar {
            position: sticky;
            top: 0;
            left: 0;
            z-index: 999;
            ;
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

        .btn-add {
            padding: 8px 18px;
            border: 1px solid var(--primary-blue);
            color: var(--primary-blue);
            text-decoration: none;
            z-index: 1;
            position: relative;
        }

        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 10px;
            height: 100%;
            background-color: #00ffff;
            transition: width 0.4s ease;
            z-index: -1;
        }

        .btn-add:hover::before {
            width: 100%;
        }

        .btn-add:hover {
            color: #000;
            font-weight: 600;
        }

        .container {
            padding: 40px 50px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            color: var(--text-light);
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .article-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(106, 13, 173, 0.3);
            transition: transform 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-blue);
        }

        .card-image img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: var(--text-light);
        }

        .card-content p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .card-content p.excerpt {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.6;
            margin-bottom: 15px;
            color: var(--text-muted);
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
        }

        .author {
            font-size: 12px;
            color: var(--primary-purple);
            font-weight: bold;
        }

        .btn-read {
            display: inline-block;
            background: var(--primary-purple);
            color: white;
            text-decoration: none;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }

        .btn-read:hover {
            background: var(--primary-blue);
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
            letter-spacing: 2px;
            font-weight: 500;
            text-shadow: 0 0 8px rgba(255, 51, 102, 0.4);
            max-width: 100%;
        }

        .err-text::before {
            content: '[!] ';
            font-weight: bold;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0;
            }
        }

        .nexus-admin-fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;

            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-purple), #4a0080);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--primary-blue);
            text-decoration: none;

            box-shadow: 0 0 15px rgba(106, 13, 173, 0.6),
                inset 0 0 5px rgba(0, 255, 255, 0.3);
            border: 1px solid rgba(0, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .nexus-admin-fab:hover {
            transform: scale(1.1) rotate(15deg);
            box-shadow: 0 0 25px var(--primary-purple),
                0 0 10px var(--primary-blue);
            color: white;
        }

        .nexus-admin-fab::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid var(--primary-blue);
            animation: nexus-pulse 2s infinite;
            opacity: 0;
        }

        @keyframes nexus-pulse {
            0% {
                transform: scale(1);
                opacity: 0.5;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }
    </style>
</head>

<body>
    <header class="navbar">
        <div class="logo">
            <img src="assets/7X-V5-02-26.png" alt="7x logo">
            <h1>7X BLOG<span>.</span></h1>
        </div>
        <a href="admin\create.php" class="btn-add">+ ADD NEW ARTICLE</a>
    </header>

    <main class="container">
        <h2 class="section-title">All Articles</h2>
        <div class="articles-grid">
            <?php if (count($articles) > 0): ?>
                <?php foreach ($articles as $item): ?>
                    <article class="article-card">
                        <div class="card-image">
                            <img src="<?= $item['image_path'] ? $item['image_path'] : 'uploads/default.png'  ?>" alt="<?= $item['alt_text'] ?>">
                        </div>
                        <div class="card-content">
                            <h3><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="excerpt"><?= htmlspecialchars($item['content']) ?></p>
                            <div class="card-footer">
                                <span class="author"><?= htmlspecialchars($item['author']) ?></span>
                                <a href="read.php?id=<?= $item['id'] ?>" class="btn-read">Reade mor</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: echo "<p class='err-text'>NO DATA FOUND IN SCANNED SECTORS</p>"; ?>
            <?php endif; ?>
        </div>
    </main>

    <a href="admin/dashboard.php" class="nexus-admin-fab" title="Admin Dashboard">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
        </svg>
    </a>

</body>

</html>